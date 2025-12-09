# WikiFAU - Wiki Journal

WikiFAU adalah aplikasi web berbasis Laravel yang berfungsi sebagai knowledge repository atau platform untuk berbagi artikel, dokumentasi, dan pengetahuan. Aplikasi ini dilengkapi dengan panel admin untuk mengelola konten dan dokumentasi komponen UI. Aplikasi ini dibuat dengan bantuan AI. Tjuan dibuat ini hanya untuk keperluan pribadi untuk keperluan development web dengan Laravel (saat ini versi 12) sebagai awal membuat project dengan template yang elegan.

## 📋 Daftar Isi

-   [Stack Teknologi](#-stack-teknologi)
-   [Requirements](#-requirements)
-   [Instalasi](#-instalasi)
-   [Konfigurasi](#-konfigurasi)
-   [Menjalankan Aplikasi](#-menjalankan-aplikasi)
-   [Testing](#-testing)
-   [Struktur Proyek](#-struktur-proyek)

## 🚀 Stack Teknologi

### Backend

-   **PHP** - 8.2 atau lebih tinggi
-   **Laravel Framework** - v12.0
-   **Laravel Boost** - v1.8 (Development tools)
-   **Laravel Pint** - v1.24 (Code formatter)
-   **Laravel Sail** - v1.41 (Docker environment)
-   **Laravel Pail** - v1.2.2 (Log viewer)

### Frontend

-   **Vite** - v7.0.7 (Build tool)
-   **Tailwind CSS** - v4.0.0 (CSS framework)
-   **Axios** - v1.11.0 (HTTP client)
-   **Laravel Vite Plugin** - v2.0.0

### Testing

-   **Pest** - v4.1 (Testing framework)
-   **Pest Plugin Laravel** - v4.0
-   **PHPUnit** - v12 (via Pest)
-   **Mockery** - v1.6 (Mocking library)
-   **Faker** - v1.23 (Test data generator)

### Database

-   **SQLite** (default untuk development)
-   **MySQL/MariaDB** (production ready)
-   **PostgreSQL** (production ready)

### Development Tools

-   **Laravel Tinker** - v2.10.1
-   **Concurrently** - v9.0.1 (Run multiple commands)

## 📦 Requirements

### Minimum Requirements

-   **PHP** >= 8.2
-   **Composer** >= 2.0
-   **Node.js** >= 18.x
-   **NPM** >= 9.x atau **Yarn** >= 1.22

### PHP Extensions

Pastikan extension PHP berikut terinstall:

-   BCMath
-   Ctype
-   cURL
-   DOM
-   Fileinfo
-   JSON
-   Mbstring
-   OpenSSL
-   PCRE
-   PDO
-   Tokenizer
-   XML

### Database

-   SQLite (untuk development - sudah termasuk)
-   MySQL 5.7+ / MariaDB 10.3+ (untuk production)
-   PostgreSQL 10+ (opsional)

## 🔧 Instalasi

### 1. Clone Repository

```bash
git clone <repository-url>
cd wikifau
```

### 2. Install Dependencies PHP

```bash
composer install
```

### 3. Install Dependencies Node.js

```bash
npm install
```

### 4. Setup Environment

```bash
# Copy file environment
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 5. Konfigurasi Database

Edit file `.env` dan sesuaikan konfigurasi database:

**Untuk SQLite (Development - Default):**

```env
DB_CONNECTION=sqlite
DB_DATABASE=/absolute/path/to/database/database.sqlite
```

**Untuk MySQL:**

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=wikifau
DB_USERNAME=root
DB_PASSWORD=
```

**Untuk PostgreSQL:**

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=wikifau
DB_USERNAME=postgres
DB_PASSWORD=
```

### 6. Setup Database

```bash
# Buat database SQLite (jika menggunakan SQLite)
touch database/database.sqlite

# Jalankan migration
php artisan migrate
```

### 7. Build Assets

```bash
# Build untuk production
npm run build

# Atau jalankan dalam mode development
npm run dev
```

### 8. Setup Storage Link (Opsional)

```bash
php artisan storage:link
```

## ⚙️ Konfigurasi

### Environment Variables

File `.env` berisi konfigurasi penting aplikasi. Pastikan untuk mengatur:

-   `APP_NAME` - Nama aplikasi
-   `APP_ENV` - Environment (local, staging, production)
-   `APP_KEY` - Application key (generate dengan `php artisan key:generate`)
-   `APP_DEBUG` - Debug mode (true untuk development, false untuk production)
-   `APP_URL` - URL aplikasi
-   `DB_*` - Konfigurasi database
-   `CACHE_DRIVER` - Driver cache (file, redis, dll)
-   `SESSION_DRIVER` - Driver session
-   `QUEUE_CONNECTION` - Connection queue

## 🏃 Menjalankan Aplikasi

### Development Mode

Jalankan semua service sekaligus (server, queue, vite):

```bash
composer run dev
```

Atau jalankan secara terpisah:

```bash
# Terminal 1: Laravel Server
php artisan serve

# Terminal 2: Queue Worker (jika menggunakan queue)
php artisan queue:work

# Terminal 3: Vite Dev Server
npm run dev
```

Aplikasi akan tersedia di: `http://localhost:8000`

### Production Mode

```bash
# Build assets
npm run build

# Optimize Laravel
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Jalankan server
php artisan serve
```

### Menggunakan Laravel Sail (Docker)

```bash
# Setup Sail
./vendor/bin/sail up -d

# Install dependencies
./vendor/bin/sail composer install
./vendor/bin/sail npm install

# Run migrations
./vendor/bin/sail artisan migrate

# Build assets
./vendor/bin/sail npm run build
```

## 🧪 Testing

Aplikasi menggunakan **Pest** sebagai testing framework.

### Menjalankan Semua Test

```bash
php artisan test
```

### Menjalankan Test Spesifik

```bash
# Test berdasarkan file
php artisan test tests/Feature/ExampleTest.php

# Test berdasarkan filter
php artisan test --filter=testName
```

### Menjalankan Test Unit

```bash
php artisan test --testsuite=Unit
```

### Menjalankan Test Feature

```bash
php artisan test --testsuite=Feature
```

## 📁 Struktur Proyek

```
wikifau/
├── app/                    # Application core
│   ├── Http/
│   │   └── Controllers/    # Controllers
│   ├── Models/             # Eloquent Models
│   └── Providers/         # Service Providers
├── bootstrap/              # Bootstrap files
├── config/                 # Configuration files
├── database/               # Database files
│   ├── migrations/        # Database migrations
│   ├── seeders/           # Database seeders
│   └── factories/         # Model factories
├── public/                 # Public assets
├── resources/              # Resources
│   ├── css/               # CSS files
│   ├── js/                # JavaScript files
│   └── views/             # Blade templates
│       ├── admin/         # Admin views
│       ├── frontend/      # Frontend views
│       └── layouts/       # Layout templates
├── routes/                 # Route definitions
│   ├── web.php            # Web routes
│   └── console.php        # Console routes
├── storage/                # Storage files
├── tests/                  # Test files
│   ├── Feature/           # Feature tests
│   └── Unit/              # Unit tests
├── vendor/                 # Composer dependencies
├── .env                    # Environment configuration
├── .env.example            # Environment template
├── composer.json           # PHP dependencies
├── package.json            # Node dependencies
├── phpunit.xml             # PHPUnit configuration
└── vite.config.js          # Vite configuration
```

## 🛠️ Perintah Berguna

### Artisan Commands

```bash
# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Optimize
php artisan optimize
php artisan config:cache
php artisan route:cache

# Database
php artisan migrate
php artisan migrate:fresh
php artisan migrate:rollback
php artisan db:seed

# Tinker
php artisan tinker
```

### Code Formatting

```bash
# Format code dengan Laravel Pint
vendor/bin/pint

# Format hanya file yang diubah
vendor/bin/pint --dirty
```

### NPM Commands

```bash
# Development mode
npm run dev

# Production build
npm run build
```

## 📝 Catatan Penting

1. **Environment File**: Jangan commit file `.env` ke repository. Gunakan `.env.example` sebagai template.

2. **Storage Permissions**: Pastikan folder `storage/` dan `bootstrap/cache/` memiliki permission write.

3. **Database**: Untuk development, SQLite sudah cukup. Untuk production, gunakan MySQL atau PostgreSQL.

4. **Assets**: Setelah mengubah file CSS/JS, jalankan `npm run build` atau `npm run dev` untuk melihat perubahan.

5. **Testing**: Pastikan semua test passing sebelum melakukan commit.

## 🔒 Security

-   Jangan expose `.env` file
-   Gunakan `APP_DEBUG=false` di production
-   Pastikan `APP_KEY` sudah di-generate
-   Gunakan HTTPS di production
-   Update dependencies secara berkala

## 📄 License

Aplikasi ini menggunakan [MIT License](https://opensource.org/licenses/MIT).

## 🤝 Kontribusi

Kontribusi sangat diterima! Silakan buat issue atau pull request.

## 📞 Support

Untuk pertanyaan atau bantuan, silakan buat issue di repository ini.

---

**Dibuat dengan ❤️ menggunakan Laravel 12**
