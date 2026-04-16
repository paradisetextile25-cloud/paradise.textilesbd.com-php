# 🧵 Paradise Textiles

> A full-featured e-commerce platform for textile products, built with **Laravel 11** + **Bootstrap 5** + **MySQL**, deployable on **Namecheap cPanel shared hosting** without SSH.

[![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?logo=php)](https://php.net)
[![Laravel](https://img.shields.io/badge/Laravel-11-FF2D20?logo=laravel)](https://laravel.com)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5-7952B3?logo=bootstrap)](https://getbootstrap.com)
[![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?logo=mysql)](https://mysql.com)

---

## ✨ Features

| Feature | Details |
|---|---|
| 🛒 Shopping Cart | Session-based, no login required |
| 💳 Stripe Payments | Checkout with PaymentIntent flow |
| 👤 User Authentication | Register, login, profile management |
| 🖼️ Product Catalog | Category filters, image gallery, AJAX filtering |
| 📦 Order Management | Full order lifecycle with status tracking |
| 🔧 Service Requests | Customer support ticket system |
| 👨‍💼 Admin Panel | Full CRUD for products, categories, orders, services |
| 📱 Responsive UI | Bootstrap 5, mobile-first design |
| 🌐 cPanel Ready | Runs on shared hosting without SSH |

---

## 🗂️ Project Structure

```
paradise.textilesbd.com/
├── app/
│   ├── Http/Controllers/
│   │   ├── Admin/          ← Admin panel controllers
│   │   ├── Auth/           ← Login, Register, Profile
│   │   └── Shop/           ← Home, Products, Cart, Checkout, Orders
│   ├── Http/Middleware/
│   │   └── AdminMiddleware.php
│   └── Models/             ← User, Product, Category, Order, etc.
├── config/                 ← All Laravel config files
├── database/
│   ├── migrations/         ← 8 migration files (all tables)
│   └── seeders/            ← Sample data (admin user, products, categories)
├── public/                 ← Web root (subdomain points HERE)
│   ├── index.php
│   ├── setup.php           ← cPanel one-click setup (delete after use!)
│   ├── css/                ← Custom stylesheets
│   └── js/                 ← Cart AJAX, filters JS
├── resources/views/        ← All Blade templates
├── routes/web.php          ← All application routes
├── .env.example            ← Environment template (no secrets)
├── .env.production         ← Production template (fill in & rename to .env)
└── composer.json
```

---

## 🚀 Local Setup (XAMPP / Windows)

### Prerequisites
- XAMPP with PHP 8.2+ and MySQL
- Composer installed globally
- GD extension enabled in `php.ini`

### Steps

```bash
# 1. Clone the repository
git clone https://github.com/paradisetextile25-cloud/paradise.textilesbd.com-php.git
cd paradise.textilesbd.com-php

# 2. Install dependencies
composer install

# 3. Create environment file
copy .env.example .env

# 4. Run automated setup (double-click or run in CMD as Administrator)
setup-local.bat
```

**Or manually in CMD:**

```cmd
cd /d D:\paradise.textilesbd.com

C:\xampp\php\php.exe artisan key:generate
C:\xampp\php\php.exe artisan migrate
C:\xampp\php\php.exe artisan db:seed
C:\xampp\php\php.exe artisan storage:link
C:\xampp\php\php.exe artisan serve
```

Visit: **http://localhost:8000**

### Default Credentials

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@paradise.textilesbd.com | admin1234 |
| Customer | customer@example.com | password |

---

## 🌐 cPanel Deployment (Namecheap Shared Hosting)

> ⚠️ No SSH required. All steps done via cPanel File Manager + Browser.

### Step 1 — Configure Subdomain in cPanel

1. cPanel → **Domains** → **Subdomains**
2. Create: `paradise.textilesbd.com`
3. **Document Root**: `/home/yourusername/paradise_textiles/public`
   > ⚠️ Must point to the `/public` subfolder — not the project root!

### Step 2 — Create MySQL Database in cPanel

1. cPanel → **MySQL Databases**
2. Create database: `yourusername_paradise`
3. Create user: `yourusername_ptuser` (strong password)
4. Add user to DB → **All Privileges**

### Step 3 — Set PHP Version

1. cPanel → **PHP Selector** (or MultiPHP Manager)
2. Select **PHP 8.2** or **8.3**
3. Enable extensions: `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `gd`, `json`, `tokenizer`, `xml`, `ctype`, `bcmath`

### Step 4 — Upload Files

**Option A — File Manager (simpler):**
1. Zip project folder (exclude `vendor/`, `.git/`, `node_modules/`)
2. Also zip `vendor/` separately (it's large)
3. Upload both zips to `/home/yourusername/paradise_textiles/`
4. Extract both

**Option B — FTP with FileZilla:**
1. Host: `ftp.paradise.textilesbd.com`
2. Upload all files including `vendor/`

### Step 5 — Configure `.env`

1. File Manager → navigate to `/home/yourusername/paradise_textiles/`
2. Rename `.env.production` → `.env`
3. Edit `.env` — fill in real values:

```env
DB_DATABASE=yourusername_paradise
DB_USERNAME=yourusername_ptuser
DB_PASSWORD=your_real_password
APP_URL=https://paradise.textilesbd.com
STRIPE_KEY=pk_live_your_real_key
STRIPE_SECRET=sk_live_your_real_secret
```

### Step 6 — Run Setup Script

Visit in browser:
```
https://paradise.textilesbd.com/setup.php?token=paradise2025setup
```

Wait for all green checkmarks, then **immediately delete `setup.php`**.

### Step 7 — Enable SSL

cPanel → **SSL/TLS** → **AutoSSL** → Issue for `paradise.textilesbd.com`

### Step 8 — Verify Deployment

| URL | Expected |
|-----|----------|
| `https://paradise.textilesbd.com` | Home page loads |
| `https://paradise.textilesbd.com/products` | Products display |
| `https://paradise.textilesbd.com/login` | Login works |
| `https://paradise.textilesbd.com/admin` | Admin panel accessible |

---

## 🗄️ Database Schema

| Table | Description |
|-------|-------------|
| `users` | Customers and admins (`role` = user/admin) |
| `user_profiles` | Extended profile (phone, address, city) |
| `categories` | Product categories (supports parent/child) |
| `products` | Products with pricing, stock, SKU |
| `product_images` | Multiple images per product |
| `orders` | Orders with status and Stripe payment ID |
| `order_items` | Line items per order |
| `service_requests` | Customer support tickets |

---

## 🔐 Security Notes

- `APP_DEBUG=false` in production
- `.env` is gitignored — never commit real credentials
- `setup.php` must be deleted after deployment
- Admin panel protected by `AdminMiddleware`
- Stripe webhook validated with `STRIPE_WEBHOOK_SECRET`
- CSRF protection on all forms
- `storage/` and `bootstrap/cache/` set to 775 (not world-writable)

---

## 🔧 Environment Variables Reference

| Variable | Local | Production |
|----------|-------|------------|
| `APP_ENV` | `local` | `production` |
| `APP_DEBUG` | `true` | `false` |
| `DB_HOST` | `127.0.0.1` | `localhost` |
| `DB_DATABASE` | `paradise_textiles` | `user_paradise` |
| `MAIL_MAILER` | `log` | `smtp` |
| `QUEUE_CONNECTION` | `sync` | `sync` |
| `CACHE_STORE` | `file` | `file` |

---

## 🛠️ Troubleshooting

| Error | Fix |
|-------|-----|
| 500 Server Error | Set `APP_DEBUG=true` temporarily, check `storage/logs/laravel.log` |
| "No application key" | Run `php artisan key:generate --force` |
| "Access denied" to DB | Check `DB_USERNAME` and `DB_PASSWORD` in `.env` |
| Images not showing | Run `php artisan storage:link` |
| Cart AJAX broken | Check `<meta name="csrf-token">` in `layouts/app.blade.php` |
| Storage not writable | `chmod -R 775 storage bootstrap/cache` |
| 404 on all pages | Ensure `mod_rewrite` is enabled; check `public/.htaccess` exists |

---

## 📄 License

MIT License — © 2025 Paradise Textiles
