# Real-World Examples & Anti-Patterns

This document provides concrete, side-by-side comparisons of common LLM anti-patterns versus the Karpathy-compliant approach across the four principles.

---

## 1. Think Before Coding

### Scenario A: Unstated Assumptions on Scope & Data

**User Request:** *"Add a feature to export user transactions to CSV."*

#### ❌ The LLM Anti-Pattern (Silent Assumptions & Bloat)
The LLM assumes all records can fit in memory, writes them to a hardcoded local file, picks arbitrary column names, and ignores permissions:

```python
# LLM writes this without asking anything
def export_transactions():
    transactions = db.session.query(Transaction).all() # Danger: OOM on 1M rows
    with open('/tmp/export.csv', 'w') as f:
        writer = csv.writer(f)
        writer.writerow(['id', 'amount', 'created_at'])
        for t in transactions:
            writer.writerow([t.id, t.amount, t.created_at])
    return '/tmp/export.csv'
```

#### ✅ The Karpathy Approach (Surface Assumptions & Options First)
Before writing any code, the agent identifies the key ambiguities and asks or states assumptions:

```markdown
Before implementing `export_transactions`, I've identified four key assumptions to clarify:

1. **Volume & Streaming:** How large is the expected transaction volume?
   - If < 1,000 rows: In-memory generation is fast and simple.
   - If > 10,000 rows: Streaming generator / chunked query is required to prevent memory exhaustion.
2. **Delivery Mechanism:** 
   - Option A: Direct HTTP streaming response (browser download).
   - Option B: Background job (Celery/Worker) generating a signed S3 URL.
3. **Fields & Masking:** Should sensitive fields (e.g. card number, user email) be masked or included?
4. **Permissions/Scope:** Export transactions for the authenticated user only, or is this an admin-wide export?

**Recommendation:** For an authenticated user endpoint, stream chunked CSV directly via HTTP response for the user's own transactions. Shall I proceed with this?
```

---

### Scenario B: Multiple Valid Interpretations

**User Request:** *"Make the user profile page faster."*

#### ❌ The LLM Anti-Pattern (Silent Choice)
The model guesses that Redis caching is what the user wants, pulls in a Redis client, adds 150 lines of cache invalidation logic, and never checks where the bottleneck actually is.

#### ✅ The Karpathy Approach
The agent surfaces the candidate interpretations and profiles before modifying:
1. **Database Bottleneck:** Is it N+1 queries fetching user followers/posts? (Fix: Eager load with `joinedload` or `select_related`).
2. **Payload Bottleneck:** Is the API returning megabytes of uncompressed avatar or history data? (Fix: Paginate or select specific fields).
3. **Frontend Rendering:** Is a heavy client component re-rendering? (Fix: Memoization or lazy loading).

---

## 2. Simplicity First

### Scenario A: Over-Abstracted Calculations

**User Request:** *"Add a 15% discount for premium members at checkout."*

#### ❌ The LLM Anti-Pattern (Enterprise Factory Architecture)
```typescript
// 120 lines of speculative design patterns for a simple percentage
interface IDiscountStrategy {
  calculate(subtotal: number): number;
  canApply(userTier: string): boolean;
}

class PremiumDiscountStrategy implements IDiscountStrategy {
  private readonly rate: number = 0.15;
  canApply(userTier: string): boolean {
    return userTier === 'PREMIUM';
  }
  calculate(subtotal: number): number {
    return subtotal * (1 - this.rate);
  }
}

class DiscountStrategyFactory {
  private static strategies: Map<string, IDiscountStrategy> = new Map();
  static register(tier: string, strategy: IDiscountStrategy) { ... }
  static getStrategy(tier: string): IDiscountStrategy { ... }
}
```

#### ✅ The Karpathy Approach (Minimum Code)
```typescript
export function applyMemberDiscount(subtotal: number, isPremium: boolean): number {
  if (isPremium && subtotal > 0) {
    return subtotal * 0.85;
  }
  return subtotal;
}
```
*Rule:* Only introduce strategy patterns or factories when there are actually 4+ complex, divergent discount rules that change independently.

