# 🎬 Kinoxit.uz - Laravel + MySQL (Hostinger)

Laravel 11 + MySQL + TMDB API bilan movie streaming platform.

## Xususiyatlar

- ✅ TMDB API integratsiyasi (avtomatik ma'lumot)
- ✅ Video player (responsive iframe)
- ✅ Admin panel (Laravel Breeze)
- ✅ Dark mode (Netflix style)
- ✅ SEO optimizatsiya
- ✅ Sitemap.xml

## O'rnatish

```bash
# 1. Dependencies
composer install
npm install && npm run build

# 2. .env sozlash
cp .env.example .env
php artisan key:generate

# Hostinger MySQL credentials:
# DB_HOST=localhost
# DB_DATABASE=u215940010_kinolar
# DB_USERNAME=u215940010_admin
# DB_PASSWORD=your_password

# TMDB API key (https://themoviedb.org/settings/api)
# TMDB_API_KEY=your_key

# 3. Migration
php artisan migrate

# 4. Admin yaratish
php artisan tinker
use App\Models\User;
use Illuminate\Support\Facades\Hash;
User::create(['name'=>'Admin','email'=>'admin@kinoxit.uz','password'=>Hash::make('password')]);

# 5. Ishga tushirish
php artisan serve
```

## Hostinger Deploy

1. Barcha fayllarni `public_html/` ga yuklang
2. `.env` sozlang
3. `storage/` va `bootstrap/cache/` ga 775 permission
4. `php artisan migrate --force`
5. Admin yarating
6. Tayyor!

Batafsil: Loyihada `HOSTINGER_DEPLOY.md` da.

## Struktura

- `app/Models/` - Movie, Genre
- `app/Services/TMDBService.php` - TMDB API
- `app/Http/Controllers/` - Frontend va Admin
- `resources/views/` - Blade templates
- `database/migrations/` - Database schema

## TMDB bilan ishlash

Admin panelda film qidiring → avtomatik title, poster, overview to'ladi → embed URL qo'shing → save.

---

**Stack:** Laravel 11 + MySQL + TMDB + Tailwind  
**Hosting:** Hostinger-ready
