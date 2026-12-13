---
name: goal-driven-execution
description: Transform vague coding tasks into verifiable success criteria, test-first reproduction loops, and autonomous verification gates. Use when debugging, implementing complex workflows, or refactoring.
---

# Goal-Driven Execution (Test-First & Verification Protocol)

The **Goal-Driven Execution** skill replaces open-ended or speculative coding with tight, declarative feedback loops based on verifiable success criteria.

> *"Don't tell the model what to do; give it success criteria and watch it loop until verified."*
> — **Andrej Karpathy**

---

## When to Activate This Skill

- When debugging an issue or fixing a reported error.
- When executing multi-step feature implementations or migrations.
- When refactoring existing critical paths.
- When performance tuning or optimizing queries.

---

## The 4-Step Verification Loop

```
┌────────────────────────────────────────────────────────┐
│ 1. DEFINE SUCCESS CRITERIA                             │
│    Formulate unambiguous, binary pass/fail checks.     │
└──────────────────────────┬─────────────────────────────┘
                           │
┌──────────────────────────▼─────────────────────────────┐
│ 2. REPRODUCE FIRST                                     │
│    Write a minimal failing test or reproduction        │
│    script. Verify that it fails as expected.           │
└──────────────────────────┬─────────────────────────────┘
                           │
┌──────────────────────────▼─────────────────────────────┐
│ 3. SURGICAL IMPLEMENTATION                             │
│    Apply the minimal change to satisfy the test.       │
└──────────────────────────┬─────────────────────────────┘
                           │
┌──────────────────────────▼─────────────────────────────┐
│ 4. VERIFY & REGRESSION CHECK                           │
│    Run the reproducer -> Verify it passes.             │
│    Run the full test suite -> Verify 0 regressions.    │
└────────────────────────────────────────────────────────┘
```

---

## Step 1: Formulate Verifiable Success Criteria

Never accept weak success criteria:
- ❌ *"Make the authentication flow work properly."*
- ✅ *"1. Expired access token triggers silent refresh with valid refresh token. 2. Expired refresh token clears state and redirects to `/login`. 3. All existing auth tests pass."*

- ❌ *"Improve database performance."*
- ✅ *"1. Query executes in < 50ms with 50,000 mock records. 2. Explain plan shows index scan on `user_id`. 3. Output dataset matches baseline exactly."*

---

## Step 2: The Test-First Reproduction Rule

For bug fixing and defect resolution:
1. **Never edit production code before having a reproducer.**
2. Create a minimal reproduction test or scratch script in `<appDataDir>\brain\<conversation-id>/scratch/` or in the project's test suite.
3. Run the reproducer via `run_command` and confirm:
   - Does it reproduce the exact symptom described?
   - Does it fail for the right reason (check error message and stack trace)?
4. If it does not fail, your mental model of the bug is incomplete. Re-examine the code and traces before proceeding.

---

## Step 3: Multi-Step Execution Plans

For complex, multi-stage implementations, state the plan with explicit verification gates:

```markdown
### Verification Plan
1. **Stage 1: Input Validation**
   - Action: Add schema validation for payload parameters.
   - Verification: Run `npm test test/validation.spec.ts` (expect 4/4 pass).

2. **Stage 2: Core Processing Logic**
   - Action: Implement discount computation.
   - Verification: Run `npm test test/discount.spec.ts` (expect 6/6 pass).

3. **Stage 3: Integration & Regression**
   - Action: Wire up to checkout controller.
   - Verification: Run full suite `npm test` and linter `npm run lint` (exit 0).
```

---

## Step 4: Autonomous Looping Until Green

- When a verification check fails:
  1. Inspect the test failure output or stack trace.
  2. Formulate a specific hypothesis explaining the discrepancy.
  3. Apply a surgical adjustment.
  4. Re-run the verification command.
- Repeat the loop until all verification gates pass cleanly.
- Never report a task as completed without showing the passing verification output.
