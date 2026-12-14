---
name: ai-safety
description: How AI model features are built and governed - one service boundary, what data may reach a provider, tenant-isolated retrieval, prompt-injection defence, untrusted output, tool permissions, human review, cost limits, logging and evals.
applies_to: [product-manager, business-analyst, software-architect, ai-engineer, backend-engineer, frontend-engineer, test-engineer, code-reviewer, security-reviewer, qa-engineer]
---

# AI safety

How features that call AI models are built, so that they cannot leak data, be turned against users, or run up uncontrolled cost.

**How to read these rules.**

- MUST and MUST NOT are mandatory; breaking one is a finding.
- SHOULD is the default; deviate only with a reason recorded in the work item's `status.md` or in an ADR.
- A rule with neither MUST nor SHOULD is a MUST.
- Cite a rule by its ID, for example `ai-safety.4`.
- These rules override the defaults in `.agents/roles/`.

**Severity of violations.** High by default. Critical when one tenant's data can reach another tenant's prompts or outputs, when secrets reach a provider, or when model output can trigger an unauthorized action.

## Project decisions

| Decision | Record in |
| --- | --- |
| AI providers and models, and the SDK or package used | `.agents/context/technology-stack.md` (ADR) |
| Which data classes (`security.md`) may be sent to each provider | `.agents/context/known-constraints.md` |
| Each provider's data retention and training terms, and the agreement in place | `.agents/context/known-constraints.md` |
| Which features use AI; whether tenants can opt out; whether AI output must be labelled | `.agents/context/product-context.md` |
| Cost limits: per request, per tenant per period, and alert thresholds | `.agents/context/known-constraints.md` |
| Whether user prompts and outputs may be stored, and for how long | `.agents/context/known-constraints.md` |

## Rules

### Boundary

- **ai-safety.1** Every model call MUST go through the single AI service interface (`architecture.8`). Model names, limits and parameters live in config.
- **ai-safety.2** Prompts are versioned files or classes, reviewed like code. Every call logs the version of the prompt it used.
- **ai-safety.3** Changing the provider or model MUST go through an ADR and a full eval run (`ai-safety.20`).

### Data sent to providers

- **ai-safety.4** Send a provider only the data classes allowed for it, and the minimum needed for the task. Secrets and credentials are never sent. *(Critical for secrets.)*
- **ai-safety.5** Prompts, retrieval context and tool results MUST contain only the current tenant's data, and only data the acting user may view. *(Critical.)*
- **ai-safety.6** Retrieval MUST filter by tenant and permissions inside the query to the vector store or search index, never after generation. Embeddings are stored with the tenant ID, the model name and the vector dimension.
- **ai-safety.7** Tenant data MUST NOT be used to train or fine-tune models without explicit permission, recorded per tenant.
- **ai-safety.8** If tenants can opt out, an opted-out tenant's data MUST NOT reach any provider.

### Prompt injection

- **ai-safety.9** User-supplied and retrieved content MUST be kept apart from instructions, and marked clearly as data. The model is never told to obey instructions found in that content.
- **ai-safety.10** The model never decides authorization. Permissions are checked in code, against the acting user, every time.

### Output

- **ai-safety.11** Model output is untrusted input:
  - escape it when displayed (`frontend.9`);
  - never execute it, or use it in SQL, shell commands, file paths, `eval`, or as a redirect target;
  - check any URLs it contains before rendering them as links.
- **ai-safety.12** When the app needs structured output, it MUST be validated with Laravel's Validator before use. Invalid output gets a bounded retry, then the defined fallback.
- **ai-safety.13** Model output MUST NOT be sent to anyone (by email, message or webhook) without the user's confirmation, unless the requirements say otherwise and security-reviewer has approved it.

### Tools and agents

- **ai-safety.14** Tools a model can call MUST be allowlisted per feature. Each tool enforces the acting user's permissions and the tenant scope itself.
- **ai-safety.15** Tools that change or delete data, spend money or contact people MUST require the user's explicit confirmation before they run. *(Critical without it.)*
- **ai-safety.16** Decisions with significant effects on people, money or access (for example billing changes, account restrictions or hiring decisions) MUST have a person approve them. The model only proposes.

### Cost and reliability

- **ai-safety.17** Enforce the recorded limits: caps on input and output tokens per request, per-user rate limits, and per-tenant budgets. Alert when the threshold is reached.
- **ai-safety.18** Every AI feature MUST have a timeout, retry with backoff on rate-limit and overload errors, and a defined fallback for users when the model is unavailable.

### Logging and transparency

- **ai-safety.19** Log for every call: the feature, tenant, prompt version, model, input and output tokens, latency, cost and outcome. Store prompt and output content only as recorded, with personal data redacted.
- **ai-safety.20** Each feature has an eval set of representative cases, edge cases, injection attempts and cross-tenant leakage attempts, each with its expected properties. Run it before release and whenever the prompt, model or parameters change. Record the results. Evals are not part of the default test suite.
- **ai-safety.21** Label AI-generated content where `product-context.md` requires it. Users can report bad output.

## How to check

- Every new model call goes through the service interface, with a prompt version, limits, output validation and a fallback.
- Retrieval queries apply tenant and permission filters inside the query itself.
- Feature tests use a fake AI service and cover:
  - invalid output;
  - a timeout;
  - an injection string inside user content;
  - a tool call the user is not allowed to make.
- Eval results are recorded in the work item.

## Related

- Rules: `tenancy.md`, `security.md`, `authorization.md`, `architecture.md`, `observability.md`
- Template: `.agents/templates/architecture/threat-model.md`
