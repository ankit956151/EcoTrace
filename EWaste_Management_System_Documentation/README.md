# E-Waste Management System — Project Documentation

**Academic level:** M.Sc. Information Technology / final-year project  
**Suggested project title:** **E-Waste Management System**  
**Working product name:** EcoTrace  
**Documentation status:** Proposed baseline for implementation; update statuses as code is completed.

## 1. Project summary

The E-Waste Management System is a responsive web application for coordinating electronic-waste pickup requests and recording each step from submission and assignment through collection, handover, assessment, reuse or recycling outcome. It connects individuals and organisations with reviewed collection and processing partners. It keeps a timeline and supporting evidence so users and administrators can see what has been recorded.

The system coordinates real-world activities; it does not itself collect or recycle devices, independently certify a partner, or replace official regulatory reporting systems.

## 2. Core modules (8)

1. **User Authentication and Organisation Management** — registration, email verification, login, password recovery, profiles and roles.
2. **Partner Verification** — partner profiles, document review, capabilities, service areas, capacity and verification expiry.
3. **E-Waste Request Management** — categories, quantities, condition, location, desired pickup slot, request reference and user-facing request history.
4. **Collection Partner Allocation** — eligibility checks, manual assignment and a constraint-aware recommendation strategy.
5. **Collection Tracking and Chain of Custody** — assignment acceptance, scheduling, pickup, handover records, QR/reference lookup and evidence.
6. **Assessment, Reuse and Recycling Outcomes** — assessment, refurbishment/reuse results, recycler receipt and evidence-backed processing outcomes.
7. **Notifications and Real-Time Updates** — queued email/in-app notifications and authorized WebSocket dashboard updates.
8. **Admin Dashboard, Reports and Audit History** — operational KPIs, reports, exceptions, evidence completeness and audit events.

Billing and invoicing are **not part of the initial baseline**. An optional ninth billing module is described in the proposal and can be added only if the project requires paid services.

## 3. Roles

- **Generator / Customer:** submits requests and tracks their own requests.
- **Collection Partner:** accepts assignments and records pickup and handover.
- **Refurbishment Partner:** assesses devices and documents repair or reuse.
- **Recycler Partner:** records receipt and processing evidence for its reviewed scope.
- **Administrator:** verifies partners, manages assignments, resolves exceptions and reviews reports.

Roles must be permission-scoped. A collection partner should not automatically be treated as a refurbisher or recycler.

## 4. Proposed technology stack

| Layer | Technology | Purpose |
|---|---|---|
| Backend | PHP and Laravel | Validation, authentication, domain workflows, permissions and APIs |
| UI | Laravel Blade, HTML, CSS, Bootstrap 5, JavaScript | Responsive browser UI |
| Database | MySQL 8.4 LTS / InnoDB | Durable relational data and transactions |
| Background jobs | Redis and Laravel Queues | Email, reminders and report jobs |
| Real-time | Laravel Reverb and Laravel Echo | Authorized live UI updates over WebSockets |
| Email | Laravel Mail/Notifications with SMTP or provider API | Confirmations and status notifications |
| File evidence | Laravel private storage; private object storage when deployed | Partner documents, photos and handover evidence |
| Tests | PHPUnit or Pest; k6 for load tests | Correctness, security and performance evaluation |
| Deployment | Linux, Nginx, PHP-FPM, HTTPS, supervised workers | Production hosting |
| Version control | Git and GitHub or equivalent | History, collaboration and reproducible changes |

Confirm exact runtime and dependency versions against official release/support information before implementation. Commit `composer.lock` and the front-end lockfile.

## 5. End-to-end workflow

1. A user registers and verifies the account.
2. The user creates a pickup request with device and scheduling details.
3. An administrator reviews the request and selects an eligible partner.
4. The partner accepts or declines and confirms the pickup window.
5. The collector records actual items/quantities and a handover event with evidence.
6. A refurbishment partner or recycler documents the outcome, where applicable.
7. The user sees the timeline, and the admin can inspect reports and missing evidence.

## 6. Documentation index

| File | Contents |
|---|---|
| `01_PROJECT_PROPOSAL.md` | Synopsis, problem, objectives, scope, exclusions and deliverables |
| `02_SOFTWARE_REQUIREMENTS_SPECIFICATION.md` | Functional/non-functional requirements, actors and acceptance criteria |
| `03_SOLUTION_ARCHITECTURE.md` | System boundaries, components, architecture and interactions |
| `04_DATABASE_DESIGN.md` | Logical entities, suggested tables, relationships and integrity rules |
| `05_API_SPECIFICATION.md` | API conventions, endpoint proposal, validation and errors |
| `06_REALTIME_AND_NOTIFICATIONS.md` | Queues, emails, WebSockets, retries and outbox approach |
| `07_SECURITY_PRIVACY_AND_COMPLIANCE.md` | Access controls, files, privacy, audit and responsible claims |
| `08_TESTING_AND_QUALITY_PLAN.md` | Functional, security, concurrency and performance test plan |
| `09_DEPLOYMENT_AND_OPERATIONS.md` | Environments, deployment, backup, monitoring and recovery |
| `10_RESEARCH_METHODOLOGY.md` | Research question, experiment design, metrics and limitations |
| `11_IMPLEMENTATION_ROADMAP.md` | Proposed 12-week build plan and deliverable gates |
| `12_ARCHITECTURE_DECISION_RECORDS.md` | Key design choices and trade-offs |
| `13_TECHNOLOGY_GUIDE_FOR_STUDENT.md` | Plain-English technology explanations |
| `14_USER_WORKFLOWS_AND_STATUS_MODEL.md` | Journeys, request states, transitions and exception paths |
| `15_GLOSSARY_AND_REFERENCES.md` | Definitions and official reference starting points |

## 7. How to use this pack

Read `13_TECHNOLOGY_GUIDE_FOR_STUDENT.md`, `01_PROJECT_PROPOSAL.md`, `02_SOFTWARE_REQUIREMENTS_SPECIFICATION.md` and `14_USER_WORKFLOWS_AND_STATUS_MODEL.md` first. Then follow the architecture, data and API documents before coding. Treat this pack as a design baseline, not evidence that the application already exists or is complete. Confirm final scope, format and research requirements with the project guide.

## 8. Scope note: billing and invoicing

The baseline excludes payment processing, billing and invoicing. If paid collection or processing services are required, add a separately approved module for service charges, invoice generation, applicable tax handling, PDF generation, payment-status tracking and email delivery. Keep it optional so the academic core remains focused on collection coordination and traceability.
