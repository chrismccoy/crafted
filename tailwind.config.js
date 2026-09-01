module.exports = {
  content: [
    './*.php',
    './inc/**/*.php',
    './template-parts/**/*.php',
    './assets/js/**/*.js',
  ],
  safelist: [
    'chip-active',
    'card-hide',
    {
      pattern: /^(bg|text|border)-(violet|emerald|amber|blue|rose|teal)-(50|100|600)$/,
    },
    {
      pattern: /^bg-(violet|emerald|amber|yellow|blue|rose|teal|red|zinc)-400$/,
    },
  ],
  theme: {
    extend: {
      fontFamily: {
        sans: ['Geist', 'ui-sans-serif', 'system-ui', 'sans-serif'],
        mono: ['Geist Mono', 'ui-monospace', 'SFMono-Regular', 'monospace'],
      },
      colors: {
        canvas: '#fbfaf8',
        'surface-muted': '#fcfbfa',
      },
      maxWidth: {
        content: '1200px',
      },
      borderRadius: {
        card: '24px',
        panel: '20px',
      },
      boxShadow: {
        soft: '0 20px 60px -20px rgba(0,0,0,0.15)',
      },
    },
  },
  plugins: [
    require('@tailwindcss/typography'),
    require('@tailwindcss/forms'),
  ],
};
