# Trackket Product Roadmap & Milestones

> **Current App Level:** Phase 0 / Foundation MVP (~10–15% of full roadmap)  
> **Status:** Planning & Tracking Document (Milestones 1–7 not yet implemented)  
> **Last Updated:** 2026-12-28  
> **Scope:** Unified Work OS combining Scrum/Kanban boards, customizable workflows, role-based dashboards, team account tiers (disabled by default), analytics/JQL, and public roadmaps.

---

## Milestone Overview & Current Status

| Milestone | Focus Area | Progress | Status | What Exists Now |
| :--- | :--- | :---: | :--- | :--- |
| **Phase 0** | Core Stack & Kanban Vertical Slice | **~90%** | Nearly Complete | Monorepo, Docker/Apache config, Laravel 12 + Sanctum, Vue 3 + Pinia + Tailwind v4, `/api/health`, seeded DB, 6 passing PHPUnit tests (live Docker verification pending Docker host) |
| **Milestone 1** | Users, Authentication, Roles & Access Control (RBAC) | **~15%** | Partial Hook | `users` table, `HasApiTokens`, Sanctum `statefulApi()`, `GET /api/user` guard |
| **Milestone 2** | Account Tiers, Feature Flags & Quota Engine | **0%** | Planned | Not started |
| **Milestone 3** | Role-Based Dashboards (Super Admin vs. User) | **0%** | Planned | Not started (`/` currently routes directly to `BoardView`) |
| **Milestone 4** | Boards & Multi-View Workspace (Scrum, Backlog, Kanban, List, Timeline, Calendar) | **~20%** | Partial (Basic Kanban) | Single Kanban board per project, drag-and-drop card moves (`PATCH /api/tickets/{id}/move`), quick/modal ticket creation |
| **Milestone 5** | Customizable Workflows, Issue Types & Setup Walkthrough | **~10%** | Partial Hook | `board_columns` CRUD API, `issue_type` (`task`/`bug`/`story`), `priority`, JSON `metadata` column on `tickets` |
| **Milestone 6** | Roadmaps, Reports, Analytics & JQL Search | **~5%** | Partial Hook | Basic client-side text search filter in `TopNavbar` |
| **Milestone 7** | Public Roadmap & Milestone Viewer | **0%** | Planned | Not started |

### Recommended Next Implementation Order
1. **Milestone 1 (Auth & RBAC)** + **Milestone 2 (Tiers disabled by default + Super Admin per-user quotas)** first so permissions and project/board limits are enforced cleanly before expanding views.
2. **Milestone 3 (Super Admin & User Dashboards)** to surface quota/tier management and user home views.
3. **Milestone 4 -> 5 -> 6 -> 7** to layer multi-board Scrum/Kanban/List/Timeline/Calendar views, workflows, analytics/JQL, and public roadmaps on top.

---

## Milestone 1 — Users, Authentication, Roles & Access Control (RBAC)

*Establish identity, workspace/project membership, and granular access control.*

- [ ] **1.1 Authentication & User Accounts**
  - Registration, login, logout, password reset, and email verification (Laravel Sanctum SPA cookies + API tokens).
  - User profile management (display name, avatar, timezone, notification preferences).
- [ ] **1.2 Role Hierarchy & Permissions**
  - **System Roles:** `Super Admin`, `Standard User`.
  - **Workspace Roles:** `Workspace Owner`, `Workspace Admin`, `Member`, `Viewer` (read-only).
  - **Project Roles:** `Project Admin`, `Maintainer`, `Contributor`, `Guest`.
- [ ] **1.3 Access Policies & Invitations**
  - Laravel Policies and middleware guarding workspaces, projects, boards, sprints, and tickets.
  - Member invitations (email / invite link), role updates, and member removal.
  - Audit log foundation for security and permission changes.

---

## Milestone 2 — Account Tiers, Feature Flags & Quota Engine

