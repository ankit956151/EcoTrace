# 13 — Technology Guide for Students

This guide explains the proposed stack in simple language and how the pieces work together.

## 1. PHP

PHP is the programming language used to implement server-side behavior. It receives a request from the browser, runs validation and business rules, reads/writes data and returns a page or JSON response.

**In this project:** PHP powers login, pickup requests, partner review, assignment rules, reports and API endpoints.

## 2. Laravel

Laravel is a PHP framework. It gives the project structured routes, controllers, validation, database migrations, authentication support, authorization policies, mail, queues, scheduling and testing tools.

**In this project:** keep controllers relatively small; put important workflow rules in well-named services/actions and use policies for permissions.

## 3. HTML, CSS, Bootstrap and JavaScript

- **HTML** defines page structure and form fields.
- **CSS** controls layout, spacing, colors and responsive behavior.
- **Bootstrap** provides a responsive grid and reusable UI components.
- **JavaScript** adds client-side interactions such as step forms, confirmation dialogs and small live UI updates.

Browser validation helps the user, but the server must always validate again because browser input can be modified.

## 4. Laravel Blade

Blade is Laravel's server-rendered template system. It lets the application reuse navigation, layouts, forms and partial views while keeping the UI in the same application.

**In this project:** use a shared layout for the header/sidebar, separate dashboards by role and reusable form/error components.

## 5. MySQL and SQL

MySQL is a relational database. SQL queries insert, retrieve, update and aggregate data. Tables are connected using primary and foreign keys. Transactions help ensure related changes succeed or fail together.

**In this project:** a request header, its items, initial status history and outbox event should be saved atomically. Never store important business records only in the browser or Redis cache.

## 6. Redis and Laravel Queues

Redis is a fast in-memory data service. Laravel Queues can use it to hold jobs that workers process later, such as sending email or generating reports.

**Simple example:** when a pickup request is saved, the server queues a confirmation email rather than waiting for the email provider before returning success.

Redis is not the permanent source of truth for e-waste requests; MySQL is.

## 7. Email with Laravel Mail/Notifications

Laravel can create email notifications and send them using SMTP or a mail provider API. In local development, a mail catcher such as Mailpit can show outgoing messages without sending them to real people.

**In this project:** account verification, request confirmation, assignment notice, pickup scheduling and outcome updates.

## 8. WebSockets with Reverb and Echo

HTTP usually follows a request/response pattern. WebSockets keep a connection open so the server can push permitted updates to a browser when something changes.

- **Laravel Reverb** provides the WebSocket server.
- **Laravel Echo** helps browser code subscribe to events.
- **Private channel authorization** ensures a user only receives updates they are allowed to see.

A disconnected browser can miss events. It must fetch the canonical current record again after reconnecting.

## 9. Laravel Storage and evidence files

Laravel's storage abstraction manages files locally or with a compatible object-storage service. Partner documents, pickup photos and processing evidence should be stored privately. Store file metadata and a private storage key in MySQL; do not create public URLs by default.

## 10. APIs

A REST API defines how a browser or other client requests data and actions from the backend. For example, `POST /api/v1/requests` could submit a pickup request and `GET /api/v1/requests/{id}` could retrieve a request that the current user is allowed to see.

Every route requires input validation, authorization, consistent error responses and tests.

## 11. Git and GitHub

Git records project history. GitHub or another remote repository stores a shared copy and can run automated checks. Use feature branches if useful, meaningful commit messages and `.gitignore` rules for secrets/build artifacts.

Never commit passwords, application keys, real user data or private partner documents.

## 12. Testing

- **Unit tests:** test small rules such as whether a partner qualifies for a category.
- **Feature/API tests:** exercise routes and permissions.
- **Integration tests:** test database constraints, queues and file access.
- **Concurrency tests:** test two assignment attempts happening at nearly the same time.
- **Load tests:** measure latency/error behavior at a defined request volume.

PHPUnit or Pest can support Laravel tests. k6 can drive HTTP load tests. Record the environment and actual results.

## 13. Production hosting

- **Linux:** operating system running the app.
- **Nginx:** web server/reverse proxy.
- **PHP-FPM:** PHP process manager for web requests.
- **Supervisor/systemd:** keeps queue workers and Reverb running.
- **HTTPS/WSS:** encrypt browser connections.

Use official documentation for exact installation commands based on the selected versions.

## 14. How one request moves through the stack

1. User fills a Blade form in the browser.
2. Browser sends an HTTPS request to Laravel.
3. Laravel authenticates the user, validates input and checks permission.
4. Laravel writes the request, items, history and outbox event in a MySQL transaction.
5. Laravel returns a success response with a reference.
6. A queue worker sends confirmation email and the WebSocket event.
7. Authorized dashboards update; on reconnect, they fetch the current record from Laravel/MySQL.

## 15. Keep the first version simple

Do not introduce microservices, Kubernetes, blockchain, AI classification or a separate frontend framework unless the requirement is clear and approved. A reliable, well-tested Laravel application is a stronger project than a complex architecture that cannot be completed or measured.
