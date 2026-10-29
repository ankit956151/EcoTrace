/**
 * EcoTrace E-Waste Management System - Vanilla JS Client Application
 * Zero node / bundler requirement.
 */

window.EcoTrace = {
    // CSRF Token helper for Fetch API
    csrfToken: function () {
        const meta = document.querySelector('meta[name="csrf-token"]');
        return meta ? meta.getAttribute('content') : '';
    },

    // Standard JSON fetch wrapper with error handling & CSRF
    fetchJson: async function (url, options = {}) {
        const defaultHeaders = {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': this.csrfToken(),
        };

        options.headers = { ...defaultHeaders, ...(options.headers || {}) };

        try {
            const response = await fetch(url, options);
            const data = await response.json();
            if (!response.ok) {
                throw new Error(data.message || 'Server error occurred');
            }
            return data;
        } catch (error) {
            console.error('Fetch error:', error);
            throw error;
        }
    },

    // Lightweight toast notification system
    toast: function (message, type = 'info') {
        const container = document.getElementById('toast-container');
        if (!container) return;

        const toast = document.createElement('div');
        const bgColors = {
            success: 'bg-emerald-600 text-white',
            error: 'bg-rose-600 text-white',
            warning: 'bg-amber-600 text-white',
            info: 'bg-slate-800 text-white'
        };

        toast.className = `p-4 rounded-lg shadow-lg flex items-center justify-between space-x-3 transition-all duration-300 transform translate-y-2 opacity-0 ${bgColors[type] || bgColors.info}`;
        toast.innerHTML = `
            <span class="text-sm font-medium">${message}</span>
            <button onclick="this.parentElement.remove()" class="text-white hover:opacity-75 focus:outline-none">&times;</button>
        `;

        container.appendChild(toast);
        requestAnimationFrame(() => {
            toast.classList.remove('translate-y-2', 'opacity-0');
        });

        setTimeout(() => {
            toast.classList.add('opacity-0', 'translate-y-2');
            setTimeout(() => toast.remove(), 300);
        }, 4000);
    }
};

document.addEventListener('DOMContentLoaded', function () {
    // Mobile menu toggle
    const toggleBtn = document.getElementById('mobile-menu-toggle');
    const mobileMenu = document.getElementById('mobile-menu');
    if (toggleBtn && mobileMenu) {
        toggleBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    }

    // Auto-dismiss alerts
    document.querySelectorAll('[data-dismiss="alert"]').forEach(btn => {
        btn.addEventListener('click', () => {
            const alert = btn.closest('.alert-box');
            if (alert) alert.remove();
        });
    });
});
