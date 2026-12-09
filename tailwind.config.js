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
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            // Palet warna resmi Smart Governance SELARAS (DESIGN.md)
            colors: {
                selaras: {
                    navy: '#0F2744',
                    'navy-dark': '#091A30',
                    'navy-light': '#1D3B63',
                    slate: '#1E3A5F',
                },
            },
        },
    },

    plugins: [forms],
};
