# 03 — Solution Architecture

## 1. Recommendation

Build the first release as a **modular monolith**: one Laravel application with clearly defined module boundaries, one MySQL database, queue workers for asynchronous work and Reverb for authorized WebSocket updates. This is simpler to implement, test and deploy than microservices, while preserving the option to split components later if measured needs justify it.

## 2. Architecture diagram

```mermaid
flowchart TB
    G[Generator / Customer]
    C[Collection Partner]
    R[Refurbisher / Recycler]
    A[Administrator]
    UI[Responsive UI: Blade + Bootstrap + JavaScript]
    APP[Laravel application and REST API]
    AUTH[Authentication + policies]
    MOD[Modules: Requests, Partners, Allocation, Custody, Outcomes, Reports]
    DB[(MySQL / InnoDB)]
    OUTBOX[(Transactional outbox)]
    REDIS[(Redis queues)]
    WORKER[Queue workers / scheduler]
    MAIL[SMTP or email API]
    WS[Laravel Reverb]
    ECHO[Laravel Echo in browser]
    FILES[Private evidence storage]

    G --> UI
    C --> UI
    R --> UI
    A --> UI
    UI -->|HTTPS| APP
    APP --> AUTH --> MOD
    MOD <--> DB
    MOD -->|same transaction| OUTBOX
    OUTBOX --> WORKER
    WORKER <--> REDIS
    WORKER --> MAIL
    WORKER --> WS
    UI <--> ECHO
    ECHO <--> |Authorized WSS channels| WS
    MOD --> FILES
```

## 3. Module boundaries

1. **Identity and Organisations:** users, organisations, memberships, roles and profiles.
2. **Partner Verification:** application, documents, reviewer decisions, expiry and approved scope.
3. **Request Management:** request/item records, addresses, preferred slots, edit/cancel rules and lifecycle history.
4. **Allocation:** eligibility filters, recommendations, manual assignment, capacity checks and race prevention.
5. **Collection and Chain of Custody:** assignment response, schedule, pickup, handover, reference/QR identifiers and evidence.
6. **Processing Outcomes:** assessment, refurbish/reuse, recycler receipt and outcome evidence.
7. **Notifications and Outbox:** reliable event capture, email jobs, in-app notifications, WebSocket broadcasts and delivery retries.
8. **Reports and Audit:** aggregate views, export, operational exceptions and controlled audit history.

Billing and invoicing are not part of these eight core modules in the first release.

## 4. Component responsibilities

| Component | Proposed technology | Responsibility |
|---|---|---|
| Browser UI | Blade, Bootstrap 5, HTML/CSS/JS | Forms, dashboards, timeline, evidence screens |
| Application layer | PHP + Laravel | Validation, business rules, authorization and API/controllers |
| Identity | Laravel session auth; Sanctum only if token clients are needed | Identity, session lifecycle and permission enforcement |
| Persistence | MySQL/InnoDB | Canonical data and transactional state changes |
| Background processing | Redis + Laravel Queues | Email, reminders, exports and other long-running work |
| Real-time delivery | Laravel Reverb + Echo | Authorized dashboard events |
| Email | Laravel Mail/Notifications + SMTP/provider | Confirmations and status communication |
| Evidence files | Private Laravel storage; private object storage if needed | Documents, pickup photos and handover evidence |
| Scheduler | Laravel Scheduler | Reminders, expiry checks and outbox dispatch |
| Testing | PHPUnit/Pest + k6 | Functional, integration, concurrency and load testing |

## 5. Request-creation sequence

```mermaid
sequenceDiagram
    actor User
    participant Browser
    participant App as Laravel
    participant DB as MySQL
    participant Worker as Queue worker
    participant Email as Email provider
    participant WS as Reverb
    participant Admin as Admin dashboard

    User->>Browser: Submit pickup form
    Browser->>App: POST /api/v1/requests
    App->>App: Authenticate, validate, authorize
    App->>DB: BEGIN: request + items + history + outbox
    App->>DB: COMMIT
    App-->>Browser: 201 Created + reference code
    Worker->>DB: Claim pending outbox event
    Worker->>Email: Send confirmation email
    Worker->>WS: Broadcast minimal status event
    WS-->>Admin: Update authorized dashboard
```

The business transaction commits before external side effects are sent. If email is unavailable, the request remains saved and the notification can be retried.

## 6. Data ownership and consistency

- MySQL is authoritative for request state, assignment, lifecycle history, evidence metadata and partner decisions.
- Redis is used for background work and optional cache; it is not the canonical business store.
- State transitions and assignment creation use database transactions.
- Recheck eligibility/capacity while committing an assignment; frontend validation alone is insufficient.
- Add a database invariant or transactional locking strategy to prevent duplicate active assignments.
- Use stable event IDs and idempotent handlers because queue delivery may occur more than once.
- WebSocket payloads contain minimal metadata; clients refetch canonical records after reconnect.

## 7. Deployment shape

For a small academic deployment, run the web application behind Nginx/PHP-FPM, MySQL, Redis, a supervised queue worker, Laravel scheduler and Reverb. Keep the database and Redis private. Use HTTPS/WSS, secrets from environment configuration, private file storage and automated backups. Avoid deploying microservices, Kafka or Kubernetes unless measured requirements justify them.

## 8. Key risks

| Risk | Mitigation |
|---|---|
| Duplicate assignment under concurrency | Transactional locks/invariants and race-condition tests |
| Missing real-time event after disconnect | Persist canonical state; refetch on reconnect |
| Email provider outage | Queue, retry, failed-job visibility and alerting |
| Sensitive documents exposed | Private storage, authorization before download, short-lived links if applicable |
| False recycling claim | Separate collection from final outcome; require evidence/review |
| Scope creep | Keep billing, marketplace, mobile app and AI outside baseline unless approved |
