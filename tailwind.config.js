module.exports = {
  purge: [
    './resources/**/*.blade.php',
    './resources/**/*.js',
    './resources/**/*.vue',
  ],
  darkMode: false,
  theme: {
    extend: {
      fontFamily: {
        sans: ['Inter', 'Nunito', '-apple-system', 'BlinkMacSystemFont', 'sans-serif'],
      },
      colors: {
        primary: {
          DEFAULT: '#d35400',
          50: '#fff3eb',
          100: '#ffe4cc',
          200: '#ffc499',
          300: '#ffa466',
          400: '#ff8433',
          500: '#d35400',
          600: '#b84400',
          700: '#9a3500',
          800: '#7a2800',
          900: '#5a1c00',
        },
        secondary: {
          DEFAULT: '#2c3e50',
          50: '#f0f2f5',
          100: '#dce1e8',
          200: '#b5bfcc',
          300: '#8e9db0',
          400: '#677b94',
          500: '#2c3e50',
          600: '#233242',
          700: '#1a252f',
          800: '#11181f',
          900: '#080c10',
        },
      },
      animation: {
        'fade-in': 'fadeIn 0.3s ease',
      },
      keyframes: {
        fadeIn: {
          '0%': { opacity: '0', transform: 'translateY(8px)' },
          '100%': { opacity: '1', transform: 'translateY(0)' },
        },
      },
    },
  },
  variants: {
    extend: {},
  },
  plugins: [],
}
