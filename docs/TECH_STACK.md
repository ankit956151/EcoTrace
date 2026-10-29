# 01 — Technology Stack & Version Architecture

## Selected Technology Stack

| Layer | Technology | Exact Version Installed / Configured | Architectural Rationale |
|---|---|---|---|
| **Operating System** | Microsoft Windows (x64) | Windows 10/11 x64 | Development platform environment |
| **Backend Runtime** | PHP | `8.2.12 (cli) ZTS VC19 x64` | Stable enterprise PHP available via XAMPP with required extensions enabled (`pdo_mysql`, `curl`, `mbstring`, `openssl`, `sodium`) |
| **Framework** | Laravel | `12.70.2` | Clean modern Laravel LTS release supporting PHP 8.2+. *(Note: Laravel 13 requires PHP ^8.3, so Laravel 12.x is the optimal compatible version for PHP 8.2.12)* |
| **Database** | MariaDB / MySQL | `10.4.32-MariaDB` (InnoDB) | Default XAMPP relational engine with full ACID transaction support, foreign key constraints, and relational indexes |
| **Frontend Styling** | Tailwind CSS (Standalone CLI) | `v3.4.17` (Standalone Win-x64 binary) | Utility-first CSS compiled **without** Node.js or npm runtime |
| **Frontend Scripting** | Vanilla JavaScript (ES6+) | Native Browser Engine | Fetch API, CSRF tokens, asynchronous request handling without bundler bloat |
| **Template Engine** | Laravel Blade | Built-in | Server-side rendering, component-driven layouts, and semantic HTML5 |
| **Testing** | PHPUnit | `11.5.57` | Automated unit & feature test suite with database verification |
| **Queues / Cache** | Database Driver (Dev) / Redis | Database driver active; Redis configured | Background email handling and async processing |
| **WebSockets** | Laravel Reverb / Echo (AJAX Fallback) | Architecture documented with HTTP status poll fallback | Live UI state sync with graceful HTTP degradation |

## Key Decisions & Constraints Enforced

1. **Zero Node.js / Zero npm Dependency**:
   - `package.json` and `vite.config.js` have been deliberately eliminated.
   - Tailwind CSS is compiled using the official standalone binary `bin/tailwindcss.exe`.
   - Stylesheet output is built directly into `public/css/app.css` and loaded through Blade `asset('css/app.css')`.
2. **Framework Compatibility**:
   - PHP 8.2.12 cannot run Laravel 13 (which requires PHP 8.3+).
   - Laravel 12.70.2 was chosen and cleanly initialized.
3. **Multi-Role RBAC**:
   - Built-in session authentication with strict server-side `EnsureRole` middleware enforcing boundaries for `admin`, `seller`, and `customer`.
