---
name: ai-review
description: Checks an AI feature against the AI safety rules - the single AI service boundary and versioned prompts, data sent to providers and tenant isolation in prompts and retrieval, prompt injection, untrusted output, tool allowlists and confirmations, cost and reliability limits, logging, evals and labelling.
used_by: [ai-engineer, code-reviewer, security-reviewer]
used_in: ai-engineer's own check before handover; code review and security review of AI features; any change to a prompt, model, provider or parameters
---

# AI review

Checks a change to an AI feature: a model call, a prompt, retrieval, a tool the model can call, or the handling of model output. A failure that leaks one tenant's data to another, sends secrets to a provider, or lets the model change data without the user's confirmation is Critical.

**When to use.**

- ai-engineer, before handing over any change to an AI feature.
- code-reviewer, for every change that touches a model call, prompt, retrieval or tool.
- security-reviewer, for every AI feature: AI features are a sensitive area.
- Before releasing a change to a prompt, model, provider or parameters, with the eval results (item 20).

**How to use.**

- Mark every item Yes, No or N/A. An N/A needs a reason; for example, the feature has no tools.
- Yes means you saw the evidence yourself: the code, the config, a test, the eval results or the logs. The author's report is not evidence.
- Every No is a finding (`CR-n`, or `SEC-n` for security items), with the severity of the rule it breaks.
- Record the result in the review: `ai-review: <a> yes, <b> N/A (items and reasons), <c> no (finding IDs)`.

## Checklist

### Boundary and prompts

- [ ] **1.** Every model call goes through the single AI service interface. Model names, limits and parameters are in config (`ai-safety.1`, `architecture.8`).
- [ ] **2.** Prompts are versioned files or classes, reviewed like code, and every call logs the prompt version it used (`ai-safety.2`).
- [ ] **3.** A change of provider or model has an ADR and a full eval run (`ai-safety.3`).

### Data sent to providers

- [ ] **4.** The provider receives only the data classes allowed for it, and only what the task needs. No secrets or credentials are sent (`ai-safety.4`).
- [ ] **5.** Prompts, retrieval context and tool results contain only the current tenant's data, and only data the acting user may view (`ai-safety.5`).
- [ ] **6.** Retrieval filters by tenant and permissions inside the query to the vector store or search index, not after generation. Embeddings are stored with the tenant ID, model name and vector dimension (`ai-safety.6`).
- [ ] **7.** Tenant data isn't used to train or fine-tune models without permission recorded for that tenant (`ai-safety.7`).
- [ ] **8.** If tenants can opt out, an opted-out tenant's data reaches no provider (`ai-safety.8`).

### Prompt injection and authorization

- [ ] **9.** User-supplied and retrieved content is kept apart from instructions, and marked as data. The model is never told to obey instructions found in it (`ai-safety.9`).
- [ ] **10.** Permissions are checked in code, against the acting user, every time. The model decides no authorization (`ai-safety.10`).

### Output

- [ ] **11.** Output is treated as untrusted: escaped when displayed, never executed or used in SQL, shell commands, file paths, `eval` or redirects, and its URLs are checked before they are rendered as links (`ai-safety.11`, `frontend.9`).
- [ ] **12.** Structured output is validated with Laravel's Validator before use. Invalid output gets a bounded retry, then the defined fallback (`ai-safety.12`).
- [ ] **13.** Output isn't sent to anyone, by email, message or webhook, without the user's confirmation, unless the requirements say so and security-reviewer approved it (`ai-safety.13`).

### Tools and agents

- [ ] **14.** The tools a model can call are allowlisted for this feature, and each tool enforces the acting user's permissions and the tenant scope itself (`ai-safety.14`).
- [ ] **15.** Tools that change or delete data, spend money or contact people run only after the user's explicit confirmation (`ai-safety.15`).
- [ ] **16.** Decisions with significant effects on people, money or access are approved by a person. The model only proposes (`ai-safety.16`).

### Cost and reliability

- [ ] **17.** The recorded limits are enforced: token caps per request, per-user rate limits and per-tenant budgets, with an alert at the threshold (`ai-safety.17`).
- [ ] **18.** Every call has a timeout, and retries with backoff on rate-limit and overload errors. Users get the defined fallback when the model is unavailable (`ai-safety.18`).

### Logging, evals and transparency

- [ ] **19.** Every call logs the feature, tenant, prompt version, model, input and output tokens, latency, cost and outcome. Prompt and output content is stored only as recorded, with personal data redacted (`ai-safety.19`).
- [ ] **20.** The feature's eval set covers representative cases, edge cases, injection attempts and cross-tenant leakage attempts. It ran for this change, and its results are recorded. Evals aren't part of the default test suite (`ai-safety.20`).
- [ ] **21.** AI-generated content is labelled where `product-context.md` requires it, and users can report bad output (`ai-safety.21`).
- [ ] **22.** The default test suite doesn't call the model provider: the AI service is faked at its interface (`testing.5`).

## Related

- Rules: `ai-safety.md`, `tenancy.md`, `security.md`
- Role: `.agents/roles/ai-engineer.md`
- Context: `.agents/context/known-constraints.md` (data classes per provider, AI limits), `.agents/context/product-context.md` (labelling)
- Checklists: [security-review.md](security-review.md), [tenant-isolation.md](tenant-isolation.md), [integration-review.md](integration-review.md)
