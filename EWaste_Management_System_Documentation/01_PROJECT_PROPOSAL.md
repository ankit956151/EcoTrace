# 01 — Project Proposal and Synopsis

## Project title

**E-Waste Management System**

Working product name: **EcoTrace — E-Waste Collection, Reuse and Recycling Coordination Platform**.

## Abstract

Electronic equipment is frequently discarded without a clear, convenient way for individuals or organisations to arrange collection and know what happens after handover. Collection operators may manage requests using phone calls, messages, spreadsheets and paper records. This can create missed appointments, fragmented communication and incomplete records of item transfers or final outcomes.

The proposed E-Waste Management System is a responsive web application that coordinates e-waste pickup requests, partner eligibility review, assignment, pickup scheduling, chain-of-custody events and evidence-backed reuse or recycling outcomes. Users can follow the status timeline. Administrators can review partner information, allocate requests, manage exceptions and view operational reports. Email notifications and WebSocket-based updates keep users informed.

The proposed stack is PHP, Laravel, MySQL, Redis-backed Laravel queues, Laravel Reverb/Echo and Laravel Mail/Notifications. The research component will compare a first-come-first-served allocation baseline with a constraint-aware recommendation strategy using repeatable synthetic workloads and, if permission is granted, a small pilot. Results will be measured and reported rather than assumed.

## 1. Background

Computers, laptops, printers, monitors, phones and related electronics eventually reach the end of their useful lives. People may not know how to request collection or how to verify what was done with equipment after it left their possession. Collection organisations also need reliable scheduling, partner coordination and records of transfer.

A digital coordination platform can standardise requests, track operational states, and record evidence. It cannot guarantee that a physical collection or recycling event occurred merely because a user selected a status; supporting evidence and partner review remain necessary.

## 2. Problem statement

The proposed problem is the lack of a single, traceable workflow for scheduling e-waste pickup, assigning eligible partners, recording custody transfers and documenting reuse or recycling outcomes. Fragmented records make it difficult to track requests, identify delays and measure whether evidence is complete.

## 3. Aim

To design, implement and empirically evaluate a secure, traceable web platform for coordinating e-waste collection and documenting subsequent handling.

## 4. Objectives

1. Provide role-based user registration, login and profile management.
2. Allow household and organisation users to submit structured pickup requests.
3. Let administrators review partner records, declared capabilities, service areas and capacity.
4. Support manual assignment and a measurable partner recommendation strategy.
5. Record pickup scheduling, handovers, item quantities and supporting evidence.
6. Document assessment, reuse or recycling outcomes where downstream partners participate.
7. Send email notifications asynchronously and provide authorized live dashboard updates.
8. Produce operational reports for request volume, turnaround, assignment and evidence completeness.
9. Test authorization, race conditions, message retry behaviour, audit history and performance.
10. Compare allocation approaches through reproducible experiments.

## 5. Research question

Under the same request dataset and partner constraints, does a constraint-aware partner recommendation strategy improve assignment efficiency and constraint compliance compared with a first-come-first-served baseline?

## 6. Proposed hypotheses

- **H1:** A constraint-aware recommendation strategy reduces the time required to find a feasible partner when the partner pool has meaningful constraints.
- **H2:** The strategy reduces recommended assignments that violate service area, category, reviewed eligibility or capacity rules. Hard rules must be enforced independently of ranking.
- **H3:** Structured lifecycle records increase traceability completeness for test requests when compared against a defined baseline.
- **H4:** Under a documented test workload, the application meets measured API latency/error targets and prevents duplicate active assignments.

These are hypotheses, not promised outcomes. Negative or inconclusive findings must be reported honestly.

## 7. Users and roles

- **Generator / Customer:** household, school, college, office or business submitting a request.
- **Collection Partner:** accepts a pickup assignment and records collection/handover.
- **Refurbishment Partner:** assesses devices and documents repair or reuse.
- **Recycler Partner:** records receipt and processing evidence within its reviewed scope.
- **Administrator:** reviews partner documents, manages assignments and exceptions, and reviews reports.

Partner eligibility is capability-specific. A collection role does not automatically grant refurbishment or recycling capability.

## 8. Scope

### In scope

- Authentication, email verification, organisation profiles and role-based access.
- Initial device categories such as computers, laptops, monitors and printers; additional categories can be configured after requirements review.
- Pickup request creation, item/batch details, preferred time window and reference code.
- Partner document review, verification status, capabilities and expiry reminders.
- Manual assignment and constraint-aware recommendation.
- Partner accept/decline, cancellation and rescheduling rules.
- Handover, QR/reference identifiers, event timeline and private evidence files.
- Assessment and documented reuse/recycling outcomes.
- Email/in-app notifications and authorized WebSocket updates.
- Admin reports, audit history, automated tests and reproducible research experiments.
- Responsive browser interface.

### Not included in the first release

- Billing, invoicing, online payments, buyback pricing, auctions or a resale marketplace.
- Physical recycling performed by the application itself.
- Automatically declaring a partner authorised based only on self-registration or uploaded documents.
- Replacing official e-waste registrations, EPR submissions or government records.
- AI image classification, blockchain, microservices or Kubernetes as required core technology.
- Any environmental-impact claims unsupported by measured data.

### Optional scope extension

A Billing and Invoicing module may be added if the project includes paid collection or processing services. It would require service-charge rules, invoice numbering, applicable tax logic, PDF documents, payment status and clear accounting rules. It is excluded from the baseline until separately approved.

## 9. Proposed methodology

1. Review relevant literature and official regulatory information.
2. Capture requirements from the project guide and, if available, consenting prospective users.
3. Specify roles, workflows, data constraints, API contracts and security boundaries.
4. Implement the baseline workflow incrementally with automated tests.
5. Generate synthetic request and partner data for controlled experiments.
6. Compare allocation strategies on equivalent datasets and rules.
7. Measure performance, assignment feasibility, traceability completeness and recovery under failures.
8. Analyse results, uncertainty and limitations; retain raw results and code versions.
9. Prepare the report, demonstration, install instructions and research paper.

## 10. Expected deliverables

- Approved synopsis and requirements.
- Laravel application source code and database migrations.
- Architecture, data and workflow diagrams.
- API documentation and deployment instructions.
- Automated tests and load/failure-test scripts.
- Synthetic demonstration dataset.
- Reproducible result tables/charts and research paper.
- Final report, demonstration and viva preparation material.

## 11. Ethical and practical considerations

Use synthetic or anonymised data where possible. Obtain permission before interviews or a partner pilot. Do not invent partner identities, certificates, recovered weights, recycling outcomes or environmental savings. Keep addresses and private documents restricted to authorized roles. Confirm the university's submission format and deadlines with the project guide.
