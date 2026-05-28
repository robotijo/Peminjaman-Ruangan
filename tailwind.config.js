import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans:  ['Inter', ...defaultTheme.fontFamily.sans],
                inter: ['Inter', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                primary: {
                    DEFAULT: '#1a56db',
                    hover:   '#1e40af',
                    light:   '#dbeafe',
                    text:    '#1e3a8a',
                },
                surface: '#ffffff',
                bg: {
                    DEFAULT:   '#f8fafc',
                    secondary: '#f1f5f9',
                },
                border: {
                    DEFAULT: '#e2e8f0',
                    focus:   '#93c5fd',
                },
                'text-primary':   '#0f172a',
                'text-secondary': '#475569',
                'text-muted':     '#94a3b8',
                status: {
                    success:       '#15803d',
                    'success-bg':  '#dcfce7',
                    warning:       '#92400e',
                    'warning-bg':  '#fef3c7',
                    danger:        '#b91c1c',
                    'danger-bg':   '#fee2e2',
                    info:          '#1e40af',
                    'info-bg':     '#dbeafe',
                    ongoing:       '#1d4ed8',
                    'ongoing-bg':  '#eff6ff',
                },
            },
            borderRadius: {
                DEFAULT: '8px',
                lg:  '8px',
                xl:  '12px',
                '2xl': '16px',
            },
            fontSize: {
                '2xs': ['10px', { lineHeight: '1.5' }],
                xs:    ['11px', { lineHeight: '1.5' }],
                sm:    ['13px', { lineHeight: '1.6' }],
                base:  ['14px', { lineHeight: '1.6' }],
                lg:    ['16px', { lineHeight: '1.5' }],
                xl:    ['18px', { lineHeight: '1.4' }],
                '2xl': ['22px', { lineHeight: '1.3' }],
            },
        },
    },

    plugins: [forms],
};
