# 06 — Real-Time Updates and Notifications

## 1. Goals

The application uses email for durable communication and WebSockets for timely screen updates. WebSocket delivery is a convenience, not the source of truth. MySQL remains authoritative for request and assignment status.

## 2. Proposed stack

- Laravel Notifications/Mail for message content and channel selection.
- Redis-backed Laravel Queues for deferred work.
- Laravel Reverb as the WebSocket server.
- Laravel Echo in the browser to subscribe to authorized channels.
- A transactional outbox table or equivalent reliable event-capture approach for business events that must not be lost between database commit and dispatch.
- Mailpit or an equivalent local mail catcher for development tests.

Confirm package compatibility and deployment instructions for the pinned Laravel version.

## 3. Events to publish

Examples of domain events:

- `RequestSubmitted`
- `PartnerAssigned`
- `AssignmentAccepted`
- `AssignmentDeclined`
- `PickupScheduled`
- `PickupCollected`
- `CustodyTransferred`
- `AssessmentRecorded`
- `OutcomeReviewed`
- `RequestCancelled`
- `PartnerVerificationUpdated`

Each event should have a stable event ID, event type, aggregate/request identifier, occurrence time and a small allow-listed payload. Do not broadcast passwords, access tokens, private documents or exact addresses unnecessarily.

## 4. Reliable event flow

1. Validate and authorize the user action.
2. Start a database transaction.
3. Persist the business change and status-history entry.
4. Insert an outbox event in the same transaction.
5. Commit.
6. A dispatcher finds pending outbox events and queues notification/broadcast jobs.
7. Workers send email and broadcast the permitted update.
8. Record success or failure and retry transient errors with a bounded backoff policy.
9. Alert or expose events that exceed retry limits so they can be inspected.

The transactional outbox prevents a common failure where the database commits but the process crashes before a separate event is dispatched. Consumers must still be idempotent because delivery can repeat.

## 5. Email catalogue

| Trigger | Recipient | Purpose |
|---|---|---|
| Account verification | User | Confirm email address |
| Request submitted | Request owner | Confirm the reference and next steps |
| Partner assigned | Partner; optionally owner with limited detail | Inform of assignment |
| Assignment accepted/declined | Admin and permitted request participants | Coordinate next action |
| Pickup confirmed/rescheduled | Owner and assigned partner | Confirm time/location through protected links or authenticated views |
| Pickup recorded | Owner and permitted administrator | Confirm collection record |
| Evidence required | Responsible partner | Explain what remains missing |
| Processing outcome reviewed | Owner and authorized admin | Report documented result |
| Partner document expiry | Partner/admin | Remind of review/renewal deadline |

Keep emails concise. Avoid including sensitive addresses or private document details in the email body; link to an authenticated page instead.

## 6. WebSocket channel design

Use private/user- or request-scoped channels protected by server-side channel authorization. Verify that the current user is the request owner, assigned partner, or administrator with the required permission. Do not use public channels for customer-specific status details.

Example event payload:

```json
{
  "event_id": "evt_example_id",
  "type": "pickup_scheduled",
  "request_id": "123",
  "status": "scheduled",
  "occurred_at": "2026-01-01T10:00:00Z"
}
```

The example timestamp and identifiers are illustrative. Do not include full address or uploaded evidence URLs unless there is a reviewed requirement and authorization model.

## 7. Reconnection and missed messages

- The browser should reconnect with exponential backoff within reasonable limits.
- On reconnect or tab focus, refetch the current request/dashboard state through the REST endpoint.
- UI updates should be idempotent and keyed by event ID or canonical resource version.
- The server must not assume that every browser received every broadcast.

## 8. Retry and failure policy

- Retry transient provider errors with increasing delay and a bounded attempt count.
- Do not retry permanent validation/configuration errors indefinitely.
- Use idempotency keys or duplicate detection for any event handler that can modify domain state.
- Use a dead-letter/failed-job review path and a documented operator recovery step.
- Monitor queue depth, oldest pending outbox age, failed jobs, email delivery outcomes and Reverb health.
- A mail outage must not undo an already committed user request.

## 9. Testing requirements

Test successful email delivery in a fake/local mail environment; retry after simulated provider errors; duplicate event delivery; private-channel authorization; unauthorized subscription denial; browser reconnection; canonical-state refetch; and worker restart/recovery. Record actual outcomes in test logs rather than claiming exactly-once delivery.
