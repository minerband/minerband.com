const defaultTheme = require('tailwindcss/defaultTheme')

module.exports = {
    content: [
        'templates/**/*.html.twig',
        'templates/**/**/*.html.twig',
        'assets/**/*.js',
        'assets/vue/**/*.vue',
        'assets/vue/**/**/*.vue',
    ],
    theme: {
        extend: {
            animation: {
                'bounce-slow': 'bounce 5s ease infinite',
            },
            colors: {
                'minerband': {
                    'blue': {
                        '50': '#f1f3fe',
                        '100': '#e2e6fc',
                        '200': '#bec9f9',
                        '300': '#849cf5',
                        '400': '#436aed',
                        '500': '#1a45dd',
                        '600': '#0d2fbc',
                        '700': '#0c2598',
                        '800': '#0e237e',
                        '900': '#112069',
                        '950': '#030512',
                    },
                    'purple': {
                        '50': '#f3f3ff',
                        '100': '#eaeafd',
                        '200': '#d7d7fd',
                        '300': '#bbb8fa',
                        '400': '#978ff6',
                        '500': '#7462f0',
                        '600': '#6141e6',
                        '700': '#522fd2',
                        '800': '#4427b0',
                        '900': '#3a2191',
                        '950': '#211361',
                    },
                },
                minerband2: {
                    'dark': '#030512',
                    DEFAULT: '#211361',
                    'cyan': '#6BC4CA',
                    'purple': '#422665'
                }
            },
            boxShadow: {
                'minerband': '0 0 50px 0 #6BC4CA',
            },
            zIndex: {
                '-100': '-100',
            },
            minHeight: {
                '0': '0',
                '1/4': '25%',
                '1/2': '50%',
                '3/4': '75%',
                'full': '100%',
            },
            backgroundSize: {
                '200': '200%',
            },
        },
        fontFamily: {
            'sans': ['GilroyLight', ...defaultTheme.fontFamily.sans],
            'grandis-bold': ['GrandisBold', ...defaultTheme.fontFamily.sans],
            'grandis-medium': ['GrandisMedium', ...defaultTheme.fontFamily.sans],
            'grandis': ['GrandisLight', ...defaultTheme.fontFamily.sans],
            'gilroy-bold': ['GilroyExtraBold', ...defaultTheme.fontFamily.sans],
            'gilroy': ['GilroyLight', ...defaultTheme.fontFamily.sans],
        },
    },
    variants: {
        extend: {
            borderWidth: ['hover'],
        },
    },
    plugins: [
        require('@tailwindcss/typography'),
    ],
}
