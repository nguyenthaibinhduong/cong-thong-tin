/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    './**/*.{html,js,phtml}', 
    './node_modules/tw-elements/dist/js/**/*.js',
    '../_partials/**/*.phtml',
    '../views/**/*.phtml'
  ],
  theme: {

    extend: {
      spacing: {
        '5px': '5px'
      },
      fontFamily: {
        roboto: ['Roboto', 'sans-serif'],
        robotoslab: ['Roboto Slab', 'sans-serif'],
        robotocondensed: ['Roboto Condensed', 'sans-serif']
      }
    },

    screens: {
      '2xl': {
        'max': '1320px'
      },
      // => @media (max-width: 1535px) { ... }

      'xl': {
        'max': '1399px'
      },
      // => @media (max-width: 1279px) { ... }

      'lg': {
        'max': '1199px'
      },
      // => @media (max-width: 1023px) { ... }

      'md': {
        'max': '991px'
      },
      // => @media (max-width: 767px) { ... }

      'sm': {
        'max': '767px'
      },
      // => @media (max-width: 639px) { ... }

      'col': {
        'max': '567px'
      }
      // => @media (max-width: 320px) { ... }
    },
    fontFamily: {
      'base-font': ['Roboto,serif'],
      'heading-font': ['Roboto Slab,cursive']
    }
  },

  plugins: [require("tw-elements/dist/plugin.cjs")],

}