# 02 — Project Structure & Domain Organization

The project follows standard Laravel architectural conventions with strict domain segregation across user roles.

```text
E-waste-project/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/
│   │   │   │   └── AdminDashboardController.php       # Operational KPIs, requests overview, partner verification
│   │   │   ├── Seller/
│   │   │   │   └── SellerDashboardController.php      # Partner pickups, acceptance, handover records
│   │   │   ├── Customer/
│   │   │   │   └── CustomerDashboardController.php    # Customer dashboard, pickup request creation
│   │   │   └── Auth/
│   │   │       └── AuthController.php                 # Multi-role authentication & dynamic role redirect
│   │   ├── Middleware/
│   │   │   └── EnsureRole.php                         # Server-side RBAC guard for admin/seller/customer
│   │   └── Requests/                                  # Form Request validators
│   ├── Models/
│   │   ├── User.php                                   # User model with role helpers (isAdmin, isSeller, isCustomer)
│   │   ├── Organization.php                           # Businesses, households, institutional generators
│   │   ├── PartnerProfile.php                         # Collection partner business metadata & verification state
│   │   ├── PartnerDocument.php                        # Uploaded licenses & verification status
│   │   ├── EwasteCategory.php                         # Electronic waste item categories & hazard levels
│   │   ├── PickupRequest.php                          # Request master entity with reference_no
│   │   ├── PickupRequestItem.php                      # Items associated with a pickup request
│   │   ├── Assignment.php                             # Request-to-partner assignment lifecycle
│   │   ├── PickupEvent.php                            # Actual collection records, timestamps, and weights
│   │   ├── CustodyTransfer.php                        # Chain-of-custody transfer records
│   │   ├── ProcessingOutcome.php                      # Refurbishment / recycling / scrap material results
│   │   ├── EvidenceFile.php                           # Private evidence metadata (photos, receipts)
│   │   ├── RequestStatusHistory.php                   # Append-only state transition audit trail
│   │   └── AuditLog.php                               # Security & administrative audit events
│   ├── Services/
│   │   ├── Requests/                                  # Request lifecycle business logic
│   │   ├── Assignment/                                # Partner matching & assignment rules
│   │   ├── Collection/                                # Collection & handover operations
│   │   ├── Partners/                                  # Partner verification & compliance logic
│   │   └── Reporting/                                 # KPI aggregators & audit reports
├── bin/
│   └── tailwindcss.exe                                # Official standalone Tailwind CLI (Zero Node.js)
├── database/
│   ├── migrations/
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   ├── 2026_10_29_000001_create_organizations_and_partners_tables.php
│   │   ├── 2026_10_29_000002_create_ewaste_requests_and_items_tables.php
│   │   └── 2026_10_29_000003_create_assignments_and_events_tables.php
│   └── seeders/
│       └── DatabaseSeeder.php                         # Seeds categories, demo admin, seller, & customer
├── docs/                                              # Engineering & setup documentation
├── EWaste_Management_System_Documentation/           # Original SRS & architecture design pack
├── public/
│   ├── css/
│   │   └── app.css                                    # Compiled Tailwind CSS stylesheet
│   └── js/
│       └── app.js                                     # Vanilla JavaScript client (CSRF, Fetch, Toasts)
├── resources/
│   ├── css/
│   │   └── app.css                                    # Source Tailwind directives & component classes
│   ├── js/
│   │   └── app.js                                     # Source client script
│   └── views/
│       ├── layouts/
│       │   ├── base.blade.php                         # Common HTML skeleton, meta, CSRF, toast container
│       │   ├── admin.blade.php                        # Admin sidebar layout
│       │   ├── seller.blade.php                       # Partner sidebar layout
│       │   └── customer.blade.php                     # Customer topbar layout
│       ├── auth/
│       │   ├── login.blade.php                        # Multi-role login screen with demo credentials
│       │   └── register.blade.php                     # Registration screen with dynamic partner fields
│       ├── admin/
│       │   └── dashboard.blade.php                    # Admin KPI overview & request table
│       ├── seller/
│       │   └── dashboard.blade.php                    # Partner assigned pickups & status
│       └── customer/
│           └── dashboard.blade.php                    # Customer timeline & pickup creation modal
├── routes/
│   ├── web.php                                        # Web dashboard & authentication routes
│   └── api.php                                        # REST endpoints & health checks
└── tests/
    └── Feature/
        └── RoleAuthorizationTest.php                 # Automated RBAC tests
```
