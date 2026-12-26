# Trackket Agent & Skills Repository

This directory contains project-specific customizations for Antigravity and compatible AI coding agents working on **Trackket**.

## Structure

```text
.agents/
├── README.md                          # This guide
├── rules/                             # Domain-specific agent guidelines
│   ├── backend-laravel.md             # Laravel API, Sanctum, and testing rules
│   └── frontend-vue.md                # Vue 3, Pinia, and Tailwind CSS rules
└── skills/                            # On-demand procedural runbooks (SKILL.md)
    ├── docker-apache-stack/SKILL.md   # Docker Compose & Apache reverse-proxy runbook
    ├── laravel-api-feature/SKILL.md   # Adding Laravel migrations, models, endpoints & tests
    ├── session-logger/SKILL.md        # Logging session summaries to docs/logs/
    └── vue-kanban-component/SKILL.md  # Building Vue 3 Kanban UI components & Pinia actions
```

## Adding a New Skill

1. Create a folder under `.agents/skills/<skill-name>/`.
2. Add a `SKILL.md` file with YAML frontmatter containing lowercase hyphenated `name` and a clear third-person `description` stating **what** the skill does and **when** to use it.
3. Keep `SKILL.md` concise; place bulky reference docs in a `references/` subfolder and helper scripts in `scripts/`.
