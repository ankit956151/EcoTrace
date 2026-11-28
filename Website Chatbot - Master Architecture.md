
EcoTrace Website Chatbot - Master Architecture File
This file describes the complete flow, architecture, and configuration of the support chatbot for the EcoTrace website (Laravel 12, Blade, Tailwind CSS, MySQL). It is written to match the existing EcoTrace codebase described in ECOTRACE_CLOUD_MASTER.md. Read both files fully before writing any code. Do not break any existing feature, route, or test (69 tests must keep passing).

1. Project Goal
   Build a customer support chatbot for EcoTrace, the e-waste collection, chain-of-custody traceability and certified recycling platform. The chatbot sits in the bottom right corner of every public page. Visitors can ask what EcoTrace does, which e-waste categories are accepted, how pickup works, how certificates are issued, and how to register as a customer or collection partner. The chatbot answers using ONLY the verified content in the knowledge file built from the EcoTrace public pages, and points visitors to the right page (for example /services, /how-it-works, /faq, /contact, /register).
2. Model and API Details
   • Model provider: NVIDIA free API (NVIDIA NIM / build.nvidia.com).
   • Recommended model: a small NVIDIA Nemotron instruct model (Nano or Lightning size). It is fast, follows instructions well, and is enough for answering from website content.
   • Backup model: meta/llama-3.2-11b-vision-instruct or another model marked "Free Endpoint" on build.nvidia.com.
   • The API follows the OpenAI-compatible chat completions format.
   • Base URL: https://integrate.api.nvidia.com/v1
   • Endpoint: /chat/completions
   • Authentication: Bearer token using the NVIDIA API key.
   • Model name must be read from the .env file (NVIDIA_MODEL). Never hardcode it, because free model names change often.
   • No OpenAI, Claude, or any other paid API is used. Only the NVIDIA free API.
3. Tech Stack
   • Backend: Laravel 12 on PHP 8.2+. Use a controller, a route, a service class, and the Laravel HTTP client (Http facade) to call the NVIDIA API.
   • Frontend: Blade templates, Tailwind CSS, and vanilla JavaScript. No Node.js, Vite, or JavaScript framework is used in this project.
   • Tailwind build: the project uses the standalone Windows CLI. After adding the chatbot markup, rebuild with: .\bin\tailwindcss.exe -i resources/css/app.css -o public/css/app.css --minify (or composer run tailwind:build). Never suggest npm or Vite.
   • Widget logic: small vanilla JavaScript using fetch(), kept inside the Blade component or as public/js/chatbot.js.
   • Knowledge storage: one text file at storage/app/chatbot/website_knowledge.txt, read with the Storage facade.
   • Configuration: Laravel .env file and config/services.php. Read values with config(), never env() directly in controllers.
   • Database: MySQL/MariaDB via XAMPP is already used by EcoTrace. The chatbot needs no new tables in version one.
   • Local environment: XAMPP on Windows. Tests run with php artisan test.
4. Complete Flow
5. The visitor opens any public EcoTrace page and sees a chat bubble in the bottom right corner.
6. The visitor clicks the bubble, the chat window opens, and the visitor types a question.
7. The JavaScript widget sends the question with fetch() as a POST request (JSON, with the CSRF token from the page meta tag) to the Laravel route POST /chatbot/ask.
8. ChatbotController validates the message (required, string, max 500 characters) and passes it to ChatbotService.
9. ChatbotService loads storage/app/chatbot/website_knowledge.txt.
10. The service selects the most relevant knowledge sections for the question by keyword matching. If the file is small, it sends all of it.
11. The service builds the request: a strict system prompt, the selected knowledge, and the visitor's question.
12. The service calls the NVIDIA API using the Laravel Http client with withToken().
13. The NVIDIA model writes an answer using only the provided knowledge.
14. The controller returns JSON with a reply field, and the widget shows it inside the chat window.
    Flow in one line: Visitor -> Tailwind widget (vanilla JS) -> POST /chatbot/ask -> ChatbotController -> ChatbotService -> website_knowledge.txt -> NVIDIA API -> ChatbotService -> ChatbotController -> Widget -> Visitor.
    Important: the browser NEVER calls the NVIDIA API directly. Only the backend does. This keeps the API key safe.
15. Folder Structure
    • routes/web.php - add POST /chatbot/ask with the throttle:20,1 middleware. Place it with the public routes, outside the auth and role groups.
    • app/Http/Controllers/ChatbotController.php - validates the message and returns JSON with graceful error handling.
    • app/Services/ChatbotService.php - loads knowledge, selects relevant sections, calls the NVIDIA API.
    • config/services.php - add an nvidia section (api_key, base_url, model, max_tokens, temperature).
    • storage/app/chatbot/website_knowledge.txt - the ONE knowledge document file with all website information (Antigravity must create this file, see section 8).
    • resources/views/components/chatbot.blade.php - the floating bubble and chat drawer using Tailwind classes, plus the vanilla JavaScript.
    • resources/views/layouts/public.blade.php - include  once, so it appears on all public pages. Note: EcoTrace has no layouts/app.blade.php. It uses base.blade.php and public.blade.php.
    • .env and .env.example - add the NVIDIA settings (the .env.example gets empty placeholder values only).
    • tests/Feature/ChatbotTest.php - feature tests for the route (validation, throttle, fallback on API failure). Use Http::fake() so no real NVIDIA call is made.
