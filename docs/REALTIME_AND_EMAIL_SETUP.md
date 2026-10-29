# 07 — Real-Time WebSockets, Queues & Email Setup

## 1. Queue Architecture & Background Jobs

For local development and initial staging, queues are configured using the **database driver** to eliminate mandatory external daemon prerequisites:
```env
QUEUE_CONNECTION=database
```
The standard Laravel jobs tables (`jobs`, `job_batches`, `failed_jobs`) have been created.

To process background queue jobs:
```powershell
php artisan queue:work --tries=3 --timeout=90
```

### Optional Redis Setup
If Redis is installed as a Windows service or local container:
```env
QUEUE_CONNECTION=redis
REDIS_CLIENT=phpredis
REDIS_HOST=127.0.0.1
REDIS_PORT=6379
```

## 2. Real-Time WebSockets Architecture

### Laravel Reverb & Echo Strategy (Non-Node Browser Integration)
1. **Server**: Laravel Reverb (`php artisan reverb:start`) runs a first-party, high-performance WebSocket server directly in PHP.
2. **Client**: To adhere to the **Zero-Node** constraint, Laravel Echo and Pusher-JS are loaded in the browser either via a standalone browser bundle (`/public/js/echo.iife.js`) or official CDNs (`pusher-js` + `laravel-echo` UMD builds).
3. **Resilient HTTP Fallback**:
   - If WebSockets disconnect or fail to authenticate on restricted enterprise networks, the frontend automatically falls back to lightweight Fetch API polling (`GET /api/requests/{id}/status`) to ensure the canonical state is never lost.

## 3. Email Notification Infrastructure

Emails (account verification, assignment alerts, pickup status, recycling certificates) use standard Laravel Mailables and Notifications.

### Local Development / Testing (Log Driver)
By default, `.env` is set to:
```env
MAIL_MAILER=log
```
All outgoing emails are logged cleanly to `storage/logs/laravel.log`.

### Local SMTP Testing (Mailpit / MailHog)
When using local mail catchers:
```env
MAIL_MAILER=smtp
MAIL_HOST=127.0.0.1
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
```
