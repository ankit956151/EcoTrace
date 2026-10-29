# 14 — User Workflows and Status Model

## 1. Main user journey

```mermaid
flowchart TD
    A[Register and verify account] --> B[Create pickup request]
    B --> C[Validate request and store reference]
    C --> D[Admin triage]
    D --> E{Eligible partner available?}
    E -- No --> F[Keep pending / request information / escalate]
    F --> D
    E -- Yes --> G[Assign partner]
    G --> H{Partner response}
    H -- Declines --> I[Record decline and reassign]
    I --> D
    H -- Accepts --> J[Confirm pickup window]
    J --> K[Collect items and record evidence]
    K --> L[Assessment / handover / downstream partner]
    L --> M{Outcome adequately documented?}
    M -- No --> N[Request missing evidence / mark unresolved]
    N --> L
    M -- Yes --> O[Reviewed outcome and close workflow]
```

## 2. Customer workflow

1. Register and verify the email address.
2. Add required contact/organisation details.
3. Select device categories and provide quantities/condition.
4. Provide collection location and preferred time window.
5. Review and submit; receive a reference number.
6. Open the request timeline and follow status updates.
7. Respond to information requests or permitted rescheduling/cancellation rules.
8. View permitted collection and final-outcome records.

## 3. Partner workflow

1. Submit partner profile and required documents.
2. Wait for an administrator's review decision; self-submission does not equal approval.
3. Maintain approved service scope, availability and capacity information.
4. View assignments within the partner's permitted scope.
5. Accept or decline with a reason.
6. Confirm the pickup appointment and record collection details.
7. Upload evidence and complete a transfer/handover record where relevant.
8. For refurbishment/recycling partners, record only the outcome they are permitted to report.

## 4. Administrator workflow

1. Review incoming requests for completeness and suitability.
2. Review partner verification and approved capabilities.
3. Identify eligible partners using hard constraints.
4. Assign manually or use the recommendation list; record the decision.
5. Monitor accept/decline, delay and reassignment events.
6. Resolve cancellations, missing information and exceptions.
7. Review evidence and downstream outcome records where required.
8. Use reports to inspect turnaround, unresolved records and completeness.

## 5. Suggested request states

The exact state list should be simplified or adjusted to the final workflow. Do not implement every state below unless the user journey requires it.

| State | Meaning | Example allowed next states |
|---|---|---|
| `draft` | Request is not submitted | `submitted`, `cancelled` |
| `submitted` | User has submitted the request | `under_review`, `cancelled` |
| `under_review` | Admin is checking completeness/eligibility | `awaiting_information`, `ready_for_assignment`, `rejected`, `cancelled` |
| `awaiting_information` | Required information is missing | `under_review`, `cancelled` |
| `ready_for_assignment` | Request can be assigned | `assigned`, `cancelled` |
| `assigned` | Partner has been assigned; acceptance pending | `accepted`, `reassignment_required`, `cancelled` |
| `accepted` | Partner accepted the assignment | `scheduled`, `reassignment_required`, `cancelled` |
| `scheduled` | Pickup window is confirmed | `collected`, `reassignment_required`, `cancelled` |
| `collected` | Collection was recorded | `in_handover`, `under_assessment`, `outcome_pending` |
| `in_handover` | One or more documented custody transfers are underway | `under_assessment`, `outcome_pending` |
| `under_assessment` | Items are being assessed | `reuse_recorded`, `recycling_recorded`, `outcome_pending` |
| `outcome_pending` | Outcome or required evidence is incomplete | `under_assessment`, `reuse_recorded`, `recycling_recorded`, `exception` |
| `reuse_recorded` | Reuse/refurbishment outcome has been recorded | `closed` after required review |
| `recycling_recorded` | Recycling outcome has been recorded with supporting details | `closed` after required review |
| `exception` | Manual resolution is required | Valid prior workflow state or `closed` after resolution |
| `closed` | Required workflow and evidence checks are complete | No ordinary transition |
| `rejected` | Request was rejected with reason | Terminal unless an explicit resubmission process exists |
| `cancelled` | Request was cancelled under policy | Terminal unless an explicit reopen process exists |

A recorded collection must not automatically imply `recycling_recorded`. For a mixed batch, consider item/batch-level outcomes rather than treating all items as identical.

## 6. Assignment state

Assignment state and request state should be separate because a request can have multiple historical assignment attempts.

| Assignment state | Meaning |
|---|---|
| `offered` | Partner has been notified and response is pending |
| `accepted` | Partner accepts the assignment |
| `declined` | Partner declined with a reason |
| `withdrawn` | Admin replaced or withdrew the offer |
| `completed` | Partner has completed the assigned collection responsibility |

Only one active primary assignment should exist at a time unless an explicitly approved multi-partner design exists. Old assignments remain in history.

## 7. Rules for state transitions

- Validate transition from the current database state, not merely the state sent by the client.
- Check permission for the actor, source state and requested target state.
- Write current state and history in a single transaction.
- Include a reason for rejection, cancellation, decline or exception where applicable.
- Use optimistic locking or transaction locking to prevent lost updates.
- Publish notifications only after commit, using a durable event/outbox strategy where needed.
- Never allow a public reference/QR scan alone to grant private access.

## 8. Exception paths

- **No eligible partner:** leave request pending, request more information or escalate; do not bypass hard eligibility constraints.
- **Partner declines:** record reason and preserve the old assignment before reassigning.
- **Pickup rescheduled:** preserve old and new windows and record who changed them.
- **Quantity differs at pickup:** store requested and actual quantity separately with a reason.
- **Missing evidence:** keep the outcome pending or require review; do not silently mark complete.
- **Email fails:** keep business record, retry notification and surface persistent failure.
- **WebSocket disconnects:** reconnect and refetch the canonical state.
- **Duplicate submission:** use a confirmation/idempotency mechanism where retries could create duplicate requests.
