# The Four LLM Coding Failure Modes

This document analyzes the psychological and structural root causes behind the four primary failure modes identified by Andrej Karpathy, and defines concrete operational constraints to counteract each one.

---

## Failure Mode 1: Silent Assumption Drift

### The Pathology
LLMs are trained on vast corpora where completions are generated with high confidence. When faced with an incomplete or underspecified prompt (e.g. *"add caching"*, *"clean up data"*), the model inherently dislikes pausing. It predicts the most statistically probable continuation, filling in the blanks silently:
- Assumes authentication mechanism without checking
- Assumes database ORM without inspecting `package.json` or `pyproject.toml`
- Assumes local filesystem storage instead of S3/GCS
- Assumes single-tenant usage instead of multi-tenant

### Antigravity Countermeasure
1. **The Inversion Rule:** Treat ambiguity as a blocking condition, not an invitation to extrapolate.
2. **Interactive Clarification:** Use `ask_question` whenever:
   - There are 2+ distinct architectural options with differing tradeoffs.
   - The user request touches security, data retention, or breaking API changes.
3. **Graph Inspection:** Use `codebase-memory-mcp` (`search_graph`, `get_code_snippet`) and `.brain/` to establish ground truth before asking the user basic questions that are already answered in the code.

---

## Failure Mode 2: Premature & Bloated Abstractions

### The Pathology
LLMs generate abstractions because their training data contains countless architectural pattern tutorials (Repository Pattern, Strategy Pattern, Visitor Pattern, Abstract Factories). When asked to write a 10-line calculation, the LLM hallucinates enterprise-grade boilerplate:
- Creates abstract base classes for single implementations
- Adds speculative generics `<T, U, V>` when concrete types are known
- Wraps basic dictionary access in custom validator / manager / config classes
- Adds fallback handling for situations that are mathematically or logically impossible

### Antigravity Countermeasure
1. **Rule of Three:** Do not introduce an abstraction until code is duplicated in at least 3 distinct places.
2. **YAGNI (You Aren't Gonna Need It):** If a feature is not in the prompt or direct requirements, it is forbidden to add it.
3. **Senior Code Reviewer Metric:** Before finalizing any new file or function, evaluate:
   - What is the line count?
   - How many layers of indirection exist between the input and output?
   - Can this be written as a pure function using standard library primitives?

---

## Failure Mode 3: Drive-By Refactoring & Collateral Damage

### The Pathology
LLMs process tokens holistically. When rewriting a block of code, the attention mechanism often slightly tweaks neighboring lines:
- Replaces double quotes with single quotes or vice versa
- Reorders imports alphabetically according to PEP8 or ESLint preferences
- Removes comments that the model considers redundant
- Renames local variables to "cleaner" names
- Deletes "dead" code that is actually referenced dynamically or in external repositories

This results in noisy, high-churn git diffs that obscure the actual fix and break blame history.

### Antigravity Countermeasure
1. **Targeted Diffs Only:** Always use `edit_file` with the smallest possible contiguous replacement block.
2. **Comment Inviolability:** Comments are treated as mission-critical documentation. Never delete or rephrase an existing comment unless the logic it documents is explicitly altered.
3. **Call Graph Tracing:** Before changing any function name, signature, or parameter default:
   - Execute `trace_path(function_name=..., direction="inbound")`.
   - Verify every caller site across the codebase.
4. **Zero Collateral Cleanup:** Only clean up items that your changes directly rendered unused. Do not touch existing warnings or lint issues outside the requested scope.

---

## Failure Mode 4: Vague & Unverified Execution

### The Pathology
LLMs are prone to "hallucinating success":
- Writing code that looks syntactically plausible but has a fatal runtime bug
- Announcing: *"I have fixed the issue and everything is working properly"* without running a single test command or reproduction script
- Modifying a regex without verifying matching against test strings

### Antigravity Countermeasure
1. **Declarative Verification Gates:** Every plan must specify the verification step before running code:
   `[Action] -> Verify: [Exact Command or Script]`
2. **Test-First Bug Reproduction:** Never fix a bug without first reproducing it with a test or reproduction script that fails. Once the fix is applied, the reproduction test must turn green.
3. **Automated Verification Loop:** Use `run_command` to execute tests, linters, or typecheckers (`npm test`, `pytest`, `cargo test`, `dart test`, `tsc --noEmit`).
4. **Proof Over Assertions:** Never tell the user something works until the terminal output proves it.
