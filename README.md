# HIMASIKOM Profile Website

Website company profile resmi **Himpunan Mahasiswa Sistem Komputer (HIMASIKOM) Universitas Raharja** yang dibangun menggunakan **Laravel 9 (PHP 8.3 / target 8.3.37)**. Website ini berfungsi sebagai portal informasi publik organisasi, pendaftaran event, katalog prestasi & karya mahasiswa, serta terintegrasi dengan Portal Admin internal melalui Webhook REST API.

---

## 📋 Tech Stack

| Layer | Teknologi |
|-------|-----------|
| **Backend** | Laravel 9.52, PHP 8.3 (`^8.3`, kompatibel penuh dengan PHP 8.3.37) |
| **Frontend** | Blade, Bootstrap 5.3, Bootstrap Icons 1.11, AOS, Custom Design System (`Navy + White`) |
| **Database** | MySQL 8.0 (SQLite in-memory untuk automated test) |
| **Font** | Plus Jakarta Sans (Bunny Fonts CDN) |
| **Cache** | File / Redis |
| **Server (Prod)** | Nginx, PHP-FPM 8.3 (8.3.37), SSL/HTTPS (Let's Encrypt) |

---

## 🗂️ Struktur Direktori Utama

```text
himasikomprofile/
├── app/
│   ├── Exceptions/Handler.php
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Api/
│   │   │   │   ├── ContentController.php   # Public read-only API (/api/v1/*)
│   │   │   │   └── WebhookController.php   # Sinkronisasi data dari Portal Admin
│   │   │   └── Public/
│   │   │       ├── HomeController.php
│   │   │       ├── AboutController.php
│   │   │       ├── EventController.php     # Event & registrasi tiket peserta
│   │   │       ├── PrestasiController.php  # Katalog prestasi & pencapaian
│   │   │       ├── ProgramController.php
│   │   │       ├── ProjectController.php
│   │   │       ├── NewsController.php
│   │   │       ├── GalleryController.php
│   │   │       ├── ContactController.php
│   │   │       ├── SearchController.php
│   │   │       └── SitemapController.php
│   │   ├── Middleware/ApiKeyMiddleware.php # Validasi X-API-Key constant-time
│   │   └── Requests/ContactRequest.php
│   ├── Models/                             # 14 Model Eloquent
│   └── Providers/
├── config/
│   ├── database.php                        # Primary DB & optional Portal DB
│   └── himasikom.php                       # Konfigurasi organisasi, SEO, upload, cache
├── database/
│   ├── migrations/                         # Skema tabel lengkap
│   └── seeders/                            # Seeder idempotent (aman dijalankan ulang)
├── public/
│   └── assets/                             # CSS design system, JS interaktif, & aset gambar
├── resources/views/
│   ├── layouts/app.blade.php               # Master layout + SEO/OpenGraph/Twitter meta
│   ├── components/layout/                  # Navbar & Footer
│   ├── pages/                              # Halaman publik (home, about, events, news, dll.)
│   ├── errors/404.blade.php
│   └── sitemap.blade.php
├── routes/
│   ├── web.php
│   └── api.php
├── tests/Feature/ExampleTest.php           # Automated feature & webhook tests
├── nginx.conf                              # Konfigurasi Nginx produksi
├── deploy.sh                               # Script auto-deployment VPS
└── .env.example                            # Template environment bersih & aman
```

---

## ⚡ Instalasi Lokal

```bash
# 1. Clone repository
git clone <REPO_URL> himasikomprofile
cd himasikomprofile

# 2. Install dependencies PHP
composer install

# 3. Salin environment & generate application key
cp .env.example .env
php artisan key:generate

# 4. Sesuaikan kredensial database di .env, lalu jalankan migrasi & seeder
php artisan migrate --seed

# 5. Buat symlink storage publik
php artisan storage:link

# 6. Jalankan server lokal
php artisan serve
```

---

## 🧪 Menjalankan Pengujian (Automated Tests)

Test suite dikonfigurasi menggunakan SQLite `:memory:` sehingga tidak mengganggu database lokal Anda:

```bash
./vendor/bin/phpunit
```

---

## 🔌 Dokumentasi REST API & Webhook

### 1. Portal Sync Webhooks (Membutuhkan Header `X-API-Key`)

Seluruh request wajib menyertakan header:
```http
X-API-Key: <PORTAL_API_KEY>
```

| Method | Endpoint | Deskripsi |
|--------|----------|-----------|
| `POST` | `/api/webhook/news/sync` | Buat/perbarui/hapus berita (`action: create\|update\|delete`) |
| `POST` | `/api/webhook/news/delete` | Hapus berita berdasarkan `portal_id` |
| `POST` | `/api/webhook/projects/sync` | Sinkronisasi hasil project |
| `POST` | `/api/webhook/programs/sync` | Sinkronisasi program kerja |
| `POST` | `/api/webhook/events/sync` | Sinkronisasi event & kegiatan |
| `POST` | `/api/webhook/prestasi/sync` | Sinkronisasi data prestasi |
| `POST` | `/api/webhook/gallery/sync` | Sinkronisasi dokumentasi galeri |
| `POST` | `/api/webhook/team/sync` | Sinkronisasi pengurus organisasi |
| `POST` | `/api/webhook/banners/sync` | Sinkronisasi banner/ticker beranda |
| `POST` | `/api/webhook/settings/sync` | Sinkronisasi key-value pengaturan situs |
| `POST` | `/api/webhook/statistics/sync` | Sinkronisasi statistik organisasi |

### 2. Public Content API (Read-Only, Cached)

| Method | Endpoint | Deskripsi |
|--------|----------|-----------|
| `GET` | `/api/health` | Status kesehatan layanan API |
| `GET` | `/api/v1/news` | Daftar berita terpublikasi |
| `GET` | `/api/v1/news/{slug}` | Detail artikel berita |
| `GET` | `/api/v1/projects` | Daftar project aktif |
| `GET` | `/api/v1/programs` | Daftar program kerja aktif |
| `GET` | `/api/v1/events` | Daftar event aktif |
| `GET` | `/api/v1/prestasi` | Daftar prestasi aktif |
| `GET` | `/api/v1/statistics` | Statistik organisasi |

---

## 🌐 Daftar Rute Publik

| URL | Fitur |
|-----|-------|
| `/` | Beranda |
| `/tentang` | Profil Organisasi |
| `/tentang/visi-misi` | Visi & Misi |
| `/tentang/struktur-organisasi` | Struktur Kepengurusan (Filter lintas periode) |
| `/tentang/sejarah` | Sejarah & Tonggak Perkembangan |
| `/event` & `/event/{slug}` | Daftar Event, Detail, & Formulir Pendaftaran Tiket |
| `/program-kerja` & `/program-kerja/{slug}` | Program Kerja & Dokumentasi Kegiatan |
| `/hasil-project` & `/hasil-project/{slug}` | Portofolio Project Mahasiswa |
| `/prestasi` & `/prestasi/{slug}` | Katalog Prestasi (Filter tingkat & tahun) |
| `/berita` & `/berita/{slug}` | Berita, Pencarian Berita, & Filter Kategori |
| `/galeri` | Galeri Dokumentasi + Lightbox |
| `/kontak` | Formulir Kontak (Rate-limited) |
| `/cari` | Pencarian Global (Berita, Event, Proker, Project, Prestasi) |
| `/sitemap.xml` & `/robots.txt` | SEO Sitemap XML & Robots.txt Dinamis |

---

## 🔒 Checklist Keamanan Sebelum Deploy / Push ke GitHub

1. **Jangan pernah commit `.env`:** File `.gitignore` sudah dikonfigurasi menolak `.env`, `.env.*`, file log, cache runtime (`storage/framework/cache/data/*`), dump database (`*.sql`), dan kunci sertifikat (`*.pem`, `*.key`).
2. **Produksi (`.env` di server):**
   - Pastikan `APP_ENV=production` dan `APP_DEBUG=false`
   - Pastikan `TELESCOPE_ENABLED=false`
   - Isi `PORTAL_API_KEY` dengan string acak minimal 32 karakter (misal: `openssl rand -hex 32`).

### Push Pertama ke GitHub

```bash
git init -b main
git add .
git status   # Pastikan .env dan file sensitif tidak muncul di daftar staged
git commit -m "Initial clean release of HIMASIKOM Profile Website"
git remote add origin <GITHUB_REPO_URL>
git push -u origin main
```
