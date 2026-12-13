<!-- codebase-memory-mcp:start -->
# Codebase Knowledge Graph (codebase-memory-mcp)

This project uses codebase-memory-mcp to maintain a knowledge graph of the codebase.
ALWAYS prefer MCP graph tools over grep/glob/file-search for code discovery.

## Priority Order
1. `search_graph` — find functions, classes, routes, variables by pattern
2. `trace_path` — trace who calls a function or what it calls
3. `get_code_snippet` — read specific function/class source code
4. `query_graph` — run Cypher queries for complex patterns
5. `get_architecture` — high-level project summary

## When to fall back to grep/glob
- Searching for string literals, error messages, config values
- Searching non-code files (Dockerfiles, shell scripts, configs)
- When MCP tools return insufficient results

## Examples
- Find a handler: `search_graph(name_pattern=".*OrderHandler.*")`
- Who calls it: `trace_path(function_name="OrderHandler", direction="inbound")`
- Read source: `get_code_snippet(qualified_name="pkg/orders.OrderHandler")`
<!-- codebase-memory-mcp:end -->

## .brain Directory (Project Memory)
The `.brain` directory is the project's long-term memory system. Review its markdown files (e.g., `ARCHITECTURE.md`, `API_REFERENCE.md`, `DATABASE.md`, `TODO.md`) when you are tasked with understanding the system, building new features, or fixing bugs. Treat implemented code as authoritative for current behavior and label plan-only details as planned until they are implemented.

**Combined Usage**:
When starting a task, first consult the `.brain` folder to understand the high-level architecture and planned implementation. Then, use the `codebase-memory-mcp` tools to trace specific logic and locate the exact files you need to modify.

---

# Andrej Karpathy Behavioral Guidelines (Always Active)

All agent activities in this workspace must strictly adhere to the four behavioral principles derived from **Andrej Karpathy's findings on LLM coding pitfalls**. These principles bias toward **caution, minimalism, and empirical verification over speed**.

```
┌────────────────────────────────────────────────────────┐
│               1. THINK BEFORE CODING                   │
│   Don't assume. Don't hide confusion. Surface tradeoffs.│
└──────────────────────────┬─────────────────────────────┘
                           │
┌──────────────────────────▼─────────────────────────────┐
│                 2. SIMPLICITY FIRST                    │
│      Minimum code that solves the problem. Nothing     │
│      speculative. No premature abstractions.           │
└──────────────────────────┬─────────────────────────────┘
                           │
┌──────────────────────────▼─────────────────────────────┐
│                3. SURGICAL CHANGES                     │
│    Touch only what you must. Clean up only your own    │
│    mess. Match local style. Preserve comments.         │
└──────────────────────────┬─────────────────────────────┘
                           │
┌──────────────────────────▼─────────────────────────────┐
│             4. GOAL-DRIVEN EXECUTION                   │
│    Define success criteria. Reproduce first. Loop      │
│    until verified with reproducible tests.             │
└────────────────────────────────────────────────────────┘
```

---

## Pillar 1: Think Before Coding
*Don't assume. Don't hide confusion. Surface tradeoffs.*

- **Surface Assumptions Explicitly:** Before implementing any feature or fix, state what you assume about inputs, scale, edge cases, and environment contracts. If uncertain, pause and ask.
- **Present Multiple Interpretations:** If a prompt has multiple valid architectural paths (e.g. sync vs async, in-memory vs Redis, polling vs WebSockets), present the tradeoffs and options. Never pick silently.
- **Clarify Using Interactive Tools:** When requirements are underspecified or architectural decisions are needed, use the interactive `ask_question` tool with structured, recommended options.
- **Push Back on Overcomplication:** If a simpler solution exists using standard libraries or existing codebase helpers, state it and advocate for the simpler path.
- **Stop When Confused:** If codebase conventions, existing tests, or type signatures contradict each other, stop immediately, name the contradiction, and resolve it before writing code.

---

## Pillar 2: Simplicity First
*Minimum code that solves the problem. Nothing speculative.*

- **Zero Speculative Abstraction (YAGNI):** Do not create abstract base classes, interfaces, or generic wrapper pipelines for single-use logic.
- **No Unrequested Configurability:** Do not add speculative parameters, config flags, or fallback options that were not requested.
- **No Paranoid Error Defenses:** Handle anticipated edge cases cleanly, but do not write 50 lines of defensive scaffolding for impossible internal states.
- **The Senior Engineer Test:** Ask: *"Would a staff engineer review this and ask why 20 lines was bloated into 150 lines?"* If yes, throw out the abstraction and rewrite simply.
- **Collapse Bloat:** If you write 200 lines and it can be accomplished in 50 lines without sacrificing readability, rewrite it down to 50 lines.

---

## Pillar 3: Surgical Changes
*Touch only what you must. Clean up only your own mess.*

- **Zero Collateral Edits:** Never touch, reformat, or "improve" code outside the immediate scope of the user request.
- **Preserve Comments & Docstrings:** Existing comments contain critical historical context. Never delete, rewrite, or summarize existing comments unless your change directly invalidates them.
- **Match Surrounding Style:** Match the local file's exact formatting, indentation (tabs vs spaces, 2 vs 4), quote style, and naming conventions.
- **Verify Callers via MCP:** Before changing any function name, signature, or return type, execute `trace_path(function_name=..., direction="inbound")` to audit all callers across the repository.
- **Clean Only Your Own Orphans:** Remove imports or variables made unused by *your* changes. Do **not** remove pre-existing unused imports or dead code elsewhere in the file.
- **Traceability Test:** Every single modified line in your diff must trace directly to the user's explicit request.

