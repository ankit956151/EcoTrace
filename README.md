# EcoTrace — E-Waste Management & Traceability System

EcoTrace is a full-stack **E-Waste Management & Traceability Platform** built with **Laravel 12** and **Tailwind CSS**. It connects e-waste generators (customers), verified collection partners (sellers), and administrators with end-to-end pickup scheduling, chain-of-custody tracking, recycling outcome certificates, OpenAPI documentation, and an AI sustainability assistant.

---

## Screenshots

### Home Page
![EcoTrace Home Page](docs/screenshots/home.png)

### Services Overview
![EcoTrace Services](docs/screenshots/services.png)

### Split-Screen Authentication
![EcoTrace Login](docs/screenshots/login.png)

### Interactive API Documentation
![EcoTrace API Docs](docs/screenshots/api-docs.png)

---

## Key Features

### Public Website & AI Assistant
- **Informational Portal**: Home (`/`), About (`/about`), Services (`/services`), How It Works (`/how-it-works`), Blog (`/blog`), Gallery (`/gallery`), FAQ (`/faq`), and Contact (`/contact`).
- **AI Sustainability Chatbot**: Interactive assistant (`/chatbot/ask`, `/chatbot/history`, `/chatbot/clear`) powered by NVIDIA's OpenAI-compatible API with lead capture.
- **API Documentation**: Built-in OpenAPI spec and interactive docs at `/api-docs` and `/api-docs/openapi.json`.

### Customer Portal (`/customer/*`)
- **Pickup Requests**: Create, view, and live-track e-waste pickup requests (`/customer/requests/create`, `/customer/requests/{id}/track`).
- **Recycling History & Certificates**: View completed recycling history and download/print verified recycling certificates (`/customer/history/{id}/certificate`).
- **Account Management**: Notifications and profile settings.

### Collection Partner / Seller Portal (`/seller/*`)
- **Assigned Pickups**: Manage assigned collection requests and operational schedules (`/seller/requests`, `/seller/schedule`, `/seller/history`).
- **Compliance Documents**: Upload and manage partner compliance records (`/seller/documents`).

### Admin Control Panel (`/admin/*`)
- **Operations & Dispatch**: Approve, reject, and assign e-waste pickup requests (`/admin/requests`, `/admin/assignments`).
- **Partner Verification**: Review partner compliance documents and approve/reject partner accounts (`/admin/verifications`).
- **Chain-of-Custody & Outcomes**: Track collection custody (`/admin/tracking`) and record recycling outcomes (`/admin/outcomes`).
- **Lead & Content Management**: Manage chatbot leads (`/admin/leads`), gallery items (`/admin/gallery`), and blog articles (`/admin/blog`).
- **Analytics & Exports**: Reports dashboard with CSV export (`/admin/reports`, `/admin/reports/export-csv`).

---

## Tech Stack

- **Backend**: PHP `^8.2`, Laravel Framework `^12.0`
- **Frontend**: Blade Templates, Tailwind CSS (standalone CLI via `composer tailwind:build`)
- **Database**: MySQL (configured in `.env.example` as `ewaste_management_system`)
- **AI Integration**: NVIDIA Integrate API (`NVIDIA_API_KEY`, `NVIDIA_BASE_URL`, `NVIDIA_MODEL`)
- **Testing**: PHPUnit `^11.5` (`php artisan test`)

---

## Local Setup

1. **Clone the repository**
   ```bash
   git clone https://github.com/ankit956151/EcoTrace.git
   cd EcoTrace
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Configure environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Update database credentials (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`) and optional `NVIDIA_API_KEY` / `NVIDIA_MODEL` in `.env`.

4. **Run migrations**
   ```bash
   php artisan migrate
   ```

5. **Build CSS & start the server**
   ```bash
   composer tailwind:build
   php artisan serve
   ```
   Open `http://127.0.0.1:8000` in your browser.

---

## Running Tests

```bash
php artisan test
```

---

## Security Note

- `.env` is excluded via `.gitignore` and never committed; only `.env.example` is tracked.
- All public resource routes validate UUID `{id}` parameters rather than exposing sequential numeric IDs.
