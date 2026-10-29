# EcoTrace — E-Waste Management System

**Academic Level:** M.Sc. Information Technology Final-Year Capstone Project  
**Author / Developer:** Ankit Sharma  
**Architecture:** Laravel MVC, Blade, Standalone Tailwind CSS (Zero Node.js), MySQL InnoDB  

---

## 1. Project Overview

**EcoTrace** is a responsive web-based e-waste collection, coordination, tracking, and recycling management system. It bridges the gap between e-waste generators (households, businesses, institutions) and authorized collection/recycling partners while providing administrators complete visibility over the chain of custody.

### Key Pillars
- **Accountability**: Immutable audit trail for every status transition and handover event.
- **Role Isolation**: Strict server-side RBAC for **Admin**, **Seller (Collection Partner)**, and **Customer (Generator)**.
- **Traceability**: Complete lifecycle recording from submission to certified material recovery or safe disposal.
- **Zero Frontend Toolchain Complexity**: Uses pure Laravel Blade, Vanilla JavaScript, and standalone Tailwind CSS without Node.js or npm.

---

## 2. Technology Stack

- **Backend:** PHP 8.2+ / Laravel 12.x
- **Database:** MySQL / MariaDB (InnoDB, full transaction and foreign key integrity)
- **Frontend:** Laravel Blade, HTML5, Vanilla JavaScript (ES6+), Standalone Tailwind CSS
- **Testing:** PHPUnit automated test suite
- **Queues & Cache:** Laravel Database Queue Driver

---

## 3. Quick Start Guide

### Step 1: Ensure Apache & MySQL are Running
Start Apache and MySQL from the XAMPP Control Panel.

### Step 2: Configure Environment
Copy `.env.example` to `.env` (already pre-configured for local XAMPP MySQL):
```powershell
Copy-Item .env.example .env
php artisan key:generate
```

### Step 3: Run Migrations & Seeders
```powershell
php artisan migrate --force
php artisan db:seed --force
```

### Step 4: Start the Local Development Server
```powershell
php artisan serve
```
Open **`http://127.0.0.1:8000`** in your browser.

---

## 4. Test Accounts

| Role | Email | Password | Access Route |
|---|---|---|---|
| **System Admin** | `admin@ecotrace.test` | `password` | `/admin/dashboard` |
| **Collection Partner (Seller)** | `partner@ecotrace.test` | `password` | `/seller/dashboard` |
| **E-Waste Customer** | `customer@ecotrace.test` | `password` | `/customer/dashboard` |

---

## 5. Automated Tests

Run the test suite:
```powershell
php artisan test
```

---

## 6. Project Documentation Index

All architectural guidelines and implementation specifications are organized in the `docs/` and `EWaste_Management_System_Documentation/` directories:

- [docs/TECH_STACK.md](docs/TECH_STACK.md) — Selected versions and architectural choices.
- [docs/PROJECT_STRUCTURE.md](docs/PROJECT_STRUCTURE.md) — Directory layout and namespace mapping.
- [docs/SETUP_GUIDE.md](docs/SETUP_GUIDE.md) — Step-by-step local development setup.
- [docs/USER_ROLES_AND_PERMISSIONS.md](docs/USER_ROLES_AND_PERMISSIONS.md) — Role specifications and access matrices.
- [docs/DATABASE_SETUP.md](docs/DATABASE_SETUP.md) — Schema design and migration commands.
- [docs/TAILWIND_WITHOUT_NODE.md](docs/TAILWIND_WITHOUT_NODE.md) — Standalone Tailwind CLI usage.
- [docs/REALTIME_AND_EMAIL_SETUP.md](docs/REALTIME_AND_EMAIL_SETUP.md) — Queues, WebSockets, and email setup.
- [docs/IMPLEMENTATION_STATUS.md](docs/IMPLEMENTATION_STATUS.md) — Completed milestones and next phases.
