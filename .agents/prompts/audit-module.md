---
name: audit-module
description: Starts a security audit, a QA audit or both on a module, area, the whole application or its infrastructure - scope agreed with you first, then findings with evidence, an audit report and proposed remediation work items. Nothing is fixed inside the audit.
workflow: security-audit, qa-audit
steps: 1-7 of each audit run
acts_as: orchestrator
next: the remediation work items you prioritise, such as fix-bug
---

# Audit module

Looks for weaknesses in what already exists, outside any one change.

- **A security audit** looks for security weaknesses.
- **A QA audit** looks for bugs in the running app, and for gaps and problems in the test suite.

Either way, findings become remediation work items. Nothing is fixed inside the audit.

**Use when.**

- Before a launch, or before taking on a new kind of data or a large change to an area.
- After an incident, or after repeated bugs in one area.
- Periodically, or whenever you want one.

**Not for.**

- Reviewing a change: use [review-changes](review-changes.md).
- A suspected breach happening now: use [handle-incident](handle-incident.md).

## Prompt

Copy the block into a new agent session opened at the repository root, and replace each placeholder.

```text
You are the orchestrator in this repository. Read and follow:
- .agents/roles/orchestrator.md
- .agents/workflows/security-audit.md for a security audit, and .agents/workflows/qa-audit.md for a QA audit
- for each role you take on yourself, its core rule files always, and its area rule files only when the work touches their area, as .agents/rules/README.md lists them under "Which rules each role follows". A role you start as a separate agent reads its own.
- the files .agents/context/README.md lists for each role you take on yourself, if they are filled in

Audit type: <security | qa | both>
Target: <a module, an area, the whole application, or the infrastructure>
Environments you may use: <for example "local and staging only">
Out of scope: <anything to leave alone, or "nothing">
Time box: <for example "one session">
Why now: <launch, incident, repeated bugs, periodic, or other>

For "both", run the security audit and the QA audit as two work items, one after the other. Each work item has its own docs/ branch, named as .agents/roles/orchestrator.md (Branches) says, and any repository changes are merged through a pull request with my approval or under a standing approval.

Start with step 1 of each audit. Restate the scope and limits above, add anything the workflow asks for that I didn't give, and wait for me to confirm before you go further.

Run each step with the role the workflow names. Start each role as a separate agent, giving it its file from .agents/roles/, the work item folder and the inputs and output the step names (where the step names none, those its role file lists). If you can't start separate agents, take on one role at a time by reading its file, and record the current role in status.md.

Ground rules:
- Check before you state anything. Every finding needs evidence that you produced yourself: the code at file and line, command output, or a reproduced request. A suspicion without evidence is a Q-n.
- Fix nothing. Change no code, data or configuration. Write only the work item's records, and the restricted-place row of .agents/context/known-constraints.md if I name that place during the audit.
- Keep the exploit details of an unfixed security finding out of the repository and out of pull requests: the committed records say only where I have them held (.agents/workflows/security-audit.md, Throughout; security.1).
- Use only the environments I named. Send no requests to production, and run nothing that sends messages, charges money or changes shared data, unless I approve that specific action.
- Copy no real personal data, secrets or tokens into the work item: redact them.
- Bring me every Critical finding or bug at once, including anything that lets one tenant read or change another's data.
- Missing or conflicting information becomes a Q-n in status.md. Never fill a gap with a guess.
- Record every handoff, question and decision in status.md as you go, so that another session can resume from it.

When you stop, tell me: the work item folders, the step reached, the findings by severity, the areas not checked and why, and the remediation work items you propose, each with its workflow and the prompt that starts it, for me to prioritise.
```

## Placeholders

| Placeholder | What to put |
| --- | --- |
| `<security \| qa \| both>` | Which audit to run |
| `<a module, an area, ...>` | What is audited. A module name, a user journey, "the API", or "the infrastructure" |
| `<for example "local and staging only">` | Where agents may run things. Name production only if you mean it, and expect to approve each action there |
| `<anything to leave alone, ...>` | For example a third-party system you don't control |
| `<for example "one session">` | How long the audit may run. Areas left unchecked are listed with the reason |
| `<launch, incident, ...>` | Why you want the audit now. It helps the auditors choose what to check first |

## Where you'll be asked

- **Step 1:** you confirm the scope and limits before anything else runs, and, if `known-constraints.md` records none, name the restricted place where exploit details are held until each fix is released (security.1).
- **Any time:** a Critical finding or bug comes to you at once.
- **QA audit, step 2:** questions about intended behaviour that isn't written down.
- **Step 7:** you set the priority of the remediation work items.
- **At the end:** before each audit's pull request is opened and merged, unless a standing approval covers it.

## What you get

- `audit-report.md` for each audit, holding the scope, method, coverage, findings and recommendations.
- **Security audit:** `SEC-n` findings, each with evidence, an exploit scenario, a severity and a fix.
- **QA audit:** the suite's health, `BUG-n` bugs with steps and evidence (for an exploitable security flaw, where they are held), test gaps, and problems in the test suite.
- Proposed remediation work items, each with the prompt that starts it, as step 7 of each audit workflow sets out:
  - [ship-hotfix](ship-hotfix.md) for a finding exploitable in production now;
  - [fix-bug](fix-bug.md) for behaviour that is wrong today;
  - [plan-feature](plan-feature.md) for missing behaviour, such as rate limiting or an audit log;
  - [refactor-code](refactor-code.md) for structure, dependency upgrades and test gaps;
  - [change-infrastructure](change-infrastructure.md) for servers, CI and environment settings.

  The role that raised each finding verifies its fix inside the remediation work item, or with [verify-implementation](verify-implementation.md).

## Related

- Workflows: [security-audit](../workflows/security-audit.md), [qa-audit](../workflows/qa-audit.md)
- Roles: [security-reviewer](../roles/security-reviewer.md), [qa-engineer](../roles/qa-engineer.md), [test-engineer](../roles/test-engineer.md)
- Checklists: [security-review](../checklists/security-review.md), [tenant-isolation](../checklists/tenant-isolation.md), [test-coverage](../checklists/test-coverage.md), [accessibility](../checklists/accessibility.md)
- Templates: [threat-model](../templates/architecture/threat-model.md), [audit-finding](../templates/qa/audit-finding.md), [test-plan](../templates/qa/test-plan.md), [defect-report](../templates/qa/defect-report.md)
