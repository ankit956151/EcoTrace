# 02 — Software Requirements Specification (SRS)

## 1. Purpose

This document defines the proposed functional and quality requirements for the E-Waste Management System. It is a specification baseline and should be updated when the project guide or stakeholder confirms a requirement.

## 2. System boundary

The system provides digital coordination and records. People and partner organisations perform physical collection, assessment, refurbishment and recycling. External email services deliver messages. The application is not a recycling plant, official registration service or independent certifier.

## 3. User roles

| Role | Core permissions |
|---|---|
| Generator / Customer | Manage own profile and organisation membership; create and view own requests; upload permitted request evidence |
| Collection Partner | View assigned requests; accept/decline; manage pickup schedule; record collection and handover |
| Refurbishment Partner | View explicitly assigned eligible batches; record assessment, repair and reuse outcomes |
| Recycler Partner | View explicitly assigned eligible batches; record receipt and evidence-backed processing outcomes |
| Administrator | Review partner applications, manage request assignment and exceptions, view operational reports, inspect audit records and maintain configuration |

Roles must be enforced on the server for every read and write. Hiding a button is not an access-control mechanism.

## 4. Functional requirements

### FR-01 — Identity and access

- Users can register, verify their email, sign in, sign out and request password reset.
- Sessions are protected and invalidated on logout or security-relevant account changes.
- Each protected route checks authentication, resource ownership and permission.
- Organisation data is scoped so one organisation cannot read another organisation's private requests.

### FR-02 — User and organisation profile

- Users can maintain contact and organisation details required for coordination.
- Optional fields are validated and sensitive details are not exposed in public screens.
- Account deactivation and data-retention rules are defined by the administrator.

### FR-03 — Partner profile and verification

- Partners can submit profile data and private supporting documents.
- Administrators can mark records pending, under review, approved, rejected, suspended or expired, with reviewer, date and rationale.
- Approved scope is explicit: collection, refurbishment and recycling capability are distinct.
- Expiry dates and service-area/capacity settings are stored where applicable.
- A submitted document does not automatically establish legal authorization.

### FR-04 — Pickup request management

- A generator can create a request with item category, quantity, condition, location and preferred time window.
- The server validates the request and creates a unique human-readable reference.
- Users can view the current state and allowed history of their own requests.
- Editing, cancellation and rescheduling are limited by state and permissions.
- Request creation and associated item/history/outbox records commit atomically.

### FR-05 — Partner allocation

- Administrators can assign a partner manually or use recommendations.
- Recommendation eligibility checks include reviewed capability, permitted category, service area, availability and capacity.
- The system rechecks critical constraints within a transaction at assignment time.
- Concurrent requests must not create duplicate active primary assignments for the same request.
- A rejected/declined assignment can be reassigned according to documented rules.

### FR-06 — Pickup scheduling and handover

- Assigned partners can accept or decline within configured rules.
- Pickup slots can be confirmed or rescheduled with an audit event.
- The collector records the pickup event, actual quantities where known, timestamp and permitted evidence.
- Handover events identify the sending and receiving party where a downstream transfer occurs.
- QR/reference identifiers resolve only to data the current user is authorized to view.

### FR-07 — Assessment and outcomes

- A permitted processing partner can record assessment and proposed outcome.
- Reuse, repair, recycling, rejected material and unresolved status are distinguishable.
- A final outcome can require evidence and reviewer approval according to policy.
- The application must not label a batch "recycled" merely because it was collected or sent to a recycler.

### FR-08 — Notifications and real time

- Important events can queue email and in-app notifications.
- Authorized connected dashboards can receive minimal live status events.
- Email or WebSocket failure must not roll back an already committed request.
- Failed deliveries are retried or exposed to monitoring; duplicates are handled safely.
- After reconnect, the client fetches canonical state from the API.

### FR-09 — Admin dashboard and reports

- Administrators can filter requests by status, date, location and partner where permitted.
- Dashboard metrics distinguish totals, in-progress work, completed records and unresolved records.
- Reports include request volume, assignment delay, pickup turnaround and evidence completeness.
- Export functions apply the same authorization and privacy rules as the dashboard.

### FR-10 — Audit history

- Important changes record actor, timestamp, action, target and relevant non-sensitive metadata.
- Audit history is not editable through ordinary application forms.
- Sensitive tokens, passwords, full private documents and unnecessary personal data are not written to logs.

### FR-11 — Optional billing (not baseline)

Billing and invoicing are excluded from the first-release requirement set. If separately approved, define tax, invoice numbering, refunds/credit notes, payment evidence and financial reconciliation as a new versioned requirement before development.

## 5. Non-functional requirements

These are suggested targets for an academic prototype and must be validated in the measured environment.

| Attribute | Target / rule |
|---|---|
| Security | Enforce server-side authorization and safe validation for all protected actions; no known critical/high security defect at submission |
| Performance | Aim for p95 under 500 ms for common read endpoints at the agreed test load, excluding external services; record actual results |
| Reliability | A committed request remains saved when email or WebSocket delivery fails |
| Consistency | Assignment and state transitions use database transactions and integrity constraints |
| Usability | Main workflows operate on mobile and desktop; forms show clear validation messages |
| Accessibility | Semantic labels, keyboard use, visible focus and sufficient contrast for core forms |
| Maintainability | Modular Laravel services, migrations, automated tests and documented setup |
| Privacy | Exact addresses and private evidence are visible only to authorized users |
| Observability | Log errors and job outcomes with request/event identifiers; never log credentials |
| Portability | A clean environment can be provisioned from documented dependencies and migrations |

## 6. Business rules

1. Every request has one authoritative current state and append-only state history.
2. A partner may only receive assignments within its approved capability and service scope.
3. Assignment eligibility is checked on the server at commit time.
4. A request cannot have two active primary assignments at once unless a future explicit multi-partner workflow is approved.
5. State transitions must follow the allowed transition map.
6. Processing evidence and the person recording it must be stored with the outcome record.
7. Notifications are side effects; MySQL remains the source of truth.
8. The application records assertions and evidence; it does not automatically certify physical activity.

## 7. Acceptance criteria

- A user can register, verify email, sign in and submit a valid request.
- Invalid request data is rejected with actionable validation messages.
- Users cannot access another user's private request by changing an ID or reference.
- A partner without reviewed eligibility cannot be assigned outside its permitted scope.
- Parallel assignment attempts cannot result in duplicate active primary assignments.
- A failed email service does not remove a saved request; the job can be retried.
- A status update appears in authorized active dashboards, and missed updates can be recovered by a refetch.
- Evidence is private by default and delivered only after authorization.
- The test and research results are reproducible from documented inputs and commands.
