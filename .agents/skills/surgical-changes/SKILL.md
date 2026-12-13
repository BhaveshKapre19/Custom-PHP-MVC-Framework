---
name: surgical-changes
description: Make minimal, precise, non-destructive code modifications. Preserve local style, existing comments, and adjacent code. Clean up only your own orphans. Use when editing existing code or fixing bugs.
---

# Surgical Changes (Zero-Collateral Modification Protocol)

The **Surgical Changes** skill ensures that modifications to an existing codebase are laser-focused, minimally invasive, and preserve the integrity and git history of surrounding code.

---

## When to Activate This Skill

- When editing any existing file in the project.
- When fixing bugs or applying hotfixes.
- When modifying function signatures, interfaces, or class methods.
- When replacing deprecated libraries or patterns.

---

## The Four Surgical Directives

### 1. Zero Collateral Edits
- Edit **only** the lines strictly required to satisfy the user prompt.
- **Do not** touch unrelated functions or variables in the same file.
- **Do not** reformat adjacent lines, change quote styles (`"` to `'`), or fix unrelated lint warnings.
- **Do not** reorder imports or reorganize file sections unless specifically instructed.

### 2. Comment & Documentation Inviolability
- Existing comments and docstrings are institutional knowledge.
- **Never** remove, truncate, or summarize comments in surrounding code.
- If your change directly invalidates a specific comment, update that specific comment with equal precision.

### 3. Local Style Mirroring
- Adopt the exact formatting, spacing, and conventions of the surrounding code:
  - If the file uses 2 spaces, use 2 spaces. If 4 spaces or tabs, use 4 spaces or tabs.
  - If the file omits optional semicolons, omit them.
  - If the file uses `camelCase`, use `camelCase`.
  - If the file uses explicit type annotations, provide them; if it omits them, follow local convention.

### 4. Orphan Cleanup Rule
- **Clean up your own mess:** If your edit makes an import, variable, or helper function unused, delete it.
- **Do not clean up others' mess:** If you notice pre-existing unused variables or dead functions that were already there before you touched the file, leave them untouched. Note them in your summary to the user rather than deleting them in your diff.

---

## Pre-Change Call Graph Inspection

Before changing the signature, return type, or behavior of any public or shared function:

1. **Query MCP Knowledge Graph:**
   ```text
   trace_path(function_name="TargetFunction", direction="inbound")
   ```
2. **Review Call Sites:**
   - How many callers depend on this function?
   - Will changing the argument list or default values break external callers?
3. **Preserve Backward Compatibility:**
   - If callers exist across multiple modules, make arguments optional with defaults or introduce non-breaking overloads.

---

## The Tooling Rule: Prefer Precision Edits

- Use `edit_file` with precise `Target` and `Replacement` strings.
- Only use `write_file` (full overwrite) when creating new files or when a complete rewrite of a dedicated small file was explicitly requested.
- Inspect your final diff: Every changed line must directly trace to the user's prompt.
