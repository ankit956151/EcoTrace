# 11 — Implementation Roadmap

**Planning assumption:** approximately 12 weeks for a solo developer. Adjust to project deadlines, skill level, available test users and university requirements. Every phase should finish with a demonstrable and testable result.

## Week 1 — Confirm scope and set up

- Confirm title, aims, core roles, scope and submission requirements with the project guide.
- Review relevant literature and official e-waste sources.
- Create Git repository, issue board and code conventions.
- Install a compatible Laravel/PHP baseline and commit lockfiles.
- Configure CI/test execution and ignore secrets.

**Exit criteria:** app runs locally; initial synopsis and scope are reviewed; clean setup instructions exist.

## Week 2 — Database and identity

- Create migrations for users, organisations/memberships and roles.
- Implement login, email verification, password recovery and profile screens.
- Define request states and transition rules.
- Add authorization policies and synthetic factories.

**Exit criteria:** basic authentication and cross-organisation access tests pass.

## Weeks 3–4 — Request workflow

- Implement pickup-request create/list/detail/edit/cancel rules.
- Add item categories, quantities, condition, address and preferred window.
- Generate unique reference numbers.
- Persist request, items, status history and outbox event transactionally.
- Build mobile-friendly customer screens.

**Exit criteria:** a generator can create and track a request; invalid data and unauthorised reads are rejected.

## Weeks 5–6 — Partner verification and allocation

- Build partner profile and private document submission.
- Add admin review state, validity dates, capabilities, service area and capacity.
- Implement manual assignment first.
- Implement baseline and constraint-aware partner recommendation.
- Protect assignment creation with transactions/locks and integrity tests.

**Exit criteria:** only eligible partners can be assigned; concurrent attempts cannot create duplicate active primary assignments.

## Week 7 — Collection and lifecycle evidence

- Add partner acceptance/decline and schedule/reschedule actions.
- Record collection events, actual quantities and evidence.
- Build timeline and handover/custody records.
- Add assessment, reuse/refurbishment and recycler outcome paths.

**Exit criteria:** a full synthetic request workflow can be demonstrated from submission to documented outcome.

## Week 8 — Email, queues and WebSockets

- Add outbox dispatch and queue workers.
- Implement email templates and test through Mailpit or equivalent.
- Configure Reverb/Echo and private-channel authorization.
- Add retries, failed-job visibility and reconnect/refetch behavior.

**Exit criteria:** provider failure does not lose business state; duplicate events do not duplicate domain transitions; private channels enforce permissions.

## Week 9 — Reports, security and UI quality

- Add admin dashboard, request filters and operational reports.
- Implement evidence-completeness and unresolved-outcome views.
- Review accessibility and responsive layouts.
- Review file permissions, rate limits, audit events and role checks.

**Exit criteria:** core flows work on mobile/desktop and security checks are recorded.

## Week 10 — Reliability and research experiments

- Generate synthetic datasets.
- Freeze and document allocation strategies.
- Add k6 scripts for normal workload and assignment races.
- Test provider outage, worker restart, duplicate delivery, WebSocket disconnect and outbox recovery.

**Exit criteria:** repeatable test scripts, datasets and environment documentation exist.

## Week 11 — Analysis and report

- Run controlled experiments and retain raw outputs.
- Produce tables/charts from actual measurements.
- Write results, discussion, limitations and threats to validity.
- Compare results with each hypothesis without forcing positive conclusions.

**Exit criteria:** all reported numbers can be traced to a dataset, scenario and code version.

## Week 12 — Submission and viva

- Prepare final report, source code, install guide, schema/API docs and screenshots.
- Run a clean installation and backup-restoration rehearsal.
- Prepare a demonstration using synthetic data and a short viva explanation.
- Fix critical defects and list known limitations/future work.

**Exit criteria:** reviewer can follow the documentation and reproduce the core workflow.

## Priority guidance

Build in this order: identity and permissions → request records → partner review → assignment correctness → pickup/handover → outcome evidence → notifications → reports → research testing. Do not start optional billing, AI, blockchain or microservices until the baseline works and the project guide approves the extra scope.
