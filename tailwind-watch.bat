@echo off
echo [EcoTrace] Starting Tailwind CSS Watch Mode using Standalone CLI (Zero Node.js)...
echo Press Ctrl+C to terminate watch mode.
.\bin\tailwindcss.exe -i resources/css/app.css -o public/css/app.css --watch
