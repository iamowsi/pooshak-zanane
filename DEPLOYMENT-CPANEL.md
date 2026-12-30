# راهنمای گام‌به‌گام استقرار «پوشاک راشل» روی هاست اشتراکی cPanel (بدون SSH)

تمام فایل‌های آماده آپلود در پوشه `deploy/` ساخته شده‌اند (این پوشه در `.gitignore` است تا فایل‌های دیتابیس و `.env` روی GitHub نروند).

فایل‌های داخل `deploy/`:
- `rachel_app.zip` — هسته پروژه لاراول (همراه با `vendor/` و تصاویر محصولات موجود)
- `public_html.zip` — فایل‌های عمومی (`css`, `js`, `vendor`, `images`, `.htaccess` و `index.php` اصلاح‌شده)
- `rachel_clothing.sql` — خروجی تمیز دیتابیس MySQL با انکودینگ `UTF-8`
- `env-for-cpanel.txt` — تنظیمات آماده پروداکشن (همراه با `APP_KEY` جدید)
- `link-storage.php` — اسکریپت یک‌بارمصرف ساخت لینک تصاویر

---

## مرحله ۱: تنظیم نسخه PHP روی 8.3 (خیلی مهم!)
پروژه روی Laravel 13 است و **حتماً PHP 8.3 یا 8.4** می‌خواهد:
1. وارد cPanel شوید و به **Select PHP Version** یا **MultiPHP Manager** بروید.
2. نسخه PHP دامنه را روی **`8.3`** (یا `8.4`) بگذارید.
3. در تب **Extensions** مطمئن شوید این افزونه‌ها تیک خورده باشند:
   `pdo_mysql`, `mbstring`, `fileinfo`, `gd`, `intl`, `openssl`, `tokenizer`, `xml`, `ctype`, `bcmath`, `json`, `zip`.

---

## مرحله ۲: ساخت دیتابیس و ایمپورت `rachel_clothing.sql`
1. در cPanel وارد **MySQL® Databases** (یا **Database Wizard**) شوید.
2. یک دیتابیس جدید بسازید (مثلاً `user_rachel`).
3. یک کاربر دیتابیس با رمز قوی بسازید (مثلاً `user_rachel_db`).
4. کاربر را به دیتابیس متصل کنید و گزینه **ALL PRIVILEGES** را تیک بزنید.
5. وارد **phpMyAdmin** شوید، دیتابیس تازه‌ساخته‌شده را انتخاب کنید، به تب **Import** بروید و فایل `deploy/rachel_clothing.sql` را ایمپورت کنید.

*(نکته: اگر موقع ایمپورت خطای `Unknown collation: utf8mb4_0900_ai_ci` دیدید، یعنی نسخه MySQL/MariaDB هاست قدیمی‌تر است؛ بگویید تا فایل SQL را با `utf8mb4_unicode_ci` دوباره بسازم.)*

---

## مرحله ۳: آپلود فایل‌های پروژه در File Manager
1. وارد **File Manager** شوید.
2. از دکمه **Settings** بالا سمت راست، گزینه **Show Hidden Files (dotfiles)** را فعال کنید تا `.env` و `.htaccess` دیده شوند!
3. **هسته لاراول (خارج از `public_html` برای امنیت):**
   - در مسیر اصلی اکانت (یک پوشه بالاتر از `public_html`، یعنی `/home/CPANEL_USER/`) پوشه‌ای به نام **`rachel_app`** بسازید.
   - فایل `deploy/rachel_app.zip` را داخل `/home/CPANEL_USER/rachel_app/` آپلود و **Extract** کنید.
4. **فایل‌های عمومی (داخل `public_html`):**
   - وارد `public_html` شوید (اگر فایل‌های پیش‌فرض مثل `default.php` بود، قبلش پاک/بکاپ کنید؛ به پوشه `.well-known` دست نزنید!).
   - فایل `deploy/public_html.zip` را داخل `public_html` آپلود و **Extract** کنید.
   - مطمئن شوید `index.php`، `.htaccess` و پوشه‌های `css`، `js`، `vendor`، `images` مستقیم داخل `public_html` قرار گرفته‌اند (نه داخل یک زیرپوشه اضافه!).

---

## مرحله ۴: ساخت و تنظیم فایل `.env`
1. داخل `/home/CPANEL_USER/rachel_app/` یک فایل جدید به نام **`.env`** بسازید.
2. محتویات `deploy/env-for-cpanel.txt` را کپی کرده و این ۵ مقدار را با اطلاعات واقعی هاست خود جایگزین کنید:
   - `APP_URL=https://yourdomain.com`
   - `DB_DATABASE=...`
   - `DB_USERNAME=...`
   - `DB_PASSWORD="..."`
   - *(نکته SSL: اگر هنوز روی دامنه `https://` فعال نشده و با `http://` تست می‌کنید، موقتاً `SESSION_SECURE_COOKIE=false` بگذارید و به‌محض فعال شدن SSL دوباره `true` کنید.)*

---

## مرحله ۵: فعال کردن نمایش تصاویر (`storage`)
1. فایل `deploy/link-storage.php` را داخل `public_html/` آپلود کنید.
2. در مرورگر آدرس `https://yourdomain.com/link-storage.php` را باز کنید:
   - اگر پیام **SUCCESS** داد: بلافاصله فایل `link-storage.php` را از `public_html` **حذف** کنید.
   - اگر پیام داد تابع `symlink` غیرفعال است:
     1. پوشه `public_html/storage` بسازید و محتویات `rachel_app/storage/app/public/` را داخلش کپی کنید.
     2. این خط را به `rachel_app/.env` اضافه کنید (به‌جای `CPANEL_USER` نام کاربری cPanel خودتان را بگذارید):
        ```env
        PUBLIC_STORAGE_ROOT=/home/CPANEL_USER/public_html/storage
        ```
     3. سپس فایل `link-storage.php` را **حذف** کنید.

---

## مرحله ۶: چک‌لیست تست نهایی روی دامنه
- [ ] باز شدن صفحه اصلی با استایل سیاه‌وسفید و لود شدن فونت فارسی و تصاویر
- [ ] ورود به پنل مدیریت (`/login` → `/admin/dashboard`)
- [ ] **تغییر رمز مدیر پیش‌فرض** (`admin@rachel.ir`) در اولین فرصت!
- [ ] تست آپلود یک محصول جدید با عکس و مشاهده آن در فروشگاه
- [ ] حذف تمام فایل‌های `.zip` و `link-storage.php` از File Manager برای امنیت
- [ ] مطمئن شدن از `APP_DEBUG=false` در `.env`
