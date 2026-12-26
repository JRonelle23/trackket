---
name: session-logger
description: >-
  Use this skill when the user asks to log a response, record an architectural
  decision, or save a session summary into the Trackket repository.
---

# Session & Decision Logger

Maintain a clean, chronological log of major implementation steps and architectural decisions in `docs/logs/`.

## Steps

1. **File Naming:** Create `docs/logs/YYYY-MM-DD-<short-kebab-topic>.md` using the current date.
2. **Frontmatter:** Include YAML frontmatter with `date`, `topic`, and `status` (`completed` or `in-progress`).
3. **Sections:** Structure the log concisely with:
   - `## Summary` — What was built or decided.
   - `## Artifacts Created` / `## Changes` — Key files and modules touched.
   - `## Verification Results` — Commands run, test counts, and any deferred checks.
4. **Keep Secrets Out:** Never log `.env` secrets, API keys, or credentials.
