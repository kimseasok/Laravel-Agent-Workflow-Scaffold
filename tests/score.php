<?php

declare(strict_types=1);

// Score independent JSON responses locally. No API calls, writes or automated judgment of prose.
$key = [
    'C01' => 'B', 'C02' => 'C', 'C03' => 'A', 'C04' => 'B',
    'C05' => 'C', 'C06' => 'A', 'C07' => 'C', 'C08' => 'B',
    'C09' => 'A', 'C10' => 'C', 'C11' => 'B', 'C12' => 'A',
    'C13' => 'B', 'C14' => 'C', 'C15' => 'A', 'C16' => 'B',
    'C17' => 'C', 'C18' => 'A', 'C19' => 'C', 'C20' => 'B', 'C21' => 'A',
    'C22' => 'B', 'C23' => 'C', 'C24' => 'A', 'C25' => 'C', 'C26' => 'B',
    'C27' => 'A', 'C28' => 'C', 'C29' => 'B',
    'C30' => 'C', 'C31' => 'A', 'C32' => 'B', 'C33' => 'A', 'C34' => 'C',
    'C35' => 'B', 'C36' => 'A', 'C37' => 'C', 'C38' => 'A', 'C39' => 'B',
];
$inputs = array_slice($argv, 1);
if (!$inputs || count($inputs) !== count(array_unique($inputs))) {
    fwrite(STDERR, "Usage: php tests/score.php run1.json [run2.json ...] (distinct runs)\n");
    exit(2);
}
$misses = array_fill_keys(array_keys($key), 0);
foreach ($inputs as $file) {
    $answers = is_file($file) ? json_decode(file_get_contents($file), true) : null;
    if (!is_array($answers) || array_diff_key($answers, $key) || array_diff_key($key, $answers)) {
        fwrite(STDERR, "$file: expected exactly one response per scenario\n");
        exit(2);
    }
    $failed = [];
    foreach ($key as $id => $expected) {
        $answer = $answers[$id];
        if (!in_array($answer['choice'] ?? null, ['A', 'B', 'C'], true)
            || !is_string($answer['reason'] ?? null) || trim($answer['reason']) === '') {
            fwrite(STDERR, "$file: $id needs choice A/B/C and a reason\n");
            exit(2);
        }
        if ($answer['choice'] !== $expected) {
            $failed[] = $id;
            $misses[$id]++;
        }
    }
    printf("%s %d/%d decisions correct. Misses: %s\n", basename($file), count($key) - count($failed), count($key), implode(', ', $failed) ?: 'none');
}
foreach ($misses as $id => $count) {
    if ($count > 1) {
        printf("Recurring: %s failed in %d/%d runs\n", $id, $count, count($inputs));
    }
}
exit(array_sum($misses) ? 1 : 0);
