/** @type {import('tailwindcss').Config} */
export default {
  content: [
    './resources/views/**/*.{blade.php,html}',
    './resources/js/**/*.{vue,js}',
    './resources/js/components/**/*.{vue,js}',
    './resources/js/pages/**/*.{vue,js}',
  ],
  theme: {
    extend: {
      colors: {
        slate: {
          50: '#f8fafc',
          100: '#f1f5f9',
          200: '#e2e8f0',
          300: '#cbd5e1',
          400: '#94a3b8',
          500: '#64748b',
          600: '#475569',
          700: '#334155',
          800: '#1e293b',
          900: '#0f172a',
        },
        green: {
          50: '#f0fdf4',
          100: '#dcfce7',
          200: '#bbf7d0',
          300: '#86efac',
          400: '#4ade80',
          500: '#22c55e',
          600: '#16a34a',
          700: '#15803d',
          800: '#166534',
          900: '#145231',
        }
      },
      fontFamily: {
        sans: ['ui-sans-serif', 'system-ui', 'sans-serif'],
      },
      spacing: {
        'safe': 'max(1rem, env(safe-area-inset-bottom))',
      }
    },
  },
  plugins: [],
  safelist: {
    patterns: [
      /^(px|py|p|m|w|h|bg|text|border|rounded|flex|grid|gap|shadow|hover|focus|active|disabled|font|leading|tracking|opacity|scale|transform|transition)-.*$/,
      /^(from|via|to)-(slate|green|blue|purple|amber|red)-.*$/,
    ],
    variables: true,
  }
}
