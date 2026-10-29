# 03 — Setup Guide & Local Development

## 1. Prerequisites
- **OS**: Windows 10/11 x64
- **Web Server**: Apache via XAMPP (`C:\xampp\apache`)
- **PHP**: PHP 8.2+ with `pdo_mysql`, `curl`, `mbstring`, `fileinfo`, `gd`, `openssl` enabled (`C:\xampp\php\php.exe`)
- **Database Engine**: MySQL / MariaDB via XAMPP (`C:\xampp\mysql`)
- **Package Manager**: Composer 2.x

## 2. Quick Start Commands

### A. Start Database & Web Server
Start **Apache** and **MySQL** modules from the XAMPP Control Panel.

### B. Environment Configuration
Verify that `.env` has the correct database credentials:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ewaste_management_system
DB_USERNAME=root
DB_PASSWORD=
```

### C. Run Migrations & Seed Sample Data
Execute the following commands in PowerShell from the project root:
```powershell
php artisan migrate --force
php artisan db:seed --force
```

### D. Start Local Development Server
```powershell
php artisan serve
```
The application will be accessible at: **`http://127.0.0.1:8000`**

## 3. Demo Credentials

| Role | Email | Password | Landing View |
|---|---|---|---|
| **Admin** | `admin@ecotrace.test` | `password` | `/admin/dashboard` |
| **Seller / Partner** | `partner@ecotrace.test` | `password` | `/seller/dashboard` |
| **Customer** | `customer@ecotrace.test` | `password` | `/customer/dashboard` |

## 4. Rebuilding Tailwind CSS (Zero Node.js)
```powershell
.\bin\tailwindcss.exe -i ./resources/css/app.css -o ./public/css/app.css --minify
```
To run in watch mode during development:
```powershell
.\bin\tailwindcss.exe -i ./resources/css/app.css -o ./public/css/app.css --watch
```

## 5. Running Automated Tests
```powershell
php artisan test
```
