# 09 — Deployment and Operations Guide

## 1. Deployment model

Recommended initial deployment: one Laravel application on Linux behind Nginx/PHP-FPM, with MySQL, Redis, a supervised queue worker, Laravel scheduler and Laravel Reverb for WebSockets. Use HTTPS/WSS. Keep database and Redis inaccessible from the public internet.

Exact PHP/Laravel versions and server requirements must be confirmed before deployment. This file is a runbook outline; it is not a substitute for environment-specific commands and credentials.

## 2. Environments

Maintain separate local development, test/staging and production settings. Each environment should have separate secrets, databases, mail configuration and file storage. Use synthetic demo data outside production.

## 3. Configuration checklist

Set and verify values through the deployment environment or protected secret manager:

- Application environment and debug flag.
- Application URL and trusted host settings.
- Database host/name/user/password and TLS options where appropriate.
- Redis connection and queue settings.
- Mail transport and sender identity.
- Reverb host/port/key/secret and secure WebSocket settings.
- Private file storage settings.
- Session/cookie/HTTPS settings.
- Logging channel/level and error-monitoring endpoint if used.

Never commit `.env`, production credentials, application keys or provider secrets to source control.

## 4. Initial setup sequence

1. Install supported PHP, Composer, required PHP extensions, Node tooling if asset compilation requires it, MySQL and Redis.
2. Clone the repository and install pinned dependencies.
3. Create a database/user with least privilege.
4. Configure environment variables and generate the Laravel application key using the framework-supported command.
5. Run migrations against the intended environment after reviewing them.
6. Build front-end assets for production.
7. Configure storage permissions and create private evidence directories/buckets.
8. Configure Nginx and PHP-FPM; expose only the public web directory.
9. Configure supervised queue workers and the Laravel scheduler.
10. Configure Reverb and HTTPS/WSS proxying.
11. Run smoke tests for login, request creation, assignment, email and private file access.
12. Confirm backup, logs, monitoring and rollback steps.

Use the official Laravel deployment documentation for exact commands applicable to the pinned version.

## 5. Release process

- Review the change and automated test results.
- Create a backup before schema changes that can affect production data.
- Deploy a versioned commit/artifact.
- Run migrations in the documented order.
- Restart/reload long-lived Laravel workers after a release as required by the installed version.
- Verify queue, scheduler, mail and WebSocket health.
- Run smoke tests and monitor errors.
- Roll back application code if needed; use a reviewed data migration recovery plan rather than assuming every migration can be safely reversed.

## 6. Background services

Run queue workers and Reverb under Supervisor, systemd or an equivalent process manager. Ensure they restart after crashes and on server reboot. Keep worker logs, failed jobs and outbox failure states accessible to authorised operators. Avoid running duplicate scheduler instances without a locking strategy where scheduled jobs can overlap.

## 7. Backups and restoration

- Schedule database backups appropriate to the data-loss tolerance.
- Back up important private evidence files and preserve relationships with their database metadata.
- Encrypt and restrict backup access.
- Define retention periods and deletion rules.
- Test a restoration into an isolated environment periodically.
- Record the time required, verification queries and any missing files.

A backup job is not sufficient evidence of recoverability until a restore has been tested.

## 8. Monitoring

Monitor application errors, authentication failures, database/Redis availability, queue depth, oldest pending outbox event, failed jobs, email delivery errors, Reverb health, disk space, response latency and backup success. Alert on sustained failures, not just individual transient errors.

## 9. Incident checklist

1. Identify scope and preserve relevant logs.
2. Protect users and disable a compromised credential or action if needed.
3. Restore service without destroying evidence of the incident.
4. Validate canonical data and queue/outbox status.
5. Communicate impact through the approved channel.
6. Document root cause, mitigation and prevention actions.

## 10. Pre-submission checklist

- [ ] Fresh install works from documented instructions.
- [ ] Migrations run on an empty database.
- [ ] Application key and `.env` are not committed.
- [ ] Production debug is disabled.
- [ ] Public web root is restricted to the intended directory.
- [ ] Queue worker, scheduler and Reverb are supervised.
- [ ] HTTPS/WSS is configured in deployment.
- [ ] Private document access tests pass.
- [ ] Backup restore test is documented.
- [ ] Logs/metrics can diagnose failed notification and assignment jobs.
