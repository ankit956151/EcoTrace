# 07 — Security, Privacy and Responsible Compliance

## 1. Security principles

- Deny access unless a policy explicitly allows it.
- Enforce permissions in Laravel policies/middleware and service actions, not only in the frontend.
- Apply least privilege to users, partners, administrators, workers and database accounts.
- Keep secrets outside source control.
- Default private data and evidence to private visibility.
- Collect only data required to coordinate pickup, review partners and document outcomes.
- Test negative paths, not just successful workflows.

## 2. Authentication and sessions

- Use Laravel-supported password hashing and validation.
- Verify email addresses before enabling sensitive actions if required by the agreed workflow.
- Rate-limit login, registration, reset and verification endpoints.
- Protect cookie-based state-changing actions against CSRF.
- Use secure, HTTP-only, same-site cookies and HTTPS in production.
- Rotate/invalidate sessions after security-sensitive changes and use supported password-reset flows.
- Provide clear logout and account disablement behavior.

## 3. Authorization and tenant separation

- Each request must be scoped to its owner/organisation or to a partner/admin with a legitimate assignment or permission.
- Changing an ID or reference in a URL must not reveal another user's record.
- Partners see only assigned or explicitly shared records.
- Refurbishment and recycler partners get only the capabilities and data needed for their task.
- Administrative privileges are restricted, reviewed and audited.
- QR/reference codes are identifiers, not authentication credentials; scans still require authorization.

## 4. File and evidence security

- Store verification documents and pickup evidence on a private disk or private object store.
- Validate file size, extension and actual MIME type; generate safe server-side filenames.
- Reject executable and unexpected file types.
- Check authorization every time a file is downloaded.
- Avoid public permanent links. If temporary signed URLs are used, keep expiry short and scope them to the specific file.
- Consider malware scanning where feasible before accepting documents for wider access.
- Log upload/download security events without exposing the contents of files.

## 5. Data privacy

Potentially sensitive data includes names, email, phone number, organisation details, collection addresses, partner documents and device inventories. Limit access and retention, document why fields are required, and avoid including private details in WebSocket payloads, logs, URLs or emails.

Use synthetic/anonymised records for development demonstrations where possible. Do not commit `.env`, real addresses, real certificates or private uploads to Git.

## 6. Data integrity and audit

- Use transactions for state changes and assignment operations.
- Preserve the actor, timestamp, state change and rationale for critical transitions.
- Keep audit events append-only through standard user interfaces.
- Protect records with database permissions and backups; an application audit log alone is not tamper-proof against a fully privileged database operator.
- Preserve originals where the evidence workflow requires review history; define correction/superseding rules rather than silently overwriting evidence.

## 7. Web and API protections

- Validate all input on the server and escape output appropriate to its context.
- Use ORM parameterization and avoid unsafe raw SQL.
- Add request size limits, upload limits, pagination caps and rate limiting.
- Use security headers suitable for the deployed UI and review Content Security Policy where practical.
- Keep debug mode disabled in production.
- Return generic production errors; capture detailed diagnostics in restricted server logs.
- Keep dependencies patched and scan them periodically.

## 8. Infrastructure and operations

- Use separate development, test and production configuration.
- Do not expose MySQL or Redis publicly.
- Run the web process and workers with the minimum operating-system/database permissions needed.
- Use HTTPS and secure WebSocket connections (WSS).
- Back up database and important private evidence; test restoration.
- Rotate credentials after suspected exposure and store them through a protected deployment secret mechanism.

## 9. Regulatory boundary

The application is a coordination and recordkeeping tool, not proof that a partner is legally authorised or that a batch was actually recycled. Uploaded documents require human review against applicable criteria. The project must not claim to replace official e-waste registration, EPR or statutory records. Before a real deployment, verify current central and state rules and obtain advice from qualified compliance professionals where needed.

## 10. Security acceptance checklist

- [ ] Every protected route has an authorization policy.
- [ ] Cross-user and cross-organisation access tests pass.
- [ ] Private files are not publicly reachable.
- [ ] Upload type/size validation is active.
- [ ] CSRF/session controls are enabled for browser routes.
- [ ] Login/reset/upload endpoints are rate-limited.
- [ ] Assignment/status transitions are transactionally protected.
- [ ] Logs exclude passwords, tokens and unnecessary personal data.
- [ ] Production debug mode is off and secrets are not in Git.
- [ ] Backup restore and worker recovery have been tested.
