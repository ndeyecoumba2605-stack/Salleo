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
                sans: ['"Plus Jakarta Sans"', 'Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                // Identité SALLEO (reprise du rapport : bleu nuit, bleu, cyan)
                brand: {
                    50: '#eef6fd', 100: '#d9ebfa', 200: '#b7d9f4', 300: '#86c0ec',
                    400: '#4fa1df', 500: '#2a85cc', 600: '#1769aa', 700: '#135488',
                    800: '#124670', 900: '#10385a',
                },
                navy: { 700: '#1d3f6b', 800: '#142d4e', 900: '#0d1f38', 950: '#091628' },
                accent: { 50: '#e8f9fc', 100: '#c5f0f7', 400: '#4cc3d8', 500: '#25a9c2', 600: '#1b8ea6' },
            },
            boxShadow: {
                card: '0 1px 2px rgba(16,42,74,.04), 0 8px 24px rgba(16,42,74,.05)',
                pop: '0 12px 40px rgba(16,42,74,.18)',
            },
        },
    },

    plugins: [forms],
};
