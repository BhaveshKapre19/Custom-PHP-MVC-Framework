# Andrej Karpathy Skills: Real-World Examples & Anti-Patterns

This document demonstrates concrete, real-world comparisons between common LLM coding anti-patterns and the Karpathy-compliant approach across the four principles.

---

## Pillar 1: Think Before Coding

### Scenario 1: Hidden Assumptions on Scope & Data

**User Request:** *"Add a function to export user records to CSV."*

#### ❌ The LLM Anti-Pattern (Silent Assumptions & Memory Danger)
The LLM silently assumes the entire dataset fits in memory, dumps it to an arbitrary file path, and picks arbitrary fields:

```python
# LLM writes this without asking anything
import csv
from models import User

def export_users_csv():
    # Danger: Will trigger Out-Of-Memory (OOM) if 100k users exist
    users = User.query.all()
    with open('/tmp/users.csv', 'w') as f:
        writer = csv.writer(f)
        writer.writerow(['id', 'email', 'name'])
        for u in users:
            writer.writerow([u.id, u.email, u.name])
    return '/tmp/users.csv'
```

#### ✅ The Karpathy Approach (Surface Assumptions & Options First)
Before writing code, the agent surfaces the assumptions and clarifies:

```markdown
Before implementing `export_users_csv`, I've surfaced four key assumptions to clarify:

1. **Volume & Memory Safety:** How large is the user dataset?
   - If small (< 1,000 rows): Simple in-memory CSV generation is fine.
   - If large (> 10,000 rows): We must use streaming/chunking to avoid server memory exhaustion.
2. **Delivery Mechanism:**
   - Option A: Return a streaming HTTP response (browser download).
   - Option B: Generate asynchronously via worker and upload to object storage (S3/GCS) with a signed URL.
3. **Sensitive Fields:** Are fields like `hashed_password`, `ssn`, or `phone_number` excluded?
4. **Permissions:** Is this an admin-only export or tenant-scoped?

**Recommendation:** For standard admin downloads under 10k rows, stream chunked CSV directly in an HTTP response. Shall I proceed with this?
```

---

### Scenario 2: Multiple Valid Interpretations

**User Request:** *"Optimize our search function."*

#### ❌ The LLM Anti-Pattern (Silent Guess)
The LLM assumes "optimize" means adding Redis caching, writes 200 lines of cache invalidation code, and introduces a Redis dependency without checking whether the bottleneck is database indexing or network payload size.

#### ✅ The Karpathy Approach (Presenting Tradeoffs)
The agent outlines the valid interpretations and profiling steps:
```markdown
"Optimize search" can target three distinct bottlenecks:

1. **Query Execution Time (Database):**
   - Add targeted indexes on `title` and `category_id`.
   - Estimated latency drop: ~800ms -> ~40ms.
2. **Throughput / Server Load (Caching):**
   - Cache top 500 search queries in memory or Redis with TTL.
   - Saves DB CPU on repetitive searches.
3. **Payload / Rendering Speed (Client):**
   - Paginate results (limit: 20) instead of returning 5,000 items.

**Recommendation:** Paginate and add database index first (simplest, zero new infrastructure).
```

---

## Pillar 2: Simplicity First

### Scenario 1: Over-Abstracted Calculations

**User Request:** *"Add a 10% discount for orders over \$100."*

#### ❌ The LLM Anti-Pattern (Enterprise Factory Boilerplate)
```typescript
// 85 lines of premature abstraction for 1 calculation
export interface IDiscountStrategy {
  isApplicable(order: Order): boolean;
  applyDiscount(order: Order): number;
}

export class OrderThresholdDiscountStrategy implements IDiscountStrategy {
  constructor(private threshold: number, private rate: number) {}
  isApplicable(order: Order): boolean {
    return order.total >= this.threshold;
  }
  applyDiscount(order: Order): number {
    return order.total * (1 - this.rate);
  }
}

export class DiscountStrategyResolver {
  private static strategies: IDiscountStrategy[] = [];
  public static register(strategy: IDiscountStrategy) { ... }
  public static resolve(order: Order): IDiscountStrategy | null { ... }
}
```

