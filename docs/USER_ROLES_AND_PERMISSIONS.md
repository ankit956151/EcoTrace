# 04 — User Roles & Permissions Architecture

## 1. Overview of Roles

The platform enforces three distinct user views and permission boundaries:

| Role Identifier | Title | User View Route | Scope & Boundary |
|---|---|---|---|
| `admin` | System Administrator | `/admin/dashboard` | Unrestricted platform supervision, partner document reviews, assigning requests, viewing full audit trails and analytical reports. |
| `seller` | Collection Partner | `/seller/dashboard` | Manages only assigned collection orders, submits company documentation for compliance review, updates pickup logs, and records item handovers. |
| `customer` | E-Waste Generator | `/customer/dashboard` | Submits pickup requests with item categories, tracks status of their own requests, receives confirmation and recycling outcome proofs. |

## 2. Server-Side Enforcement (Zero UI Reliance)

Access control is strictly enforced on the server using `App\Http\Middleware\EnsureRole`:
```php
Route::prefix('admin')->middleware(['auth', 'role:admin'])->group(...);
Route::prefix('seller')->middleware(['auth', 'role:seller'])->group(...);
Route::prefix('customer')->middleware(['auth', 'role:customer'])->group(...);
```

### Access Matrix

| Feature / Action | Admin | Seller (Partner) | Customer (Generator) |
|---|:---:|:---:|:---:|
| System Dashboard & Global Metrics | Yes | No (403) | No (403) |
| Review Partner Documents & Verify | Yes | No (403) | No (403) |
| Allocate Pickup Request to Partner | Yes | No (403) | No (403) |
| View System Audit Logs | Yes | No (403) | No (403) |
| View Assigned Collection Orders | Yes | Own Assigned Only | No (403) |
| Accept / Decline Pickup Offer | No | Yes (Permitted Partner) | No |
| Record Actual Quantities & Handover | Yes | Yes (Assigned) | No |
| Create E-Waste Pickup Request | Yes (Supervisory) | No | Yes |
| View Own Request Status & Timeline | Yes | No (Unless Assigned) | Own Only |
| Cancel Draft / Pending Request | Yes | No | Own Pending Only |

## 3. Account States
- `active`: Standard operating status.
- `pending_verification`: Applies to newly registered Collection Partners until Admin inspects submitted compliance licenses.
- `suspended`: Revoked access; system prevents login and terminates active sessions.
