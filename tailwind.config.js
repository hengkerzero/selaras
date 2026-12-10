import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        // Scan kelas Tailwind yang dikembalikan secara dinamis oleh SelarasFormatter
        './app/Support/**/*.php',
        './app/View/**/*.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', 'Figtree', ...defaultTheme.fontFamily.sans],
            },
            // Palet terbatas Smart Governance SELARAS (anti_slop.md: rasio 60-30-10)
            colors: {
                selaras: {
                    paper: '#F7F9FB',
                    surface: '#FFFFFF',
                    border: '#E2E8F0',
                    navy: '#142B4F',
                    'navy-dark': '#0F223F',
                    'navy-light': '#1E3A5F',
                    slate: '#334155',
                    teal: '#0F766E',
                    'teal-dark': '#115E59',
                },
            },
            boxShadow: {
                xs: '0 1px 2px 0 rgba(20, 43, 79, 0.05)',
                sm: '0 1px 3px 0 rgba(20, 43, 79, 0.08), 0 1px 2px -1px rgba(20, 43, 79, 0.04)',
            },
        },
    },

    plugins: [forms],
};
