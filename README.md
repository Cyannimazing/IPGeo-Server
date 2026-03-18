### Backend (`server`)
- Laravel 13
- Laravel Sanctum (token auth)
- Layered structure: Interfaces, Repositories, Services, Resources

## Features Implemented

- Redirect on app open:
  - no token → `/login`
  - with valid token → `/home`
- Login with email/password against database
- Seeder user account for login
- Home shows current user IP geolocation (`ipinfo`)
- Search by IP and show geolocation
- Validate invalid IP on frontend + backend
- Clear search to revert to current user geolocation
- Search history list
- Click history item to load its geolocation
- Multi-select history delete
- Logout

## Backend Setup

1. Go to backend:
   - `cd server`
2. Copy env if needed:
   - `copy .env.example .env`
3. Generate app key:
   - `php artisan key:generate`
4. Migrate and seed:
   - `php artisan migrate --seed`
5. Run server:
   - `php artisan serve`

## API Endpoints

- `POST /api/login`
- `GET /api/me`
- `POST /api/logout`
- `GET /api/geo/current`
- `POST /api/geo/search`
- `GET /api/geo/history`
- `GET /api/geo/history/{history}`
- `DELETE /api/geo/history`
