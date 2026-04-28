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
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                'mb-red': '#DC2626',
                'mb-red-dark': '#B91C1C',
                'mb-yellow': '#FACC15',
                'mb-yellow-dark': '#EAB308',
                'mb-green': '#10B981',
                'mb-green-dark': '#059669',
                'mb-blue': '#3B82F6',
                'mb-blue-dark': '#2563EB',
                'mb-purple': '#8B5CF6',
                'mb-purple-dark': '#7C3AED',
            }
        },
    },

    plugins: [forms],
};
