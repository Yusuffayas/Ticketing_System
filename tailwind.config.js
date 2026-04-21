import defaultTheme from 'tailwindcss/defaultTheme';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './app/Modules/**/resources/views/**/*.blade.php',
    ],
    theme: {
        extend: {
            colors: {
                // ServiceNow Polaris Color Tokens
                'sn-primary':    '#0057D9',
                'sn-primary-hover': '#004BB5',
                'sn-accent-light': '#E8F0FE',
                'sn-nav-header': '#1B2A32',
                'sn-sidebar':   '#293E40',
                'sn-sidebar-active': '#0057D9',
                'sn-sidebar-hover': 'rgba(255,255,255,0.08)',
                'sn-bg-primary':   '#FFFFFF',
                'sn-bg-secondary': '#F2F4F7',
                'sn-text-primary':   '#1C1C1E',
                'sn-text-secondary': '#4A5568',
                'sn-text-on-dark':   '#FFFFFF',
                'sn-border':   '#D1D5DB',
                'sn-success':  '#2E7D32',
                'sn-success-bg': '#E8F5E9',
                'sn-warning':  '#F57C00',
                'sn-warning-bg': '#FFF3E0',
                'sn-error':    '#C62828',
                'sn-error-bg': '#FFEBEE',
                'sn-sla-breached': '#D32F2F',
                'sn-sla-risk':    '#F57C00',
                'sn-sla-healthy': '#388E3C',
            },
            fontFamily: {
                sans: ['"Source Sans Pro"', '"Segoe UI"', 'system-ui', 'sans-serif', ...defaultTheme.fontFamily.sans],
            },
            fontSize: {
                'sn-h1':   ['20px', { lineHeight: '28px', fontWeight: '600', letterSpacing: '0.01em' }],
                'sn-h2':   ['16px', { lineHeight: '24px', fontWeight: '600', letterSpacing: '0.01em' }],
                'sn-body': ['14px', { lineHeight: '20px', fontWeight: '400', letterSpacing: '0.01em' }],
                'sn-meta': ['12px', { lineHeight: '16px', fontWeight: '400', letterSpacing: '0.01em' }],
            },
            spacing: {
                'sidebar': '240px',
                'header': '48px',
            },
            boxShadow: {
                'sn-card': '0 1px 3px 0 rgba(0, 0, 0, 0.08), 0 1px 2px 0 rgba(0, 0, 0, 0.04)',
                'sn-card-hover': '0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06)',
                'sn-dropdown': '0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05)',
            },
            borderRadius: {
                'sn': '8px',
            },
            animation: {
                'fade-in': 'fadeIn 0.3s ease-in-out',
                'slide-in': 'slideIn 0.3s ease-out',
                'pulse-slow': 'pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite',
            },
            keyframes: {
                fadeIn: {
                    '0%': { opacity: '0' },
                    '100%': { opacity: '1' },
                },
                slideIn: {
                    '0%': { transform: 'translateX(-10px)', opacity: '0' },
                    '100%': { transform: 'translateX(0)', opacity: '1' },
                },
            },
        },
    },
    plugins: [
        require('@tailwindcss/forms'),
    ],
};
