export default {
  content: ['./index.html', './src/**/*.{vue,js}'],
  theme: {
    extend: {
      colors: {
        primary: '#185FA5',
        'primary-light': '#E6F1FB',
        accent: '#0F6E56',
        'accent-light': '#E1F5EE',
        purple: { DEFAULT: '#534AB7', light: '#EEEDFE' },
        amber: { DEFAULT: '#854F0B', light: '#FAEEDA' },
      },
      fontFamily: { sans: ['Inter', 'system-ui', 'sans-serif'] }
    }
  }
}