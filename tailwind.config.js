module.exports = {
    content: [
        'templates/**/*.html.twig',
        'templates/**/**/*.html.twig',
        'assets/vue/**/*.vue',
        'assets/vue/**/**/*.vue',
    ],
    theme: {
        extend: {
            animation: {
                'bounce-slow': 'bounce 5s ease infinite',
            },
            colors: {
                minerband: {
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
            'sans': ['GilroyLight', 'system-ui'],
            'grandis-bold': ['GrandisBold', 'system-ui'],
            'grandis-medium': ['GrandisMedium', 'system-ui'],
            'grandis': ['GrandisLight', 'system-ui'],
            'gilroy-bold': ['GilroyExtraBold', 'system-ui'],
            'gilroy': ['GilroyLight', 'system-ui'],
        },
    },
    variants: {
        extend: {
            borderWidth: ['hover'],
        },
    },
    plugins: [],
}