16. Environment Configuration (.env)
    • NVIDIA_API_KEY = the user's NVIDIA API key
    • NVIDIA_BASE_URL = https://integrate.api.nvidia.com/v1
    • NVIDIA_MODEL = the chosen model name (a Nemotron instruct model marked Free Endpoint)
    • NVIDIA_MAX_TOKENS = around 500
    • NVIDIA_TEMPERATURE = around 0.2 (low, to keep answers factual)
    • These values are mapped in config/services.php and read with config('services.nvidia.api_key') and so on.
17. System Prompt Rules for the Model
    Use a system prompt that tells the model:
    • You are the official assistant of this website.
    • Answer ONLY from the provided website information.
    • If the answer is not in the provided information, say you do not have that information and suggest contacting the team through the contact page.
    • Never invent services, prices, or details.
    • Keep answers short, simple, and friendly, in easy English.
    • When useful, mention which page of the website has more details.
18. Knowledge Base Rules
    • Antigravity must CREATE one document file named website_knowledge.txt at storage/app/chatbot/website_knowledge.txt. Do not wait for the user to provide it.
    • Build it from the real EcoTrace content. Sources: the public Blade pages (/, /about, /services, /how-it-works, /gallery, /blog, /faq, /contact, /privacy, /terms), and the seeded content in HomepageContentSeeder (services, how-it-works steps, FAQs, testimonials), EwasteCategorySeeder (accepted e-waste categories) and BlogArticleSeeder (articles).
    • Also include the business flow in plain words: Customer request, Admin review and approval, Admin assigns a verified partner, Partner doorstep pickup, Custody handover and processing outcome, Official recycling certificate.
    • Also include short role guides: what a customer can do, what a collection partner (seller) can do, and how to register for each. Do NOT include admin-only features, internal routes, API tokens, demo user emails, or passwords.
    • Structure the file in clear topic sections. Each section starts with a line like "## Topic Title", then a line "Page: /page-url", then the plain text of that topic. Keep each section short and focused on one topic.
    • ChatbotService reads this file on every question, picks the relevant sections by keyword matching, and sends them to the NVIDIA model. If the file is small, send the whole file.
    • Only real information from the website goes in this file. Never invent services, prices, or details.
    • When the website content changes later, only this one file needs to be updated.
    • A .txt format is used because PHP reads it directly.
19. Frontend Widget Requirements
    • Built as a Blade component with HTML and Tailwind CSS utility classes only, matching the EcoTrace look: dark green #06130D header tone, clean white card, rounded pill style, and the Inter and Manrope fonts already loaded in base.blade.php.
    • Floating round bubble fixed in the bottom right corner.
    • Click opens a clean chat window with header (EcoTrace Assistant), message area, input box, and send button.
    • Show a welcome message and three suggested questions, for example: What does EcoTrace do? Which e-waste do you accept? How do I get a recycling certificate?
    • Show a typing indicator while waiting for the answer.
    • Responsive on mobile and desktop using Tailwind responsive classes. The bubble must not cover the mobile menu drawer or the toast container.
    • Included once in layouts/public.blade.php. It must NOT appear on login, register, or the customer, seller, and admin dashboards in version one.
20. Security Requirements
    • The NVIDIA API key stays only in the Laravel .env file and is never sent to the browser. Never commit .env.
    • Protect the route with the Laravel CSRF token and validate the message (required, string, max 500 characters).
    • Rate limit the route with throttle:20,1, in line with the existing RateLimiter usage in EcoTrace.
    • Keep the knowledge file in storage/app/chatbot, which is not publicly accessible.
    • The knowledge file must never contain private data: no user records, API tokens, demo credentials, or admin-only details.
    • Handle API errors gracefully with try/catch and return a polite fallback message that points to /contact.
    • Escape all output in the widget (use textContent, never innerHTML) to prevent script injection.
    • Follow the existing EcoTrace security standards: no sequential IDs exposed, no change to the role middleware.
21. Out of Scope for Version One
    • User login, payments, or order taking.
    • Voice input.
    • Saving long chat history.
22. Done Criteria
    • The bubble appears in the bottom right corner of every public EcoTrace page, and not on login, register, or dashboards.
    • Asking about services, accepted e-waste, pickup steps, or certificates returns correct answers from the EcoTrace content.
    • Asking something not in the content returns a polite "I do not have that information" reply that points to /contact.
    • The NVIDIA API key is never visible in the browser.
    • Works on both mobile and desktop.
    • Tailwind CSS is rebuilt with the standalone CLI, php artisan view:cache passes, and php artisan test still passes with the new chatbot tests added.
