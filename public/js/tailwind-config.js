// Nature Eden Gems and Jewelry - Palette: Emerald + Gold + Ivory Cream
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
                    emerald: '#136758',
                    'emerald-deep': '#0B3F36',
                    'emerald-soft': '#1B8270',
                    'emerald-tint': '#EAF4F1',
                    ruby: '#9E4747',
                    sapphire: '#4A6B82',
                    cream: '#F6F1EA',
                    gold: '#CFAA55',
                    'gold-soft': '#F5EBD1',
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