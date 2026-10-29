# 15 — Glossary and Reference Starting Points

## 1. Glossary

| Term | Simple meaning |
|---|---|
| E-waste | Discarded electrical/electronic equipment and covered components as defined by the applicable rules |
| Generator | Person or organisation that possesses equipment and requests collection |
| Collection partner | Organisation assigned to collect equipment |
| Refurbishment | Assessment and repair intended to enable further use |
| Recycler | Organisation that processes waste within its reviewed/approved scope |
| Chain of custody | Recorded sequence of responsibility/transfer events for an item or batch |
| Evidence | Document, photo, receipt, event detail or other supporting record attached to an action/outcome |
| Partner verification | Administrative review of information and evidence before enabling specified capabilities |
| Role-based access control (RBAC) | Restricting actions based on a user's assigned role and permissions |
| REST API | HTTP interface through which the browser or another client requests application data/actions |
| Transaction | A group of database operations that commit together or roll back together |
| Race condition | A bug caused by overlapping actions that observe/change shared data at the same time |
| Idempotency | Repeating an operation safely without creating duplicate business effects |
| Queue | A list of background jobs processed by worker processes |
| Outbox pattern | Persisting an event record in the same transaction as a business change, then dispatching it later |
| WebSocket | A persistent connection used for server-to-client live messages |
| Canonical state | The authoritative state stored by the application, in this design in MySQL |
| p95 latency | Response time under which 95% of measured requests complete |
| Synthetic data | Artificial test data that does not represent an actual person or organisation |
| EPR | Extended Producer Responsibility; precise legal duties depend on applicable rules and parties |

## 2. References and tools

Use the official documentation matching the actual versions selected for implementation. Verify that every reference is current before writing a submission claim.

- Laravel documentation: https://laravel.com/docs
- Laravel release notes: https://laravel.com/docs/releases
- PHP supported versions: https://www.php.net/supported-versions.php
- MySQL documentation: https://dev.mysql.com/doc/
- Redis documentation: https://redis.io/docs/latest/
- Laravel Reverb documentation: https://laravel.com/docs/reverb
- Laravel queues: https://laravel.com/docs/queues
- Laravel notifications: https://laravel.com/docs/notifications
- Laravel filesystem: https://laravel.com/docs/filesystem
- PHPUnit: https://docs.phpunit.de/
- Pest: https://pestphp.com/docs
- k6 documentation: https://grafana.com/docs/k6/latest/
- OWASP Top 10: https://owasp.org/www-project-top-ten/
- OWASP Application Security Verification Standard: https://owasp.org/www-project-application-security-verification-standard/
- Central Pollution Control Board (CPCB): https://cpcb.nic.in/
- CPCB EPR portal: https://eprewastecpcb.in/
- Ministry of Environment, Forest and Climate Change (MoEFCC): https://moef.gov.in/

## 3. Regulatory research note

India's e-waste framework and official portals can change. Before finalising the research report or deploying the system for real users, verify the currently applicable rules, amendments, definitions, partner registration status and reporting requirements using official sources or qualified advice. Do not treat an uploaded PDF or a platform status as conclusive legal proof.

## 4. Citation and research integrity

For the project report:

- Cite sources used for technical and regulatory claims.
- Record access dates where the university requires them.
- Prefer official documentation and peer-reviewed research for primary claims.
- Do not invent citations, empirical findings, partner details or environmental impact calculations.
- Keep raw experimental results, analysis scripts, environment details and the code revision used to generate each chart.
