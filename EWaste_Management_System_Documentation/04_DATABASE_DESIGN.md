# 04 — Database Design

## 1. Design principles

Use MySQL with InnoDB for relational integrity, transactions and locking. The following is a **logical proposal**, not a claim that these tables already exist in code. Confirm final names, types and indexes during migration design.

- Store canonical request state in one place and preserve state history separately.
- Use foreign keys for core relationships and indexes for frequent filters.
- Use UTC timestamps in storage and display local time in the interface.
- Store evidence files privately; keep file metadata and controlled access in the database.
- Avoid deleting completed records that are needed for traceability or audit.

## 2. Proposed entities

| Table | Purpose | Important fields / notes |
|---|---|---|
| `users` | Login identity | id, name, email, password_hash, email_verified_at, status, timestamps |
| `organisations` | Household/business/partner organisation profile | id, name, type, contact fields, status |
| `organisation_members` | User-to-organisation membership | user_id, organisation_id, role, membership_status; unique pair |
| `roles` / `permissions` | Role-based access controls if using a permission package | role and permission keys; assignment tables as required |
| `partner_profiles` | Partner business and capabilities | organisation_id, partner_type, service area, active status |
| `partner_documents` | Private verification files and metadata | partner_id, file_key, document_type, submitted_at, expiry_date, review_status |
| `partner_reviews` | Decision record | partner_id, reviewer_id, decision, reason, reviewed_at |
| `partner_capabilities` | Approved category/service scope | partner_id, capability_type, category_id, status, approved_by |
| `ewaste_categories` | Configurable device categories | name, active flag, description |
| `pickup_requests` | Request header | reference, creator_id, organisation_id, address, preferred window, current status |
| `pickup_request_items` | Requested devices | request_id, category_id, quantity, condition, description |
| `assignments` | Request-to-partner assignment attempts | request_id, partner_id, state, assigned_by, accepted_at, declined_at |
| `pickup_events` | Scheduling and collection events | request_id, assignment_id, event_type, event_at, actor_id, notes |
| `custody_transfers` | Handover between responsible parties | batch/request reference, from_partner, to_partner, transfer_at, acknowledgement |
| `processing_assessments` | Assessment / reuse / recycling record | request/item/batch reference, outcome, quantity, recorded_by, reviewed_at |
| `evidence_files` | File metadata and relationships | disk/key, owner, related entity, mime type, size, hash if used, visibility |
| `request_status_history` | Append-only business-state changes | request_id, from_status, to_status, actor_id, reason, created_at |
| `notifications` | In-app notifications, if used | user_id, event key, payload summary, read_at |
| `outbox_events` | Durable external event intent | event_id, aggregate_type/id, event_type, payload, status, attempts, next_attempt_at |
| `audit_logs` | Important security/business actions | actor, action, target type/id, time, request/correlation ID, safe metadata |
| `failed_jobs` | Laravel queue failure tracking | Laravel framework-managed structure |

If a full custody model is too large for the first release, retain pickup events and handovers in a clear, normalized structure and make future transfers an explicit extension.

## 3. Relationship overview

```mermaid
erDiagram
    USERS ||--o{ ORGANISATION_MEMBERS : joins
    ORGANISATIONS ||--o{ ORGANISATION_MEMBERS : contains
    ORGANISATIONS ||--o| PARTNER_PROFILES : may_have
    PARTNER_PROFILES ||--o{ PARTNER_DOCUMENTS : submits
    PARTNER_PROFILES ||--o{ PARTNER_REVIEWS : reviewed_by
    USERS ||--o{ PICKUP_REQUESTS : creates
    ORGANISATIONS ||--o{ PICKUP_REQUESTS : owns
    PICKUP_REQUESTS ||--|{ PICKUP_REQUEST_ITEMS : contains
    PICKUP_REQUESTS ||--o{ ASSIGNMENTS : receives
    PARTNER_PROFILES ||--o{ ASSIGNMENTS : assigned_to
    PICKUP_REQUESTS ||--o{ PICKUP_EVENTS : records
    PICKUP_REQUESTS ||--o{ REQUEST_STATUS_HISTORY : tracks
    PICKUP_REQUESTS ||--o{ PROCESSING_ASSESSMENTS : outcome
    PICKUP_REQUESTS ||--o{ EVIDENCE_FILES : supports
    USERS ||--o{ AUDIT_LOGS : performs
```

## 4. Constraints and indexes

Suggested constraints to validate during implementation:

- Unique `users.email` using the application's normalised email policy.
- Unique request `reference`.
- Index `pickup_requests(status, created_at)`, `pickup_requests(organisation_id, created_at)` and `assignments(partner_id, state)` for common queries.
- Foreign keys from request items, assignments, events, evidence and history to their parent entities.
- Use database transactions for create-request and assignment transitions.
- Prevent two active primary assignments for one request using a suitable transactional check and, where feasible, an enforceable schema invariant for the chosen database design.
- Validate quantity as positive and cap uploads by safe size/type limits.
- Add optimistic versioning or compare-and-set state updates where stale edits can cause conflicts.
- Prefer soft deletion only where it is compatible with privacy and retention requirements; preserve required audit records.

## 5. State versus event history

`pickup_requests.current_status` represents the current projection used by screens. `request_status_history` records each valid transition. Update both in one transaction. The history should be append-only through normal application workflows. The current state should not be inferred only from the latest WebSocket message or a notification.

## 6. Evidence-file metadata

The database should store a private storage key rather than a public URL. Every read/download must verify the requesting user's permission for the related request or partner. If integrity checks are needed, persist a hash and file size at upload time. Do not expose storage keys, private addresses or evidence links in public request references.

## 7. Migrations and seeds

- Create Laravel migrations in dependency order.
- Add foreign keys and indexes in migrations.
- Use factories and synthetic seeders for demo/test data.
- Never put production credentials, real customer addresses or private partner documents in seed files.
- Test a fresh database install and migration rollback policy before submission.
