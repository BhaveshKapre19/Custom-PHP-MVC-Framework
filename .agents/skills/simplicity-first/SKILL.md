---
name: simplicity-first
description: Enforce extreme simplicity, eliminate speculative abstractions, apply YAGNI (You Aren't Gonna Need It), and prevent code bloat. Use when writing new features, refactoring, or reviewing code.
---

# Simplicity First (Anti-Bloat & YAGNI Protocol)

The **Simplicity First** skill aggressively prevents overengineering, unrequested configurability, and premature abstraction in AI-generated code.

---

## When to Activate This Skill

- When writing new functions, classes, or modules.
- When refactoring existing complex code.
- When code diffs exceed 100 lines for tasks that should be straightforward.
- When an AI response begins creating interfaces or base classes with only a single implementation.

---

## The Simplicity Rules

### 1. The Rule of Single Implementation
- **Never** create an interface, abstract base class, or protocol if there is only one concrete implementation.
- Write the concrete class or function directly.
- Only extract an interface when a second, genuinely distinct implementation is required today.

### 2. Zero Speculative Configuration
- Do **not** add optional parameters, flags, or configuration keys that were not requested by the user.
- Do **not** build "pluggable adapters" or "extensible registries" unless explicitly instructed.
- Hardcode sensible defaults for internal constants instead of exposing endless configuration knobs.

### 3. No Paranoid Error Defenses
- Handle real, expected edge cases (e.g. invalid user input, network failure, missing file).
- Do **not** add 50 lines of defensive assertions or recovery logic for internal impossible states.
- Rely on language invariants, strong typing, and standard exceptions.

### 4. The 200 vs 50 Benchmark
- If your implementation is 200 lines long, pause and review it:
  - Can 100 lines of custom helper code be replaced by standard library methods (`map`, `filter`, `itertools`, `Path`, `json`, etc.)?
  - Can multiple nested classes be collapsed into a single pure function?
  - If yes, rewrite it down to 50 lines before showing it to the user.

---

## The Senior Engineer Complexity Audit

Before committing or outputting code, ask:

| Complexity Question | Red Flag | Simple Remedy |
|---|---|---|
| Are there layers of indirection? | Caller -> Wrapper -> Handler -> Factory -> Service | Direct call: Caller -> Function |
| Are there unused arguments? | `def process(data, options=None, retry_count=3, hook=None)` | `def process(data)` |
| Are there generic types for no reason? | `class Storage<T extends Serializable & Cloneable>` | `class Storage` |
| Is a custom data structure used? | Custom linked list, custom trie | Native `list`, `dict`, `set`, `Map` |
| Is an external dependency introduced? | Adding a library for something simple (e.g., date formatting, UUID) | Use built-in standard library |

---

## Code Reduction Pattern

```python
# ❌ Bloated Approach (50 lines)
class NumberValidatorStrategy(ABC): ...
class PositiveIntegerValidator(NumberValidatorStrategy): ...
class ValidationPipeline: ...

# ✅ Simplicity-First Approach (4 lines)
def validate_positive_int(val: int) -> bool:
    if not isinstance(val, int) or val <= 0:
        raise ValueError("Must be a positive integer")
    return True
```
