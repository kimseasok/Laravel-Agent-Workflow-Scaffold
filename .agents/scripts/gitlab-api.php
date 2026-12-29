<?php

declare(strict_types=1);

/*
 * Transport for gitlab.php. Uses an explicit project and either an offline fixture
 * or glab's existing authorization. Only update() can write a single issue.
 * No local files written. Never report raw responses or subprocess diagnostics.
 */

final class GitLabSource
{
    private ?object $snapshot = null;
    private string $host;
    private string $endpoint;
    public readonly string $path;
    public readonly int $id;
    public readonly string $asOf;
    public readonly bool $offline;

    public function __construct(public readonly string $url, ?string $fixture)
    {
        ensure((bool) preg_match('~^https://([A-Za-z0-9][A-Za-z0-9.-]*(?::[0-9]+)?)/([a-zA-Z0-9_][\w.-]*(?:/[a-zA-Z0-9_][\w.-]*)+)$~D', $url, $m),
            'Use the exact HTTPS project URL without a trailing slash.');
        $this->host = $m[1];
        $this->path = $m[2];
        $this->offline = $fixture !== null;
        if ($this->offline) {
            ensure(!str_contains($fixture, '://') && is_file($fixture) && is_readable($fixture), 'Cannot read local snapshot.');
            $data = json_decode(read($fixture), false, 128, JSON_THROW_ON_ERROR);
            ensure(is_object($data) && is_string($data->asOf ?? null)
                && preg_match('/^\d{4}-\d\d-\d\dT\d\d:\d\d:\d\dZ$/D', $data->asOf)
                && gmdate('Y-m-d\TH:i:s\Z', (int) strtotime($data->asOf)) === $data->asOf, 'Invalid snapshot timestamp.');
            $this->snapshot = $data;
        }
        $this->asOf = $this->snapshot->asOf ?? gmdate('Y-m-d\TH:i:s\Z');
        $this->endpoint = 'projects/'.rawurlencode($this->path);
        $project = $this->one('project', '');
        ensure(($project->web_url ?? null) === $url && ($project->path_with_namespace ?? null) === $this->path
            && is_int($project->id ?? null) && $project->id > 0, 'Unexpected GitLab project or host.');
        ensure(($project->issues_access_level ?? '') !== 'disabled' && !($project->archived ?? false), 'Project archived or issues disabled.');
        $this->id = $project->id;
        $this->endpoint = 'projects/'.$this->id;
    }

    private function request(string $suffix, bool $list, ?array $body = null, bool $optional = false): mixed
    {
        ensure($this->snapshot === null, 'Offline snapshots cannot contact GitLab.');
        $command = ['glab', 'api', $this->endpoint.$suffix, '--hostname', $this->host, '--method', $body === null ? 'GET' : 'PUT'];
        if ($list) {
            array_push($command, '--paginate', '--output', 'ndjson');
        }
        if ($body !== null) {
            array_push($command, '--input', '-');
        }
        $proc = proc_open($command, [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['file', PHP_OS_FAMILY === 'Windows' ? 'NUL' : '/dev/null', 'w']], $pipes);
        ensure(is_resource($proc), 'Cannot run the approved GitLab CLI.');
        if ($body !== null) {
            $json = json_encode($body, JSON_THROW_ON_ERROR);
            @fwrite($pipes[0], $json);
        }
        fclose($pipes[0]);
        $raw = stream_get_contents($pipes[1]);
        fclose($pipes[1]);
        if (proc_close($proc) !== 0 || $raw === false) {
            if ($optional) {
                return null;
            }
            throw new RuntimeException('GitLab request failed. Check access and reconcile the current record before retrying.');
        }
        if (!$list) {
            return json_decode($raw, false, 128, JSON_THROW_ON_ERROR);
        }

        return trim($raw) === '' ? [] : array_map(fn ($line) => json_decode($line, false, 128, JSON_THROW_ON_ERROR), explode("\n", trim($raw)));
    }

    public function one(string $key, string $suffix): object
    {
        $row = $this->snapshot === null ? $this->request($suffix, false) : ($this->snapshot->$key ?? null);
        ensure(is_object($row), "Missing $key record.");

        return $row;
    }

    public function rows(string $key, string $suffix, bool $optional = false): ?array
    {
        $rows = $this->snapshot === null ? $this->request($suffix, true, null, $optional) : ($this->snapshot->$key ?? null);
        if ($optional && $rows === null) {
            return null;
        }
        ensure(is_array($rows), "Missing $key list.");
        $index = [];
        foreach ($rows as $row) {
            ensure(is_int($row->id ?? null) && $row->id > 0 && !isset($index[$row->id]), "Invalid or duplicate $key record.");
            $index[$row->id] = $row;
        }

        return $index;
    }

    public function issue(int $iid): object
    {
        $issue = $this->one('issue', "/issues/$iid");
        ensure(($issue->iid ?? null) === $iid && ($issue->project_id ?? null) === $this->id, 'Unexpected issue identity.');
        ensure(($issue->confidential ?? true) === false && ($issue->state ?? null) === 'opened'
            && is_array($issue->labels ?? null) && in_array('agent-delivery', $issue->labels, true),
            'Only open, nonconfidential agent-delivery issues are eligible.');
        ensure(is_string($issue->description ?? null) && is_string($issue->updated_at ?? null)
            && $issue->updated_at !== '' && is_array($issue->assignees ?? null) && array_is_list($issue->assignees), 'Incomplete issue response.');
        foreach ($issue->assignees as $owner) {
            ensure(is_int($owner->id ?? null) && $owner->id > 0, 'Missing assignee ID.');
        }

        return $issue;
    }

    public function update(int $iid, array $patch): object
    {
        $this->request("/issues/$iid", false, $patch);

        return $this->issue($iid);
    }
}