*Prepare team-based tier infrastructure now while keeping tier restrictions **disabled by default** (full access). Super Admin per-user quotas remain available immediately.*

- [ ] **2.1 Global Tier Enforcement Toggle (`TIER_ENFORCEMENT_ENABLED=false`)**
  - **Disabled (default):** Every workspace and user has full access to all features.
  - **Enabled (future activation):** Feature gates and plan limits activate automatically without schema rewrites.
- [ ] **2.2 Team / Workspace Account Tiers**
  - **Free:** Small starter teams (core Kanban/List views, capped projects/boards, basic search).
  - **Standard:** Growing teams (Scrum sprints/backlog, Timeline & Calendar views, custom fields, standard reports).
  - **Premium:** Scaling teams (custom workflow transitions & approvals, JQL search, Velocity/CFD/Capacity reports, public roadmap viewer).
  - **Enterprise:** Organization scale (unlimited quotas, SSO/SAML readiness, audit logs, multi-workspace governance).
  - **Team/Seat Model:** Tiers attach to a Workspace/Team with seat tracking (`seat_limit`, `active_seats`).
- [ ] **2.3 Per-User Quota Overrides (Super Admin Control)**
  - Always-available Super Admin controls to configure per-user creation limits regardless of tier mode:
    - `max_projects` (`null` = unlimited / inherit default).
    - `max_boards_per_project` (`null` = unlimited / inherit default).
  - Quota enforcement service on project creation and board creation with clear UI limit indicators.

---

## Milestone 3 — Role-Based Dashboards (Super Admin vs. User)

*Separate platform administration from day-to-day project execution.*

- [ ] **3.1 Super Admin Dashboard**
  - Platform-wide KPIs: total users, workspaces, projects, boards, tickets, and system/queue health.
  - User Management console: search users, assign system roles, suspend/reactivate accounts, and configure per-user `max_projects` and `max_boards_per_project`.
  - Tier & Feature Flag console: toggle `TIER_ENFORCEMENT_ENABLED`, inspect/edit tier definitions, and preview plan limits.
  - System activity & audit log viewer.
- [ ] **3.2 Standard User / Team Dashboard**
  - **My Work:** Assigned tickets grouped by status, priority, and due date.
  - **Quick Access:** Recent workspaces, pinned projects/boards, and saved filters.
  - **Activity Feed:** Mentions, status updates, and approval requests.

---

## Milestone 4 — Boards & Multi-View Workspace

*Support multiple boards per project and connected Agile/work-management views sharing a single source of truth.*

- [ ] **4.1 Multi-Board Project Architecture**
  - Decouple `Board` from `Project` (`Project -> hasMany Boards -> hasMany Columns / Sprints`), enforcing `max_boards_per_project`.
  - Support board types (`Kanban`, `Scrum`) and unified view tabs: `Backlog` | `Board` | `List` | `Timeline` | `Calendar` | `Roadmap`.
- [ ] **4.2 Kanban Board View**
  - Drag-and-drop cards & columns, WIP limits per column, swimlanes (by assignee, priority, or epic), and quick-edit side drawer.
- [ ] **4.3 Connected Scrum Views: Backlog & Sprints + Active Sprint Board**
  - **Backlog & Sprints View (Planning):**
    - Stacked list with collapsible **Active & Planned Sprint** containers on top and the prioritized **Product Backlog** below.
    - Drag tickets between Backlog and Sprints, rank backlog priority, estimate story points, and manage sprint lifecycle (create, set goal/dates, start, complete).
  - **Scrum Board View (Execution):**
    - Workflow columns (`To Do`, `In Progress`, `Review`, `Done`) scoped to the Active Sprint (with sprint switcher).
    - Real-time sync with Backlog & Sprints: moving a ticket on the Board updates Sprint progress in Backlog, and adding a ticket to the Active Sprint in Backlog displays it immediately on the Board.
  - **Advanced Sprint/Ticket Actions:**
    - **Convert Ticket/Epic to Sprint:** Promote a large ticket or epic into a new Sprint (`origin_ticket_id`), seeding the sprint name/goal and moving child subtasks into the sprint.
    - **Carry Over / Split to Next Sprint:** Move unfinished tickets on sprint completion or split a ticket into a linked follow-up ticket in the next sprint.
