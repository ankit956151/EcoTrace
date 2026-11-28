@echo off
echo [EcoTrace] Compiling Tailwind CSS using Standalone CLI (Zero Node.js)...
.\bin\tailwindcss.exe -i resources/css/app.css -o public/css/app.css --minify
echo [EcoTrace] Build complete! Output: public/css/app.css
