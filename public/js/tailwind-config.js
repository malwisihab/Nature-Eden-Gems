// Nature Eden Gems and Jewelry - Custom Palette (#0B4429, #D3C480, #F28C28, #5F1D2C, #25387B)
tailwind.config = {
    theme: {
        extend: {
            fontFamily: {
                sans: ['"Plus Jakarta Sans"', 'system-ui', '-apple-system', 'sans-serif'],
                serif: ['"Playfair Display"', 'Georgia', 'serif'],
                mono: ['"Plus Jakarta Sans"', 'ui-monospace', 'monospace'],
            },
            colors: {
                black: '#22252A',
                sultan: {
                    ring: '#22252A',
                    emerald: '#0B4429',
                    'emerald-deep': '#072E1B',
                    'emerald-soft': '#135E3A',
                    'emerald-tint': '#EAF3EE',
                    ruby: '#5F1D2C',
                    sapphire: '#25387B',
                    amber: '#F28C28',
                    cream: '#F6F1EA',
                    gold: '#D3C480',
                    'gold-soft': '#F4EED4',
                },
                zinc: {
                    50:  '#FAF7F2',
                    100: '#F6F1EA',
                    200: '#E6DDCF',
                    300: '#D3C7B3',
                    400: '#8A8578',
                    500: '#6B675E',
                    600: '#55524B',
                    700: '#3F3D39',
                    800: '#2E3034',
                    900: '#22252A',
                },
            },
        },
    },
};