- [ ] **4.4 List View**
  - Spreadsheet-style table with inline editing, grouping, multi-column sorting, and bulk actions.
- [ ] **4.5 Timeline (Gantt) View**
  - Start/due date schedule bars, milestones, parent/epic rollups, drag-to-resize dates, and ticket dependencies (`blocks` / `blocked by`).
- [ ] **4.6 Calendar View**
  - Month/week calendar plotting tickets, sprint boundaries, and milestones by due date with drag-to-reschedule.

---

## Milestone 5 — Customizable Workflows, Issue Types & Setup Walkthrough

*Allow teams to tailor issue schemas, status transitions, and approval gates.*

- [ ] **5.1 Issue Types & Templates**
  - Built-in and custom issue types (`Bug`, `Task`, `Story`, `Epic`, `Subtask`) with custom icons and colors.
  - Reusable ticket templates (pre-filled descriptions, checklists, default fields) and project starter templates (Scrum Software, Kanban Ops, Bug Triage).
- [ ] **5.2 Custom Fields Engine**
  - Configurable custom fields per project or issue type (`text`, `number`, `select`, `multi_select`, `date`, `user`, `checkbox`) stored in validated JSON `metadata`.
- [ ] **5.3 Workflow Builder (Statuses, Transitions & Approvals)**
  - Custom workflow statuses mapped to core categories (`To Do`, `In Progress`, `Done`).
  - Transition rules defining allowed source -> target moves, required fields, and role restrictions.
  - Approval gates requiring sign-off from designated approvers/roles before transitioning into gated statuses.
- [ ] **5.4 Interactive Setup Walkthrough**
  - Guided project/board setup wizard: choose methodology (Scrum vs. Kanban), customize statuses/columns, configure issue types & fields, and preview the workflow before creation.

---

## Milestone 6 — Roadmaps, Reports, Analytics & JQL Search

*Provide delivery visibility, forecasting, and power-user querying across projects.*

- [ ] **6.1 Internal Roadmaps & Goal Alignment**
  - Quarterly/monthly Epic & Milestone roadmap view.
  - Team capacity planning (story points/hours per sprint vs. member availability) and OKR/Goal alignment.
- [ ] **6.2 Agile & Flow Reports**
  - **Burndown Chart:** Ideal vs. actual remaining work across a sprint.
  - **Velocity Chart:** Committed vs. completed story points across sprints.
  - **Cumulative Flow Diagram (CFD):** Status distribution and bottleneck tracking over time.
  - **Cycle Time & Lead Time:** Delivery throughput metrics.
- [ ] **6.3 JQL-Style Search & Saved Filters**
  - Structured query syntax with autocomplete (e.g., `project = TRK AND type = bug AND priority in (high, urgent) ORDER BY updated DESC`).
  - Visual filter builder synced with the JQL input.
  - Personal and team-shared saved filters usable in dashboards and views.

---

## Milestone 7 — Public Roadmap & Milestone Viewer

*Share product roadmaps and milestone progress externally without exposing private workspace data.*

- [ ] **7.1 Public Sharing & Visibility Controls**
  - Per-project toggle to publish a read-only roadmap at `/public/roadmap/:slug`.
  - Granular item-level visibility (`Public` flag on milestones, epics, or tickets) — internal comments, assignees, and private fields remain hidden.
  - Optional passcode protection and embeddable (`<iframe>`) mode.
- [ ] **7.2 Public Viewer UI**
  - Unauthenticated, responsive milestone & roadmap view (`Now / Next / Later` or quarter-based) with progress bars and status badges.
  - Recently shipped milestones / public changelog tab (with future hooks for stakeholder feedback/upvotes).
