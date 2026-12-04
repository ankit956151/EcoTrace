/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./app/Http/Controllers/**/*.php",
    "./public/js/**/*.js",
  ],
  theme: {
    extend: {
      colors: {
        brand: {
          50: '#F0FDF4',
          100: '#DCFCE7',
          200: '#BBF7D0',
          300: '#86EFAC',
          400: '#4ADE80',
          500: '#22C55E',
          600: '#16A34A',
          700: '#15803D', // Emerald Green #15803D
          800: '#166534', // Forest Green #166534
          900: '#064E3B', // Deep Green
          950: '#022C22',
          forest: '#166534',
          emerald: '#15803D',
          lime: '#A3E635',
        },
        eco: {
          bg: '#F8FAF7',
          surface: '#FFFFFF',
          text: '#17231C',
          muted: '#647067',
          border: '#E2EAE3',
          forest: '#166534',
          emerald: '#15803D',
          lime: '#A3E635',
          warning: '#F59E0B',
          danger: '#DC2626',
          info: '#2563EB',
        },
      },
      fontFamily: {
        sans: ['Inter', 'system-ui', '-apple-system', 'BlinkMacSystemFont', 'Segoe UI', 'Roboto', 'sans-serif'],
        heading: ['Plus Jakarta Sans', 'Inter', 'system-ui', 'sans-serif'],
        mono: ['JetBrains Mono', 'ui-monospace', 'SFMono-Regular', 'Menlo', 'Monaco', 'Consolas', 'monospace'],
      },
    },
  },
  plugins: [],
}
