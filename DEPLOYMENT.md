# Production Server Deployment Guide

Yeh project **cPanel / Hostinger Shared Hosting** aur **VPS (Ubuntu + Nginx/Apache)** dono ke liye ready hai.

---

## Pre-Deployment Checklist (Included in Repo)
- **PHP Version:** PHP 8.2 or 8.3 (with `pdo_mysql`, `mbstring`, `openssl`, `gd`, `fileinfo`, `curl`, `zip` extensions enabled)
- **Database:** MySQL 8.0+ / MariaDB 10.6+
- **Admin Route Security:** Active `admin` middleware (`EnsureAdmin`) restricts `/admin/*` strictly to users with `is_admin = 1` and `status = 'active'`.
- **HTTPS / Reverse Proxy Ready:** `trustProxies(at: '*')` + automatic HTTPS URL enforcement when `APP_ENV=production` and `APP_URL=https://...`.
- **Shared Hosting Security:** Root `.htaccess` blocks direct web access to `.env`, `storage/`, `database/`, `scratch/`, `deploy.sh`, `*.sql`, and `composer.json`.
- **SEO Ready:** Dynamic `/sitemap.xml` route & production `public/robots.txt`.

---

## Option A: cPanel / Hostinger Shared Hosting Deploy

1. **Create Database & User:**
   - Hosting panel → **MySQL Databases** me new database aur user create karke `ALL PRIVILEGES` assign karein.
   - **phpMyAdmin** khol kar exported database SQL file (`database/dumps/production_db.sql`) import karein (is se sabhi 37+ products, categories, banners, drop packs, aur admin user ready milenge). *Ya agar fresh install chahiye to `php artisan migrate --seed` chalayein.*

2. **Upload Files:**
   - Project root files ko zip karke hosting ke domain root folder (jaise `public_html/` ya domain directory) me extract karein.
   - **Recommended:** Domain ka Document Root `.../public` folder par point karein. (Agar hosting root `public_html` hi fixed ho, to included root `.htaccess` automatically traffic ko `public/` par safely route kar dega).

3. **Configure `.env`:**
   - `.env.production.example` ko copy karke `.env` naam se save karein.
   - Set:
     - `APP_ENV=production`
     - `APP_DEBUG=false`
     - `APP_URL=https://yourdomain.com`
     - `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`
     - SMTP Email details (`MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`)

4. **Upload Limits (Video Reels & Banners ke liye):**
   - cPanel → **Select PHP Version / MultiPHP INI Editor** me set karein:
     - `upload_max_filesize = 64M`
     - `post_max_size = 64M`
     - `memory_limit = 256M`

5. **Run Artisan Setup (SSH / Hosting Terminal):**
   ```bash
   chmod +x deploy.sh
   ./deploy.sh
   ```
   *(Agar SSH available nahi hai to file permissions `775` par `storage/`, `bootstrap/cache/`, aur `public/uploads/` set karein).*

---

## Option B: VPS (Ubuntu + Nginx / Apache)

```bash
git clone <your-repo-url> /var/www/jyc-store
cd /var/www/jyc-store
cp .env.production.example .env
# Edit .env with live DB, SMTP, and domain values
chmod +x deploy.sh
./deploy.sh
```

**Nginx Server Block Document Root:** `/var/www/jyc-store/public`  
**Cron Job (Laravel Scheduler):**
```cron
* * * * * cd /var/www/jyc-store && php artisan schedule:run >> /dev/null 2>&1
```

**SSL Certificate (Certbot):**
```bash
sudo certbot --nginx -d jycollection.in -d www.jycollection.in
```

---

## Post-Deploy Verification
1. Visit `https://yourdomain.com` & switch `Men` / `Women` tabs.
2. Visit `https://yourdomain.com/sitemap.xml` & `https://yourdomain.com/robots.txt`.
3. Login at `https://yourdomain.com/admin/login`, go to **Admin → Store Settings**:
   - Confirm White-Label brand name, domain, logo, favicon, GSTIN, Privacy/Terms copy.
   - Add live **Razorpay** / **Cashfree** keys (switch Cashfree env to `production`).
4. Go to **Admin → Video Reels** to upload vertical `.mp4` reels or YouTube/Instagram links.
