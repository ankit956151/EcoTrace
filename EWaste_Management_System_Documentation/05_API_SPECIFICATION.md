# 05 — API Specification

## 1. Purpose and conventions

The EcoTrace HTTP API powers the Blade-rendered pages (same-origin `fetch` calls) and any external client. All routes are implemented in `routes/api.php`. The versioned prefix is `/api/v1`; a legacy, unversioned `/api/health` probe also exists.

- Use HTTPS in deployed environments.
- Request and response bodies are JSON. File uploads use `multipart/form-data`.
- Two authentication modes are supported:
  - **Same-origin browser session** — Laravel session cookie plus `X-CSRF-TOKEN`. Required for browser `fetch` calls.
  - **Bearer token** — `Authorization: Bearer <token>` for non-browser clients. Browsers never receive or store the token in `localStorage`.
- Every resource lookup uses a public **UUID**; numeric primary keys are never accepted or returned by API resources.
- Validate all input on the server and authorize every operation against the target resource.
- Paginate collections and allow-list filter fields.
- Return stable envelopes and never expose stack traces or private storage paths in production.

## 2. Response envelope

The controllers share `App\Http\Controllers\Api\BaseApiController`.

Successful response:

```json
{
  "success": true,
  "message": "Optional human-readable message.",
  "data": { "uuid": "3af35a22-c4f7-41c6-994b-9549a1a31bdc" }
}
```

Paginated response adds a `meta` object:

```json
{
  "success": true,
  "data": [],
  "meta": {
    "pagination": {
      "total": 42,
      "per_page": 10,
      "current_page": 1,
      "last_page": 5,
      "from": 1,
      "to": 10
    }
  }
}
```

Notifications additionally return `meta.unread_count`.

Error response:

```json
{
  "success": false,
  "message": "Invalid authentication token provided."
}
```

Validation failure (`422`) keeps Laravel's standard shape:

```json
{
  "message": "The items.0.category_uuid field is required.",
  "errors": {
    "items.0.category_uuid": ["The items.0.category_uuid field is required."]
  }
}
```

## 3. Authentication

### 3.1 Login and tokens

`POST /api/v1/auth/login` accepts `email`, `password`, optional `device_name`.

- Rate limit: 5 attempts per minute per email+IP pair (`api-login`).
- On success the user receives a 64-character opaque token, valid for 30 days.
- Only `hash('sha256', $token)` is stored in `users.api_token`; the plain token is returned once.
- A single token per user: logging in again rotates and invalidates the previous token.
- Web logout and password reset revoke the token.

```json
{
  "success": true,
  "message": "Authentication successful.",
  "data": {
    "token": "<64-char token>",
    "token_type": "Bearer",
    "expires_at": "2026-12-16T10:00:00+00:00",
    "user": { "uuid": "…", "name": "…", "email": "…", "role": "customer" }
  }
}
```

`POST /api/v1/auth/logout` revokes the current token (Bearer or session). `GET /api/v1/auth/me` returns the current user.

### 3.2 CSRF for session requests

Browser calls send the session cookie plus `X-CSRF-TOKEN` (or `_token`). `RequireCsrfForSessionAuth` rejects unsafe methods without a matching token (`419`). Bearer requests are exempt because browsers cannot attach the token cross-site.

### 3.3 Rate limiting

| Limiter | Scope |
|---|---|
| `throttle:60,1` | Global API group |
| `api-login` | 5/min per email+IP |
| `api-write` | 30/min for authenticated mutations |
| `api-tracking` | 20/min for public tracking |

## 4. Endpoint map

### Public (no authentication)

| Method | Endpoint | Purpose |
|---|---|---|
| GET | `/api/health` | Liveness probe |
| GET | `/api/v1/categories` | Active e-waste categories |
| GET | `/api/v1/tracking/{reference_no}` | Public pickup status by reference |
| GET | `/api/v1/public/home` | Home page payload (categories, services, steps, FAQs, testimonials, featured items, statistics) |
| GET | `/api/v1/public/about` | Statistics |
| GET | `/api/v1/public/services` | Services and FAQs |
| GET | `/api/v1/public/how-it-works` | Steps and FAQs |
| GET | `/api/v1/public/faqs` | FAQs |
| GET | `/api/v1/public/gallery` | Gallery images; optional `?category=` |
| GET | `/api/v1/public/blog` | Published articles; optional `?search=`, `?category=`, `?page=` |
| GET | `/api/v1/public/blog/{slug}` | Single article and related posts |
| GET | `/api/v1/public/contact` | Contact page content and FAQ |
| POST | `/api/v1/public/contact` | Contact form submission |

### Authenticated — customer (`role: customer`)

