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
            colors: {
                institutional: {
                    primary: '#1e3a8a',
                    'primary-hover': '#1e40af',
                    secondary: '#f1f5f9',
                    surface: '#ffffff',
                    border: '#e2e8f0',
                    'text-primary': '#0f172a',
                    'text-secondary': '#475569',
                    success: '#166534',
                    warning: '#ca8a04',
                    danger: '#dc2626',
                },
            },
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
            },
            backdropBlur: {
                xs: '2px',
                sm: '4px',
                md: '8px',
                lg: '12px',
                xl: '16px',
                '2xl': '24px',
                '3xl': '32px',
            },
            backgroundImage: {
                'glass-gradient': 'linear-gradient(135deg, rgba(255,255,255,0.7) 0%, rgba(255,255,255,0.4) 100%)',
                'institutional-gradient': 'linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%)',
            },
        },
    },

    plugins: [forms],
};
