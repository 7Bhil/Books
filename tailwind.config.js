import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.vue',
    ],

    // Configuration du mode sombre
    darkMode: 'class', // Utilise la classe 'dark' pour activer le mode sombre

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            
            // Couleurs personnalisées pour le thème
            colors: {
                // Vous pouvez ajouter des couleurs personnalisées ici
                primary: {
                    50: '#eff6ff',
                    100: '#dbeafe',
                    200: '#bfdbfe',
                    300: '#93c5fd',
                    400: '#60a5fa',
                    500: '#3b82f6',
                    600: '#2563eb',
                    700: '#1d4ed8',
                    800: '#1e40af',
                    900: '#1e3a8a',
                },
            },

            // Animations personnalisées
            animation: {
                'fade-in': 'fadeIn 0.5s ease-in-out',
                'slide-in': 'slideIn 0.3s ease-out',
                'bounce-soft': 'bounceSoft 2s infinite',
            },

            keyframes: {
                fadeIn: {
                    '0%': { opacity: '0', transform: 'translateY(10px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                slideIn: {
                    '0%': { transform: 'translateX(-100%)' },
                    '100%': { transform: 'translateX(0)' },
                },
                bounceSoft: {
                    '0%, 100%': { transform: 'translateY(0)' },
                    '50%': { transform: 'translateY(-5px)' },
                },
            },

            // Spacing personnalisé
            spacing: {
                '18': '4.5rem',
                '88': '22rem',
            },

            // Breakpoints personnalisés
            screens: {
                'xs': '475px',
                '3xl': '1600px',
            },

            // Box shadow personnalisées pour le mode sombre
            boxShadow: {
                'dark': '0 10px 15px -3px rgba(0, 0, 0, 0.3), 0 4px 6px -2px rgba(0, 0, 0, 0.1)',
                'dark-lg': '0 25px 50px -12px rgba(0, 0, 0, 0.4)',
            },

            // Transitions personnalisées
            transitionProperty: {
                'colors-shadow': 'color, background-color, border-color, text-decoration-color, fill, stroke, box-shadow',
            },

            // Backdrop blur personnalisé
            backdropBlur: {
                xs: '2px',
            },
        },
    },

    plugins: [
        forms,
        
        // Plugin personnalisé pour ajouter des utilitaires
        function({ addUtilities, addComponents, theme }) {
            // Utilitaires personnalisés
            const newUtilities = {
                '.scrollbar-thin': {
                    'scrollbar-width': 'thin',
                    'scrollbar-color': theme('colors.gray.400') + ' ' + theme('colors.gray.200'),
                },
                '.scrollbar-webkit': {
                    '&::-webkit-scrollbar': {
                        width: '8px',
                    },
                    '&::-webkit-scrollbar-track': {
                        background: theme('colors.gray.200'),
                        borderRadius: '0px',
                    },
                    '&::-webkit-scrollbar-thumb': {
                        background: theme('colors.gray.400'),
                        borderRadius: '4px',
                    },
                    '&::-webkit-scrollbar-thumb:hover': {
                        background: theme('colors.gray.500'),
                    },
                },
                '.text-shadow': {
                    'text-shadow': '0 2px 4px rgba(0,0,0,0.10)',
                },
                '.text-shadow-md': {
                    'text-shadow': '0 4px 8px rgba(0,0,0,0.12), 0 2px 4px rgba(0,0,0,0.08)',
                },
                '.text-shadow-lg': {
                    'text-shadow': '0 15px 30px rgba(0,0,0,0.11), 0 5px 15px rgba(0,0,0,0.08)',
                },
                '.text-shadow-none': {
                    'text-shadow': 'none',
                },
            }

            // Composants personnalisés
            const newComponents = {
                '.btn': {
                    padding: theme('spacing.2') + ' ' + theme('spacing.4'),
                    borderRadius: theme('borderRadius.lg'),
                    fontWeight: theme('fontWeight.medium'),
                    transition: 'all 0.2s ease-in-out',
                    '&:focus': {
                        outline: 'none',
                        boxShadow: '0 0 0 3px rgba(59, 130, 246, 0.1)',
                    },
                },
                '.card': {
                    backgroundColor: theme('colors.white'),
                    borderRadius: theme('borderRadius.lg'),
                    boxShadow: theme('boxShadow.md'),
                    padding: theme('spacing.6'),
                    '.dark &': {
                        backgroundColor: theme('colors.gray.800'),
                        boxShadow: '0 10px 15px -3px rgba(0, 0, 0, 0.3), 0 4px 6px -2px rgba(0, 0, 0, 0.1)',
                    },
                },
            }

            addUtilities(newUtilities)
            addComponents(newComponents)
        },
    ],
};