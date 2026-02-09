# Pombo_App — Quick README

Short setup instructions and sample seeded credentials for testing.

Setup
1. Install PHP dependencies:

   composer install

2. Install frontend deps and build assets (Vite):

   npm install
   npm run build

   (For development with hot reload: `npm run dev`)

3. Run migrations and seed the database:

   php artisan migrate --seed

4. Start the dev server:

   php artisan serve

Access the app at: http://127.0.0.1:8000

Sample seeded credentials
- Email: admin@example.com
- Username: admin
- Password: password

These credentials are created by the seeder so you can log in immediately and verify `/dashboard`.
