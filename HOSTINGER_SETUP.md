# 🚀 Hostinger'ga Deploy (5 qadam)

## 1. Fayllarni yuklash

**cPanel File Manager** → `public_html/` ga barcha fayllarni yuklang.

## 2. .env sozlash

File Manager'da `.env` yarating:

```env
APP_NAME=Kinoxit
APP_KEY=base64:xxx  # php artisan key:generate
APP_DEBUG=false
APP_URL=https://kinoxit.uz

DB_CONNECTION=mysql
DB_HOST=localhost
DB_DATABASE=u215940010_kinolar
DB_USERNAME=u215940010_admin
DB_PASSWORD=your_hostinger_mysql_password

TMDB_API_KEY=your_tmdb_api_key

CACHE_STORE=file
SESSION_DRIVER=file
```

## 3. Composer install (Hostinger terminal)

```bash
cd /home/u215940010/domains/kinoxit.uz/public_html
composer install --no-dev --optimize-autoloader
php artisan key:generate
```

## 4. Migration

```bash
php artisan migrate --force
```

Yoki phpMyAdmin'da migrations/ dagi SQL'larni bajaring.

## 5. Storage permissions

```bash
chmod -R 775 storage bootstrap/cache
```

## 6. Admin yaratish

```bash
php artisan tinker
```

```php
use App\Models\User;
use Illuminate\Support\Facades\Hash;
User::create(['name'=>'Admin','email'=>'admin@kinoxit.uz','password'=>Hash::make('YourPassword')]);
```

## ✅ Tayyor!

https://kinoxit.uz
