# 🎯 Hostinger (Shared Hosting) - Oddiy Deploy

Terminal/SSH kerak emas, faqat GitHub + phpMyAdmin.

---

## 1️⃣ Hostinger'da Git ulash

1. **hPanel** → **Advanced** → **Git Version Control**
2. **Create** → Repository: `https://github.com/UmidjonEsirgapov/kinoxit.uz.git`
3. **Branch:** `main`
4. **Deploy to:** `/public_html/` (yoki `/domains/kinoxit.uz/public_html/`)
5. **Pull** tugmasini bosing

Hostinger kodni GitHub'dan tortib oladi. ✅

---

## 2️⃣ Database yaratish (phpMyAdmin)

1. **hPanel** → **Databases** → **phpMyAdmin**
2. Database tanlang: `u215940010_kinolar`
3. **SQL** tab → **`database/schema.sql`** ni oching
4. Barcha SQL'ni nusxalab, phpMyAdmin'da **Go** bosing

Jadvallar yaratiladi + Admin user + Genres. ✅

**Admin login:**
- Email: `admin@kinoxit.uz`
- Password: `admin123`

---

## 3️⃣ .env sozlash (File Manager)

1. **File Manager** → `public_html/.env` ni oching
2. Faqat **TMDB_API_KEY** ni to'ldiring:
   ```
   TMDB_API_KEY=your_tmdb_api_key_here
   ```
3. Save

Qolgan qiymatlar (DB_*) allaqachon to'g'ri. ✅

---

## 4️⃣ TMDB API Key olish

1. https://www.themoviedb.org/signup → ro'yxatdan o'ting
2. **Settings** → **API** → **Request API Key**
3. **Developer** ni tanlang
4. Formani to'ldiring
5. API Key'ni nusxa oling
6. `.env` ga joylashtiring

---

## ✅ TAYYOR!

- **Sayt:** https://kinoxit.uz
- **Admin:** https://kinoxit.uz/login
  - Email: `admin@kinoxit.uz`
  - Password: `admin123`

---

## Film qo'shish:

1. Admin login
2. **Dashboard** → **Movies**
3. **TMDB'da qidirish** → ID kiriting
4. Avtomatik to'ladi (title, poster, va h.k.)
5. **Embed URL** kiriting (Mover.uz yoki boshqa)
6. **Save**

Bosh sahifada film ko'rinadi!

---

**Muhim:** 
- ✅ GitHub'dan pull qiling har safar o'zgarish bo'lganda
- ✅ phpMyAdmin'da SQL bajaring (birinchi marta)
- ✅ TMDB API key .env ga qo'ying

Boshqa hech narsa kerak emas! 🎉