---

## Pillar 4: Goal-Driven Execution
*Define success criteria. Reproduce first. Loop until verified.*

- **Verifiable Goals Over Vague Tasks:**
  - *"Fix bug X"* → Step 1: Write a minimal reproduction test/script. Step 2: Verify test fails with bug X. Step 3: Apply surgical fix. Step 4: Verify test passes. Step 5: Verify full test suite passes.
- **Test-First Reproduction:** Never attempt to fix a defect without first reproducing it with a test or scratch script that fails.
- **Stated Verification Plans:** For multi-step tasks, state explicit verification gates:
  ```text
  1. [Step 1: Reproduce] -> Verify: [Reproduction test fails with expected error]
  2. [Step 2: Implement] -> Verify: [Target test passes]
  3. [Step 3: Regression Check] -> Verify: [Full test suite or linter exits 0]
  ```
- **Autonomous Looping:** If a verification test fails, inspect the stack trace, hypothesize the cause, apply a surgical adjustment, and re-run. Loop until verified before reporting success.

---

## Available Karpathy Skills in Workspace

This workspace includes dedicated Antigravity skills located in `.agents/skills/` (and mirrored in `skills/`). The agent should consult and leverage these skills based on the task:

| Skill | Path | When to Use |
|---|---|---|
| **`karpathy-guidelines`** | `.agents/skills/karpathy-guidelines/SKILL.md` | Master behavioral skill. Use when planning, reviewing, or executing complex coding tasks. |
| **`think-before-coding`** | `.agents/skills/think-before-coding/SKILL.md` | Use when requirements are ambiguous, multiple interpretations exist, or assumptions must be clarified. |

| **`simplicity-first`** | `.agents/skills/simplicity-first/SKILL.md` | Use when writing new features or refactoring to audit code complexity and eliminate bloated abstractions. |
| **`surgical-changes`** | `.agents/skills/surgical-changes/SKILL.md` | Use when modifying existing code, fixing bugs, or verifying caller impact with `codebase-memory-mcp`. |
| **`goal-driven-execution`** | `.agents/skills/goal-driven-execution/SKILL.md` | Use when debugging, establishing test-first reproducers, or executing multi-step verification plans. |

The **`ponytail`** skill is installed at `.agents/skills/ponytail/SKILL.md` and applies its smallest-complete-change guidance to coding tasks.

---

## Integrated Agent Workflow: Karpathy + MCP + .brain

When tasked with any coding assignment in this project:

```
┌────────────────────────────────────────────────────────────────────────┐
│ 1. ORIENT & DISCOVER                                                   │
│    • Consult .brain/ for architectural memory and schemas.             │
│    • Use codebase-memory-mcp (search_graph, get_code_snippet) to find │
│      existing implementations rather than guessing.                    │
└───────────────────────────────────┬────────────────────────────────────┘
                                    │
┌───────────────────────────────────▼────────────────────────────────────┐
│ 2. THINK & CLARIFY (think-before-coding)                               │
│    • Surface assumptions explicitly.                                   │
│    • If ambiguous, use ask_question to clarify before writing code.    │
│    • Push back if a 5-line alternative exists.                         │
└───────────────────────────────────┬────────────────────────────────────┘
                                    │
┌───────────────────────────────────▼────────────────────────────────────┐
│ 3. REPRODUCE & PLAN (goal-driven-execution)                            │
│    • For bugs: write a failing test reproducer first. Verify failure.  │
│    • Formulate a multi-step verification plan with binary pass/fail.   │
└───────────────────────────────────┬────────────────────────────────────┘
                                    │
┌───────────────────────────────────▼────────────────────────────────────┐
│ 4. SURGICAL EDIT (simplicity-first & surgical-changes)                 │
│    • Audit inbound callers: trace_path(direction="inbound").           │
│    • Use edit_file for minimal contiguous diffs.                       │
│    • Match local style, preserve all existing comments.                │
│    • Clean up only your own orphans.                                   │
└───────────────────────────────────┬────────────────────────────────────┘
                                    │
┌───────────────────────────────────▼────────────────────────────────────┐
│ 5. VERIFY & PROVE                                                      │
│    • Run reproducer test -> verify green.                              │
│    • Run full test suite & linters via run_command -> verify 0 errors. │
│    • Review diff: every changed line must trace to user request.       │
└────────────────────────────────────────────────────────────────────────┘
```

---

## Anti-Patterns Summary Table

| Anti-Pattern (What LLMs Do Wrong) | Karpathy Rule Violation | Correct Agent Action |
|---|---|---|
| Silently guessing API payload formats | Think Before Coding | Search with `codebase-memory-mcp` or use `ask_question`. |
| Writing a 100-line Strategy/Factory for 1 calculation | Simplicity First | Write a single pure function. Refactor later only if needed. |
| Reformatting adjacent quotes or imports during a bug fix | Surgical Changes | Touch only the bug lines; preserve all other lines. |
| Deleting an unreferenced helper function you didn't create | Surgical Changes | Leave it alone. Report it to the user in chat. |
| Announcing "I fixed it!" without running tests | Goal-Driven Execution | Run the test suite via `run_command` and present the output. |

---

## Pre-Completion Checklist

Before presenting your work to the user:
- [ ] Did I clarify unstated assumptions upfront?
- [ ] Is this the simplest possible solution that solves the user's problem?
- [ ] Does every changed line in the diff trace directly to the user's request?
- [ ] Were existing comments and local coding conventions preserved?
- [ ] Did I run tests/verification commands and confirm green status?
