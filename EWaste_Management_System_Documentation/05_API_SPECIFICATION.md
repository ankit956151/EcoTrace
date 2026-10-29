# 05 — API Specification

## 1. Purpose and conventions

This document proposes REST endpoints for the Laravel application. Final routes and JSON schemas must match the implemented code. Suggested prefix: `/api/v1`.

- Use HTTPS in deployed environments.
- Use JSON requests/responses for API routes.
- Use session authentication for a same-origin Blade application; add token authentication only for an actual client requirement.
- Validate input on the server and authorize every operation against the target resource.
- Paginate collections and allow-list sort/filter fields.
- Return stable error shapes and never expose stack traces or private storage URLs in production.

## 2. Response conventions

Successful single-resource response:

```json
{
  "data": {
    "id": "123",
    "reference": "EW-2026-000123",
    "status": "submitted"
  }
}
```

Validation error:

```json
{
  "message": "The given data was invalid.",
  "errors": {
    "quantity": ["The quantity must be greater than zero."]
  }
}
```

Example reference values above are illustrative. Do not promise an exact reference format until it is implemented.

## 3. Proposed endpoints

### Authentication and profile

| Method | Endpoint | Purpose | Access |
|---|---|---|---|
| POST | `/auth/register` | Register account | Public, rate-limited |
| POST | `/auth/login` | Sign in | Public, rate-limited |
| POST | `/auth/logout` | Sign out | Authenticated |
| GET | `/auth/me` | Current profile and permissions | Authenticated |
| POST | `/auth/forgot-password` | Start reset flow | Public, rate-limited |
| POST | `/auth/reset-password` | Complete reset flow | Valid reset token |
| POST | `/auth/email/verification-notification` | Re-send verification email | Authenticated |
| GET/PATCH | `/profile` | View/update profile | Authenticated; own profile |

Laravel's built-in route conventions or installed starter-kit routes may differ; document the actual route map once selected.

### Pickup requests

| Method | Endpoint | Purpose | Access |
|---|---|---|---|
| GET | `/requests` | List visible requests | Role-scoped |
| POST | `/requests` | Create request and items | Generator |
| GET | `/requests/{id}` | View request timeline and details | Owner or assigned/authorized role |
| PATCH | `/requests/{id}` | Edit allowed fields for eligible state | Owner/admin by policy |
| POST | `/requests/{id}/cancel` | Request cancellation | Owner/admin by state rule |
| GET | `/requests/{id}/history` | View permitted state history | Owner/authorized roles |
| POST | `/requests/{id}/evidence` | Upload request-related evidence | Authorized user |

### Partner verification

| Method | Endpoint | Purpose | Access |
|---|---|---|---|
| GET | `/partners/me` | View own partner profile | Partner |
| PUT | `/partners/me` | Update profile/capability request | Partner |
| POST | `/partners/me/documents` | Upload private document | Partner |
| GET | `/admin/partners` | List/filter partner applications | Admin with permission |
| POST | `/admin/partners/{id}/review` | Approve/reject/request more info/suspend | Admin reviewer |
| PATCH | `/admin/partners/{id}/capabilities` | Manage reviewed capability and service area | Admin reviewer |

### Allocation and collection

| Method | Endpoint | Purpose | Access |
|---|---|---|---|
| GET | `/admin/requests` | Admin request queue | Admin |
| GET | `/admin/requests/{id}/recommendations` | Show eligible partner suggestions and reasons | Admin allocator |
| POST | `/admin/requests/{id}/assignments` | Create assignment | Admin allocator |
| POST | `/assignments/{id}/accept` | Accept assignment | Assigned partner |
| POST | `/assignments/{id}/decline` | Decline with reason | Assigned partner |
| POST | `/requests/{id}/schedule` | Confirm/reschedule pickup | Authorized owner/partner/admin by workflow |
| POST | `/requests/{id}/pickup-events` | Record collection event | Assigned partner |
| POST | `/requests/{id}/handover` | Record a custody transfer | Authorized sending/receiving parties |

### Processing outcomes and reporting

| Method | Endpoint | Purpose | Access |
|---|---|---|---|
| POST | `/requests/{id}/assessments` | Record assessment/outcome | Eligible processing partner |
| POST | `/assessments/{id}/evidence` | Attach supporting evidence | Authorized partner/reviewer |
| POST | `/assessments/{id}/review` | Record review decision where required | Admin/reviewer |
| GET | `/admin/reports/overview` | Summary KPIs | Admin |
| GET | `/admin/reports/turnaround` | Turnaround metrics | Admin |
| GET | `/admin/reports/evidence-completeness` | Missing-evidence analysis | Admin |

## 4. Suggested status and error codes

- `200 OK`: successful read/update.
- `201 Created`: resource created.
- `202 Accepted`: asynchronous action accepted but not yet completed.
- `204 No Content`: successful action with no response body.
- `401 Unauthorized`: unauthenticated.
- `403 Forbidden`: authenticated but not permitted.
- `404 Not Found`: absent resource or resource hidden by privacy policy.
- `409 Conflict`: invalid state transition, race conflict or assignment already exists.
- `422 Unprocessable Entity`: validation failure.
- `429 Too Many Requests`: rate limit reached.
- `500 Internal Server Error`: generic unexpected error; details remain in server logs.

## 5. Validation and security rules

- Never trust a user ID, organisation ID, status or partner ID supplied by the browser without authorization checks.
- Derive actor identity from the authenticated session/token, not request body.
- Validate category and state transitions against server-side configuration.
- Keep exact addresses and private file references out of public lookup endpoints.
- Apply upload MIME/type/size limits, safe filenames and private storage.
- Use CSRF protection for cookie-authenticated browser actions.
- Rate-limit registration, login, reset, upload and other abuse-prone endpoints.
- Avoid leaking whether an account exists in password-reset responses.
- Add idempotency or duplicate protection to actions where retries could create duplicate business changes.

## 6. API documentation and versioning

Maintain an OpenAPI/Swagger document when routes stabilize. API behavior changes that break clients should use an explicit versioning policy. Document permissions, request fields, response examples, state transitions, pagination, error codes and rate limits. Add API tests for both allowed and denied role/resource combinations.
