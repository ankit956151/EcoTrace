# 05 — Database Setup & Migration Architecture

## 1. Engine & Configuration

- **Database Engine**: MariaDB 10.4.32 / MySQL 8.x compatible with InnoDB.
- **Character Set**: `utf8mb4`
- **Collation**: `utf8mb4_unicode_ci`
- **Database Name**: `ewaste_management_system`

## 2. Migration Execution Order

Migrations are ordered strictly by dependency graph:

1. `0001_01_01_000000_create_users_table.php`:
   - `users`: Includes `role` (`admin`, `seller`, `customer`), `status`, `phone`, `address`, `city`, `postal_code`.
   - `password_reset_tokens`
   - `sessions`
2. `0001_01_01_000001_create_cache_table.php`:
   - `cache`, `cache_locks`
3. `0001_01_01_000002_create_jobs_table.php`:
   - `jobs`, `job_batches`, `failed_jobs`
4. `2026_10_29_000001_create_organizations_and_partners_tables.php`:
   - `organizations`: Profiles for businesses, households, or partner companies.
   - `partner_profiles`: Registration data, partner types, service coverage areas, and verification state.
   - `partner_documents`: Private files, licenses, expiration dates, review outcomes.
5. `2026_10_29_000002_create_ewaste_requests_and_items_tables.php`:
   - `ewaste_categories`: Device classes (Computers, Phones, Batteries, Appliances).
   - `pickup_requests`: Reference number (`REQ-YYYYMMDD-XXXXX`), pickup coordinates, preferred slot, `current_status`.
   - `pickup_request_items`: Category mapping, quantities, condition grades.
6. `2026_10_29_000003_create_assignments_and_events_tables.php`:
   - `assignments`: Partner assignment offers, acceptances, rejections.
   - `pickup_events`: Actual collection logs, weights, quantities collected, signatures.
   - `custody_transfers`: Multi-stage partner handovers.
   - `processing_outcomes`: Refurbishment, material recovery, scrap weights, destruction certificates.
   - `evidence_files`: Secure metadata linking storage keys with requests and access levels.
   - `request_status_histories`: Append-only transition audit log.
   - `audit_logs`: Security and operational audit log with IP, agent, and payload.

## 3. Database Commands

```powershell
# Create database (if not exists)
mysql -u root -e "CREATE DATABASE IF NOT EXISTS ewaste_management_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# Execute fresh migrations
php artisan migrate --force

# Seed master categories & demo test accounts
php artisan db:seed --force

# Reset and re-seed (Dev clean slate)
php artisan migrate:fresh --seed
```