| Method | Endpoint | Purpose |
|---|---|---|
| GET | `/api/v1/customer/dashboard` | Stats, recent requests, categories |
| GET | `/api/v1/customer/requests` | List own requests (optional `?status=`) |
| POST | `/api/v1/customer/requests` | Create request and items |
| GET | `/api/v1/customer/requests/{uuid}` | Request detail |
| GET | `/api/v1/customer/requests/{uuid}/track` | Timeline and custody events |
| POST | `/api/v1/customer/requests/{uuid}/cancel` | Cancel a submitted/under-review request |
| GET | `/api/v1/customer/history` | Completed requests |
| GET | `/api/v1/customer/certificates/{uuid}` | Certificate data for a completed request |
| GET | `/api/v1/customer/notifications` | Paginated notifications |
| POST | `/api/v1/customer/notifications/{id}/read` | Mark one notification read |
| GET | `/api/v1/customer/profile` | Profile |
| PUT | `/api/v1/customer/profile` | Update profile |
| PUT | `/api/v1/customer/password` | Change password (revokes token) |

Backward-compatible aliases exist at `/api/v1/requests…` for customer/admin callers.

### Authenticated — seller / partner (`role: seller`)

| Method | Endpoint | Purpose |
|---|---|---|
| GET | `/api/v1/seller/dashboard` | Partner KPIs and active jobs |
| GET | `/api/v1/seller/assignments` | Assigned jobs |
| GET | `/api/v1/seller/assignments/{uuid}` | Assignment detail |
| PATCH | `/api/v1/seller/assignments/{uuid}/status` | Advance the assignment state machine |
| GET | `/api/v1/seller/requests` | Requests offered to this partner |
| GET | `/api/v1/seller/schedule` | Accepted/in-transit schedule |
| GET | `/api/v1/seller/history` | Completed assignments |
| GET | `/api/v1/seller/documents` | Compliance documents |
| POST | `/api/v1/seller/documents` | Upload a document |
| GET | `/api/v1/seller/documents/{uuid}/view` | Inline stream |
| GET | `/api/v1/seller/documents/{uuid}/download` | Download |
| PUT | `/api/v1/seller/documents/{uuid}` | Replace a pending/rejected document |
| DELETE | `/api/v1/seller/documents/{uuid}` | Delete a pending/rejected document |
| GET | `/api/v1/seller/notifications` | Paginated notifications |
| POST | `/api/v1/seller/notifications/{id}/read` | Mark one notification read |
| GET | `/api/v1/seller/profile` | Partner profile |
| PUT | `/api/v1/seller/profile` | Update partner profile |

### Admin

Admin operations are currently server-rendered Blade actions under `/admin/*` and are not exposed through the versioned JSON API.

## 5. Request creation payload

`POST /api/v1/customer/requests`:

```json
{
  "pickup_address": "Flat 402, Greenfield Residency",
  "pickup_city": "Mumbai",
  "pickup_postal_code": "400053",
  "preferred_date": "2026-11-20",
  "preferred_time_slot": "10:00 - 13:00",
  "special_instructions": "Call before arriving.",
  "items": [
    {
      "category_uuid": "…",
      "item_name": "Dell Latitude 7490",
      "quantity": 1,
      "condition": "repairable"
    }
  ]
}
```

`category_uuid` must exist in `ewaste_categories.uuid`. `condition` is one of `working`, `repairable`, `scrap`, `hazardous`.

## 6. Assignment state machine

`PATCH /api/v1/seller/assignments/{uuid}/status` accepts `status` and optional collection data:

```json
{
  "status": "collected",
  "actual_weight_kg": 12.5,
  "collector_signature": "Ramesh Sharma",
  "customer_acknowledged": true,
  "collector_notes": "Loaded into antistatic bin."
}
```

Legal transitions (`App\Services\Assignment\UpdateAssignmentStatus`):

| From | To |
|---|---|
| `offered` | `accepted`, `declined` |
| `accepted` | `in_transit`, `collected` |
| `in_transit` | `collected` |
| `collected` | `received` |
| `received` | `completed` |

An illegal jump returns `422`. `actual_weight_kg` and `collector_signature` are required when moving to `collected`.

## 7. Status and error codes

- `200 OK`: successful read/update.
- `201 Created`: resource created.
- `401 Unauthorized`: missing, invalid or expired authentication.
- `403 Forbidden`: authenticated but the role cannot access the endpoint.
- `404 Not Found`: absent resource or a resource the caller does not own.
- `419`: missing or mismatched CSRF token on a session-authenticated mutation.
- `422 Unprocessable Entity`: validation failure or illegal state transition.
- `429 Too Many Requests`: rate limit reached.
- `500 Internal Server Error`: generic unexpected error; details remain in server logs.

## 8. Validation and security rules

- Numeric IDs are internal only. All external references use UUIDs; route binding and lookup reject numeric values.
- Derive actor identity from the authenticated session/token, never from the request body.
- Customer routes scope every query to `user_id`; seller routes scope to the authenticated partner profile.
- Secrets are never returned in resources or logs. Tokens are stored hashed.
- Uploads validate MIME/type/size, use random server-side filenames and are stored on the private `local` disk.
- Public tracking responses omit exact addresses and private file references.
- Notifications are delivered to the database channel and read through the API.

## 9. API documentation and versioning

Breaking behavior changes require a new version prefix or a documented deprecation window. Add API tests for both allowed and denied role/resource combinations whenever an endpoint changes.
