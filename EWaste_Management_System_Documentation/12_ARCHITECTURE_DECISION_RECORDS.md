# 12 — Architecture Decision Records (ADRs)

These decisions define a practical baseline. Revisit them when evidence or approved requirements change.

## ADR-001 — Use a modular monolith

**Status:** Proposed / accepted baseline  
**Context:** The project needs several related workflows and is expected to be built by a student/small team.  
**Decision:** Use one Laravel application with internal modules/services and a shared relational database.  
**Reasons:** Easier local development, deployment, transactions, testing and viva explanation.  
**Trade-offs:** Module boundaries require discipline; one deployment scales as a unit.  
**Revisit when:** measured traffic or independent deployment needs justify a split.

## ADR-002 — Use MySQL as the system of record

**Status:** Proposed / accepted baseline  
**Context:** Requests, assignments, histories and evidence metadata are relational and require transactions.  
**Decision:** Use MySQL/InnoDB as canonical business storage.  
**Reasons:** Foreign keys, constraints, transactions, locking and familiar Laravel integration.  
**Trade-offs:** Concurrency rules need deliberate schema and transaction design.  
**Revisit when:** workload or analytics needs demonstrate a concrete limitation.

## ADR-003 — Keep the UI in Laravel Blade for the first version

**Status:** Proposed / accepted baseline  
**Context:** A fully separate frontend adds another build/deployment boundary.  
**Decision:** Use Blade, HTML, CSS, Bootstrap 5 and JavaScript for a responsive browser UI.  
**Reasons:** Simple delivery and direct access to Laravel session/auth protections.  
**Trade-offs:** Rich client experiences need careful progressive enhancement.  
**Revisit when:** a separate mobile or frontend client becomes a confirmed requirement.

## ADR-004 — Use queues for external side effects

**Status:** Proposed / accepted baseline  
**Context:** Email and report tasks can fail or take longer than a normal HTTP request.  
**Decision:** Use Laravel Queues with Redis for suitable background work.  
**Reasons:** Keeps core requests responsive and enables retries.  
**Trade-offs:** Requires worker supervision, idempotency and failure monitoring.  
**Revisit when:** measured throughput warrants another queue backend.

## ADR-005 — Use Reverb/Echo for live dashboards

**Status:** Proposed / accepted baseline  
**Context:** Users need timely status updates without constant page refresh.  
**Decision:** Use Laravel Reverb and Echo with private channel authorization.  
**Reasons:** Fits the Laravel stack and keeps implementation coherent.  
**Trade-offs:** WebSocket infrastructure and reconnect behavior must be operated correctly.  
**Revisit when:** external integration or deployment needs require a different managed service.

## ADR-006 — Keep email and broadcasts outside the core transaction

**Status:** Proposed / accepted baseline  
**Context:** Email providers and WebSocket servers are external and can be unavailable.  
**Decision:** Persist business state and an outbox event transactionally, then dispatch asynchronously.  
**Reasons:** Avoids rolling back an otherwise valid request when a provider is offline.  
**Trade-offs:** Requires an outbox dispatcher, retries, idempotency and monitoring.  
**Revisit when:** a simpler alternative is proven reliable enough for the actual deployment.

## ADR-007 — Use evidence-backed lifecycle records

**Status:** Proposed / accepted baseline  
**Context:** A simple "completed" status may incorrectly imply a verified physical outcome.  
**Decision:** Separate request, collection, handover, assessment and processing evidence/events.  
**Reasons:** Better auditability and more accurate outcome claims.  
**Trade-offs:** More forms, review decisions and data-model complexity.  
**Revisit when:** the project's physical workflow and evidence requirements are confirmed.

## ADR-008 — Exclude billing from the initial scope

**Status:** Proposed / accepted baseline  
**Context:** The academic core is collection coordination and traceability; payments introduce accounting/tax rules and new edge cases.  
**Decision:** Do not include billing/invoicing in the first baseline.  
**Reasons:** Keeps scope manageable and lets research focus on allocation and traceability.  
**Trade-offs:** No service invoices or payment records in the initial release.  
**Revisit when:** a documented use case and project-guide approval justify a separate billing module.

## ADR-009 — Use controlled experiments for the research component

**Status:** Proposed / accepted baseline  
**Context:** Architectural or algorithmic benefits should be evidenced.  
**Decision:** Compare allocation approaches on identical datasets, constraints and recorded environments.  
**Reasons:** Makes conclusions repeatable and limits confirmation bias.  
**Trade-offs:** Requires experiment scripts, raw data and careful analysis.  
**Revisit when:** a real partner pilot or improved research design becomes feasible.
