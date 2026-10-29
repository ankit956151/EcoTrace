# 06 — Tailwind CSS Without Node.js (Standalone CLI Setup)

## 1. Zero Node.js Requirement

This project explicitly complies with the strict architectural constraint:
**Zero Node.js, zero npm, zero Vite, zero frontend build-chain runtime.**

The Tailwind CSS toolchain runs via the **official standalone Tailwind CLI executable**, a single self-contained binary packaged with its own bundled compilation engine.

## 2. Binary Source & Location

- **Source**: Official Tailwind Labs GitHub Releases (`https://github.com/tailwindlabs/tailwindcss/releases`)
- **Pinned Version**: `v3.4.17` Standalone Windows x64 binary
- **Local Path**: `bin/tailwindcss.exe`

## 3. Configuration & Template Scanning

Configuration is managed via `tailwind.config.js`:
```javascript
module.exports = {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./app/Http/Controllers/**/*.php",
  ],
  theme: {
    extend: {
      colors: {
        brand: {
          50: '#f0fdf4',
          500: '#22c55e',
          600: '#16a34a',
          700: '#15803d',
        },
      },
    },
  },
  plugins: [],
}
```

Source CSS directives are maintained in: `resources/css/app.css`

## 4. Rebuild & Watch Commands

### Compile for Production (Minified)
```powershell
.\bin\tailwindcss.exe -i ./resources/css/app.css -o ./public/css/app.css --minify
```

### Watch Mode (Development Live-Compile)
```powershell
.\bin\tailwindcss.exe -i ./resources/css/app.css -o ./public/css/app.css --watch
```

## 5. Asset Loading in Blade

Stylesheets are resolved through Laravel's standard `asset()` helper in `resources/views/layouts/base.blade.php`:
```blade
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
```
No Vite tags (`@vite`) or npm build steps are required.
