import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './app/Livewire/**/*.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Geist', 'Inter', ...defaultTheme.fontFamily.sans],
                mono: ['"Geist Mono"', ...defaultTheme.fontFamily.mono],
                serif: ['Newsreader', 'Georgia', ...defaultTheme.fontFamily.serif],
            },
            colors: {
                ink: {
                    50: '#FAFAFA', 100: '#F4F4F5', 200: '#E4E4E7',
                    300: '#D4D4D8', 400: '#A1A1AA', 500: '#71717A',
                    600: '#52525B', 700: '#3F3F46', 800: '#27272A',
                    900: '#18181B', 950: '#0A0A0A',
                },
                navy: { DEFAULT: '#1E3A8A', soft: '#1D4ED8' },
                teal: { DEFAULT: '#0F766E', soft: '#0D9488' },
                rust: { DEFAULT: '#9A3412', soft: '#C2410C' },
                accent: {
                    DEFAULT: '#1E3A8A',
                    soft: '#1D4ED8',
                },
                dept: {
                    hull: '#1E3A8A',
                    prp:  '#0F766E',
                    ele:  '#9A3412',
                    wld:  '#A16207',
                    qa:   '#7C3AED',
                    ops:  '#475569',
                    des:  '#0891B2',
                },
            },
            borderRadius: {
                none: '0',
                sm: '2px',
                DEFAULT: '4px',
                md: '6px',
                lg: '8px',
            },
            fontSize: {
                '2xs': ['10.5px', '14px'],
                xs:  ['12px', '16px'],
                sm:  ['13px', '18px'],
                base:['14px', '20px'],
                md:  ['15px', '22px'],
                lg:  ['16px', '24px'],
                xl:  ['20px', '28px'],
                '2xl':['24px', '32px'],
                '3xl':['32px', '40px'],
                '4xl':['44px', '52px'],
            },
            letterSpacing: {
                tighter: '-0.03em',
                tight: '-0.015em',
            },
            maxWidth: {
                'feed': '680px',
            },
        },
    },

    plugins: [forms, typography],
};
