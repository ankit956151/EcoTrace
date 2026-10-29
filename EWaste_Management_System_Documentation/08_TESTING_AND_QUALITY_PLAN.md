# 08 — Testing and Quality Plan

## 1. Goals

Testing must establish that the system enforces permissions, preserves data integrity under concurrency, sends notifications reliably enough for the stated workflow, and behaves acceptably under a documented workload. Keep raw results and environment details for academic reproducibility.

## 2. Test levels

| Level | What to test | Suggested tooling |
|---|---|---|
| Unit | State transitions, eligibility rules, scoring, validation helpers | PHPUnit or Pest |
| Feature/API | Requests, profiles, partner review, assignment and outcome routes | Laravel HTTP tests |
| Database integration | Transactions, foreign keys, locks, uniqueness and migration behavior | MySQL test database |
| Authorization/security | Cross-user reads, partner scoping, role bypass and file access | Laravel tests plus manual checklist |
| Queue/email | Outbox dispatch, retry, failed-job path and duplicate events | Queue fakes/local queue; Mail fake/Mailpit |
| Real-time | Private channels, event payload and reconnect/refetch behavior | Integration/manual browser tests |
| End-to-end | Full user-to-outcome workflow in the browser | Browser automation if available; documented manual script otherwise |
| Performance | Read load, request creation, assignment races and dashboard queries | k6 or equivalent |
| Recovery | Worker restart, provider failure, backup restore | Staging runbook and scripted checks |

## 3. Core functional scenarios

### Identity and roles

- Valid registration, verification, login, logout and reset.
- Incorrect credentials and verification expiry.
- Disabled user cannot perform protected actions.
- Customer cannot read another organisation's request.
- Collection partner cannot access unassigned private records.
- Recycler cannot record a collection-only action unless specifically permitted.

### Request lifecycle

- Valid request creates request, items, initial history and outbox event.
- Invalid quantities, category or time range are rejected.
- User cannot edit/cancel after a state where edits are forbidden.
- Status change creates one history record and does not silently overwrite history.
- Reference code does not leak private data.

### Partner assignment

- Approved partner meeting the required constraints appears in recommendations.
- Suspended, expired or ineligible partner is excluded.
- Partner capacity changes between recommendation and commit are rechecked.
- Two simultaneous assignment attempts do not create two active primary assignments.
- Decline/cancellation permits a valid reassignment and preserves history.

### Evidence and outcomes

- Private evidence is accessible only to permitted parties.
- Unsupported file type and oversized file are rejected.
- An item cannot move directly to a final processing outcome without required preceding states/evidence.
- A collection event alone does not imply completed recycling.

### Notifications and real time

- Committed business change is preserved if email or Reverb is unavailable.
- Outbox retries after a transient error.
- Duplicate event delivery does not repeat a domain state transition.
- Unauthorized client cannot subscribe to a private channel.
- Reconnected dashboard refetches canonical current state.

## 4. Concurrency and integrity tests

Use realistic parallel requests to test assignment and conflicting state changes. Verify transaction boundaries and database invariants, not only frontend behavior. Keep test data isolated. Record the concurrency level, database version, application commit, run count and observed failures.

Minimum acceptance: no duplicated active primary assignment; invalid transitions rejected; no partial request header/items/history from failed transaction; and retried notifications do not mutate the business record again.

## 5. Performance experiment plan

Define the workload before testing. Example starting profile:

- 50 concurrent virtual users for ordinary request/list/detail actions.
- A separate burst test where several administrators/requests attempt allocations at nearly the same time.
- Seeded datasets of increasing size, such as 1,000, 10,000 and 50,000 request records if the development environment supports them.
- Measure p50/p95 latency, throughput, error rate, query count or slow query samples, queue wait time and assignment-resolution time.

These are proposed experiments, not performance claims. Adjust them to available hardware and report the exact environment so results are interpretable.

## 6. Reliability and recovery tests

- Stop/restart a queue worker while messages are pending.
- Simulate email-provider failure and retry.
- Stop/restart Reverb, then verify UI refetch.
- Simulate duplicate outbox delivery.
- Run migrations against an empty database.
- Restore a database backup and verify key record counts and evidence references.
- Confirm failed jobs and outbox backlog are visible to operators.

## 7. Suggested quality gates

- Critical workflows have automated tests.
- No known critical/high security issues at submission.
- All invalid state transitions are rejected.
- Assignment race tests pass.
- Core forms are usable at mobile and desktop breakpoints.
- Test data contains no production personal information.
- Research charts and conclusions are reproducible from raw outputs.

## 8. Test report template

For each run record: date/time, Git commit, environment and software versions, test scenario, dataset size, load profile, duration, expected result, actual result, error/latency summary, raw-results path and interpretation. Do not report target values as measured results.
