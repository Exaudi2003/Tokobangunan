const mix = require('laravel-mix');

mix.js('resources/js/app.js', 'public/js')
   .js('resources/js/admin.js', 'public/js')
   .postCss('resources/css/tailwind.css', 'public/css', [
     require('postcss-import'),
     require('tailwindcss'),
   ])
   .sass('resources/sass/app.scss', 'public/css')
   .sass('resources/sass/admin.scss', 'public/css')
   .copy('node_modules/admin-lte/dist/css/adminlte.min.css', 'public/css/adminlte.min.css')
   .copy('node_modules/admin-lte/dist/js/adminlte.min.js', 'public/js/adminlte.min.js')
   .copyDirectory('node_modules/@fortawesome/fontawesome-free/webfonts', 'public/webfonts');
