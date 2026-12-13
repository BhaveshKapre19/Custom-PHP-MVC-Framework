---
name: think-before-coding
description: Clarify requirements, surface hidden assumptions, present tradeoffs, and push back on premature complexity before modifying or generating code. Use when requests are ambiguous, multi-faceted, or architectural.
---

# Think Before Coding (Pre-Implementation Protocol)

The **Think Before Coding** skill enforces deliberate cognitive pause before modifying or generating code. It targets LLM silent-assumption drift and premature implementation.

---

## When to Activate This Skill

- When a user prompt is brief, ambiguous, or lacks explicit constraints (e.g., *"Make it faster"*, *"Add auth"*, *"Support files"*).
- When multiple architectural paths exist with distinct tradeoffs (e.g., synchronous vs asynchronous, in-memory vs persisted, REST vs WebSocket).
- When a proposed change might break existing contracts or backward compatibility.
- When an overcomplicated solution was requested where a simple 5-line alternative exists.

---

## The Clarification Protocol

### Step 1: Gather Ground Truth First
Do not ask the user questions that can be answered by reading the codebase.
1. Check `.brain/` (if present) for architecture, schemas, and design decisions.
2. Use `codebase-memory-mcp` tools (`search_graph`, `get_code_snippet`, `get_architecture`) to inspect existing conventions, libraries, and patterns.

### Step 2: Surface Unstated Assumptions
State what you assume about:
- **Input scale:** Volume of records, concurrency expectations.
- **Environment:** Browser vs server, cloud vs local, OS dependencies.
- **Data models:** Nullability, unique constraints, sensitive fields.
- **Lifecycle:** Persistent vs ephemeral, caching invalidation policy.

### Step 3: Present Architectural Tradeoffs
When presenting options, structure them concisely:
```markdown
We can approach this in two ways:

1. **Option A: [Approach Name]** (Recommended)
   - *Pros:* Minimal code, no external dependencies, fast to implement.
   - *Cons:* Limited to single-server in-memory state.
   - *Effort:* ~20 lines of code.

2. **Option B: [Approach Name]**
   - *Pros:* Fully distributed, persists across server restarts.
   - *Cons:* Requires Redis dependency and cache eviction management.
   - *Effort:* ~100 lines + dependency setup.

Which direction aligns best with your immediate goals?
```

### Step 4: Use Antigravity's `ask_question` Tool
When user input is required to unblock execution, use the structured `ask_question` tool:
- Prefix your recommended option with `(Recommended)`.
- Frame options as the user's direct response.
- Provide crisp, concrete differentiators.

### Step 5: Push Back When Warranted
If the user asks for a complex pattern (e.g. an abstract factory, a custom micro-framework, or an external library) when a built-in standard library function or existing project utility solves it in 5 lines:
- Politely explain the simpler alternative.
- Provide the estimated complexity comparison.
- Ask if the simpler approach is acceptable before implementing the bloat.