#### ✅ The Karpathy Approach (Minimum Code that Solves the Problem)
```typescript
export function applyThresholdDiscount(subtotal: number): number {
  if (subtotal >= 100) {
    return subtotal * 0.90;
  }
  return subtotal;
}
```
*Rule:* Only introduce strategy patterns or factories when there are 4+ distinct, divergent discount algorithms with separate business lifecycles.

---

### Scenario 2: Speculative Configurations & Impossible Defenses

**User Request:** *"Read the database connection URL from an environment variable."*

#### ❌ The LLM Anti-Pattern
```python
# 60 lines with 5 fallback mechanisms, URL parsing, regex validation, retry hooks
def get_db_url(env_var="DATABASE_URL", default=None, validate=True, retry_attempts=3, log_mask=True):
    ...
```

#### ✅ The Karpathy Approach
```python
import os

def get_db_url() -> str:
    url = os.environ.get("DATABASE_URL")
    if not url:
        raise ValueError("DATABASE_URL environment variable is required")
    return url
```

---

## Pillar 3: Surgical Changes

### Scenario 1: Collateral Formatting and Re-ordering

**User Request:** *"Fix the regex in `validateEmail` to support `+` aliases."*

#### ❌ The LLM Anti-Pattern (Drive-By Refactoring)
The model fixes the regex, but also reformats single quotes to double quotes, replaces `function` with arrow functions, and reorders imports across the whole file:

```diff
- import { sanitize } from "./sanitizer";
- import { Logger } from "../utils/logger";
+ import { Logger } from "../utils/logger";
+ import { sanitize } from "./sanitizer";

- // Legacy email validator for customer portal
- export function validateEmail(email) {
-   const re = /^[a-zA-Z0-9._]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
-   return re.test(email);
- }
+ export const validateEmail = (email: string): boolean => {
+   const re = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
+   return re.test(email);
+ };
```

#### ✅ The Karpathy Approach (Pure Surgical Diff)
Only the regex pattern is adjusted. Existing comments, function declarations, and imports remain intact:

```diff
  // Legacy email validator for customer portal
  export function validateEmail(email) {
-   const re = /^[a-zA-Z0-9._]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
+   const re = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
    return re.test(email);
  }
```

---

### Scenario 2: Clean Up Only Your Own Mess

**User Request:** *"Replace `moment` with native `Date` in `formatDisplayDate`."*

#### ❌ The LLM Anti-Pattern
While replacing `moment`, the agent notices `legacyCalendarParser()` in the same file is unused and deletes it. But `legacyCalendarParser` was imported dynamically by a legacy worker!

#### ✅ The Karpathy Approach
- Replace `moment` with native `Date` inside `formatDisplayDate`.
- Remove `import moment from 'moment'` because **your change** rendered it unused.
- Do NOT touch `legacyCalendarParser()`. Note it in chat if you suspect it is obsolete.

---

## Pillar 4: Goal-Driven Execution

### Scenario: Test-First Bug Fix for Sorting Flaw

**User Request:** *"Users report that scoreboards with tie scores shuffle randomly on every reload."*

#### ❌ The LLM Anti-Pattern (Unverified Intuition)
The LLM immediately edits the sort function and announces: *"I have made the sorting stable."* It never tests with duplicate scores, and in fact the bug persists under pagination.

#### ✅ The Karpathy Approach (Reproduce First, Loop Until Verified)

**Step 1: Write Reproducer Test**
```python
def test_sort_scoreboard_preserves_tie_order():
    scores = [
        {"id": 1, "name": "Alice", "score": 100},
        {"id": 2, "name": "Bob", "score": 100},
        {"id": 3, "name": "Charlie", "score": 90},
    ]
    result = sort_scoreboard(scores)
    # Verify deterministic tie-breaking by ID
    assert [u["id"] for u in result] == [1, 2, 3]
```

**Step 2: Run Reproducer**
- Execute test command -> **Fails** as expected (reproduces the bug).

**Step 3: Surgical Fix**
```python
def sort_scoreboard(scores: list[dict]) -> list[dict]:
    return sorted(scores, key=lambda x: (-x["score"], x["id"]))
```

**Step 4: Verify & Regression Check**
- Execute test command -> **Passes** cleanly.
- Run full project test suite -> **Zero regressions**.