---

### Scenario B: Speculative Configuration & Error Handling

**User Request:** *"Write a function to read our app config file (`config.json`)."*

#### ❌ The LLM Anti-Pattern
Adds support for XML, YAML, TOML, remote URL fetching, automatic file watchers, and retry backoffs:
```python
def load_config(path='config.json', format='json', allow_remote=False, max_retries=5, watch=False):
    # 80 lines handling YAML fallbacks, exponential backoff, file system events...
```

#### ✅ The Karpathy Approach
```python
import json
from pathlib import Path

def load_config(config_path: Path = Path("config.json")) -> dict:
    with open(config_path, "r", encoding="utf-8") as f:
        return json.load(f)
```

---

## 3. Surgical Changes

### Scenario A: Collateral Damage During Bug Fix

**User Request:** *"Fix the off-by-one error in pagination calculation."*

#### ❌ The LLM Anti-Pattern (Drive-By Refactoring)
The model fixes the bug on line 42, but also re-formats line 1-40 with single quotes, replaces `var` with `const`, deletes a comment it thought was "obvious", and reorganizes imports:

```diff
- import { fetchItems } from "./api";
- import { formatDate } from "../utils/date";
+ import { formatDate } from '../utils/date';
+ import { fetchItems } from './api';

- // Note: legacy API expects 1-indexed pages from client
- function getPageOffset(page, pageSize) {
-   var offset = (page - 1) * pageSize;
-   return offset + 1; // bug here
- }
+ function getPageOffset(page: number, pageSize: number): number {
+   return (page - 1) * pageSize;
+ }
```

#### ✅ The Karpathy Approach (Pure Surgical Diff)
Only the offending line is touched. Comments and local style are strictly preserved:

```diff
  // Note: legacy API expects 1-indexed pages from client
  function getPageOffset(page, pageSize) {
-   var offset = (page - 1) * pageSize;
-   return offset + 1;
+   return (page - 1) * pageSize;
  }
```

---

### Scenario B: Cleaning Up Only Your Own Mess

**User Request:** *"Replace our old MD5 hashing helper with SHA-256 for password reset tokens."*

#### ❌ The LLM Anti-Pattern
The model notices an unrelated unused function `generateLegacySessionId()` in the same file and deletes it. That function was used by a background cron job in another repository or branch!

#### ✅ The Karpathy Approach
- Replace the MD5 hashing logic with SHA-256.
- Remove `import hashlib` if no longer used, or remove `md5` import that **your** change obsoleted.
- Leave `generateLegacySessionId()` untouched. If you notice it might be dead code, mention it in your final chat message:
  > *"Note: I noticed `generateLegacySessionId()` in `auth_utils.py` has no local references. I left it untouched per surgical editing guidelines. Let me know if you'd like me to remove it in a separate task."*

---

## 4. Goal-Driven Execution

### Scenario: Fixing a Token Expiration Bug

**User Request:** *"When a refresh token expires, the client throws an unhandled promise rejection instead of redirecting to login."*

#### ❌ The LLM Anti-Pattern (Vague, Hope-Driven Editing)
1. Edits `client.ts` based on intuition.
2. Says: *"I have added a try/catch block. It should now redirect to login."*
3. No tests written.
4. Turns out the catch block swallowed 401s from normal API calls, breaking the rest of the application.

#### ✅ The Karpathy Approach (Test-First Reproducer & Verification Gate)

```text
Plan:
1. Write reproducing unit test:
   - Mock API returning 401 with 'refresh_token_expired' code.
   - Assert `router.push('/login')` is called and rejection is handled cleanly.
   - Verify: Test fails with current code (reproduces the unhandled rejection).

2. Implement surgical fix in interceptor:
   - Catch refresh token expiration error specifically.
   - Dispatch auth logout action and navigation.
   - Verify: Reproduction test passes.

3. Regression check:
   - Run existing suite for standard 401s, 403s, and network errors.
   - Verify: All 42 tests pass with 0 regressions.
```

The agent runs the test commands using `run_command` and iterates until every verification criterion is green before reporting completion to the user.
