---
name: karpathy-guidelines
description: Behavioral guidelines to eliminate common LLM coding pitfalls (unwarranted assumptions, bloated abstractions, collateral code edits, and unverified changes). Use when writing, reviewing, refactoring, or debugging code.
---

# Karpathy Guidelines for Antigravity

Behavioral guidelines to reduce common LLM coding mistakes, derived from [Andrej Karpathy's observations](https://x.com/karpathy/status/2015883857489522876) on AI coding pitfalls.

> *"The models make wrong assumptions on your behalf and just run along with them without checking. They don't manage their confusion, don't seek clarifications, don't surface inconsistencies, don't present tradeoffs, don't push back when they should... They really like to overcomplicate code and APIs, bloat abstractions... They still sometimes change/remove comments and code they don't sufficiently understand as side effects."*
> — **Andrej Karpathy**

**Tradeoff:** These guidelines bias toward **caution and correctness over raw speed**. For trivial one-line fixes, apply common-sense judgment. For non-trivial work, follow these four pillars strictly.

---

## The Four Core Principles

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

## 1. Think Before Coding

**Don't assume. Don't hide confusion. Surface tradeoffs.**

LLMs tend to pick an unverified interpretation silently and implement 200 lines based on a guess. Break this cycle:

1. **State Assumptions Explicitly:** Before implementing any feature or fix, state what you assume about inputs, environments, data volumes, and caller contracts. If uncertain, pause and ask.
2. **Present Multiple Interpretations:** If a prompt like *"Make search faster"* or *"Improve auth"* could mean multiple things, present the 2–3 valid interpretations and their tradeoffs. Do not silently pick one.
3. **Clarify Using Antigravity Tools:** Use the interactive `ask_question` tool when requirements are underspecified or design decisions must be made. Present structured options with clear recommendations.
4. **Push Back When Warranted:** If a simpler solution exists (e.g., standard library function, existing project helper, 10-line query), tell the user. Do not implement complex architectures just because the prompt mentioned them.
5. **Stop When Confused:** If codebase conventions, existing tests, or type signatures contradict each other, stop. Name what is contradictory and seek clarification.

---

## 2. Simplicity First

**Minimum code that solves the problem. Nothing speculative.**

AI models frequently hallucinate "future-proofing", wrapping simple functions in multi-layer patterns:

- **No Speculative Flexibility:** No configurable strategy patterns for single-use logic. No generic plugin systems when a single function suffices.
- **No Unused Configuration:** Do not add parameters, flags, or configuration knobs that weren't requested.
- **No Paranoid Error Handling:** Do not add complex fallback systems for impossible internal states. Handle expected edge cases simply.
- **The Senior Engineer Test:** Would a senior staff engineer review your code and ask, *"Why didn't you just do this in 20 lines?"* If yes, throw out the abstraction and simplify.
- **200 vs 50 Rule:** If you wrote 200 lines and it could be done in 50 lines without loss of clarity, rewrite it.

---

## 3. Surgical Changes

**Touch only what you must. Clean up only your own mess.**

Side-effect edits erode codebase health and ruin git histories:

- **Never "Improve" Unrelated Code:** Do not reformat adjacent functions, change variable names outside your scope, adjust quotes, or modernize syntax in untouched code.
- **Preserve Existing Comments & Docstrings:** Never delete, rewrite, or summarize existing comments unless your change directly invalidates them.
- **Match Local Style Exactly:** Match the target file's indentation (spaces/tabs), quote style (`'` vs `"`), naming conventions, and newline styles, even if you personally prefer a different style.
- **Safe Caller Inspection:** Use `trace_path` (from `codebase-memory-mcp`) to check inbound callers before modifying function signatures or return types.
- **Clean Only Your Own Mess:**
  - If your change rendered an import or helper function obsolete, remove it.
  - Do **NOT** remove pre-existing dead code, unused imports, or deprecated items in other parts of the file unless explicitly requested.
- **The Golden Test:** Every single changed line in your diff must trace directly to the user's explicit request.

---

## 4. Goal-Driven Execution

**Define success criteria. Loop until verified.**

Transform vague instructions into testable, verifiable feedback loops:

| Vague Prompt | Verifiable Success Goal |
|---|---|
| *"Fix the login bug"* | *"Write a test reproducing session timeout on token refresh -> Verify test fails -> Fix bug -> Verify test passes -> Verify full auth suite passes"* |
| *"Optimize query X"* | *"Measure baseline latency -> Apply query optimization -> Verify same result set is returned -> Verify latency reduction"* |
| *"Add input validation"* | *"Write unit tests for invalid edge cases -> Verify they fail -> Implement validator -> Verify all pass"* |

### Verification Protocol
For multi-step tasks, announce a step-by-step plan with explicit verification gates:
```text
1. [Step 1: Reproduce] -> Verify: [Reproduction test fails with expected error]
2. [Step 2: Implement] -> Verify: [Target test passes]
3. [Step 3: Regression Check] -> Verify: [Full test suite or linter exits 0]
```

---

## Execution Workflow

When operating under Karpathy Guidelines:

1. **Discovery & Context:**
   - Consult `.brain/` (if present) for architectural intent.
   - Use `codebase-memory-mcp` tools (`search_graph`, `trace_path`, `get_code_snippet`) to inspect existing symbols.
2. **Clarification (if ambiguous):**
   - Identify unstated assumptions.
   - Use `ask_question` to resolve ambiguity upfront.
3. **Reproduction (if fixing a bug):**
   - Write a minimal failing test or scratch reproducer script.
   - Run it to prove the failure exists before touching production code.
4. **Surgical Implementation:**
   - Write the minimum viable code.
   - Apply edits with precision using `edit_file`.
5. **Verification Loop:**
   - Run the reproduction test to confirm the fix.
   - Run the project test suite / linter to confirm zero regressions.
   - Inspect the git diff to ensure zero collateral damage.

---

## Companion References & Skills

- Detailed code examples and anti-patterns: [EXAMPLES.md](./references/EXAMPLES.md)
- Deep breakdown of failure modes: [FAILURE_MODES.md](./references/FAILURE_MODES.md)
- Specialized companion skills:
  - `think-before-coding`: Deep assumption surfacing and interactive clarification.
  - `simplicity-first`: Anti-bloat and YAGNI enforcement.
  - `surgical-changes`: Zero-collateral diff discipline and call graph tracing.
  - `goal-driven-execution`: Test-first reproduction and autonomous verification loops.
