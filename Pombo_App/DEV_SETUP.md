Setup instructions to enable authentication scaffolding and seed users

1) Install Laravel Breeze (blade scaffolding) and compile assets:

   composer require laravel/breeze --dev
   php artisan breeze:install blade
   npm install
   npm run dev

2) Run migrations and seed the database:

   php artisan migrate --seed

   This will create the `users` table (with `username`, `is_active`, `last_login`) and seed 100 users.

   Known seeded credentials:
   - username/email: admin / admin@example.com
   - password: password

3) Serve the app locally:

   php artisan serve

Notes:
- The app includes a `/dashboard` route protected by `auth` middleware.
- The dashboard uses Bootstrap bundled via Vite. Run `npm run dev` or `npm run build` to compile assets.
