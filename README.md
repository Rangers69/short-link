# 🔗 Bitlytic — URL Shortener dengan Monetisasi Affiliate

Aplikasi **short link** dengan rekomendasi affiliate yang transparan, berbasis CodeIgniter 3 — dibungkus dalam Docker untuk deployment yang konsisten dan portabel.

![Dashboard Screenshot](docs/screenshot-dashboard.png)

---

## 📖 Tentang Project

**Bitlytic** adalah aplikasi web untuk memendekkan URL, menghitung klik, dan mengelola produk affiliate. Dibangun dengan CodeIgniter 3 (PHP 7.4) dan MySQL.

Project ini awalnya berjalan di environment lokal biasa (Laragon), kemudian **di-containerize dengan Docker** agar:
- ✅ Portabel — bisa dijalankan di OS manapun
- ✅ Konsisten — image yang sama untuk dev dan production
- ✅ Zero setup — tidak perlu install PHP/MySQL manual
- ✅ Mudah onboarding — 1 perintah untuk semua developer

---

## 🛠️ Tech Stack

| Layer | Teknologi |
|---|---|
| **Framework** | CodeIgniter 3.1.x |
| **Bahasa** | PHP 7.4 |
| **Web Server** | Apache 2.4 (dengan mod_rewrite) |
| **Database** | MySQL 5.7 |
| **Web UI DB** | phpMyAdmin 5.x |
| **Orkestrasi** | Docker Compose 3.8 |

---

## 🚀 Cara Menjalankan

### Prasyarat

- **Docker Desktop** sudah terinstall dan berjalan
- **Git** (untuk clone repo)

### Langkah-langkah

**1. Clone repository:**
```bash
git clone https://github.com/Rangers69/short-link.git
cd short-link
```

**Siapkan file `.env`:**
```bash
cp .env.example .env   # lalu isi DB_ROOT_PASSWORD
```

**2. Jalankan Docker Compose:**
```bash
docker compose up -d --build
```

Tunggu 2–5 menit untuk build pertama kali. Setelah selesai, 3 container akan berjalan:

```
✔ Container shortlink-db       Started
✔ Container shortlink-pma      Started
✔ Container shortlink-app      Started
```

Database dan data demo **diimpor otomatis** saat pertama kali dijalankan.

**3. Akses aplikasi:**
- 🌐 **Web App:** http://localhost:8082
- 🗄️ **phpMyAdmin:** http://localhost:8081

| Akun demo | Username | Password |
|---|---|---|
| Admin | `admin` | `admin-demo-123` |
| User | `demo` | `user-demo-123` |

> Akun demo hanya untuk lokal. Jangan dipakai di server.

### Menjalankan di Production

```bash
docker compose -f docker-compose.yml up -d --build
```

Mode ini memakai `CI_ENV=production`, tanpa phpMyAdmin, tanpa port database, dan **tanpa data demo** (impor struktur tabel sendiri, lalu buat akun admin dengan password kuat). Aplikasi hanya mendengarkan di `127.0.0.1:8082`, jadi pasang reverse proxy (HTTPS) di depannya dan sesuaikan `base_url`.

### Menghentikan Aplikasi

```bash
docker compose down          # Stop container (data tetap tersimpan)
docker compose down -v       # Stop + hapus semua data (fresh start)
```

---

## 📁 Struktur Project

```
short-link/
├── application/               # Kode utama CodeIgniter 3
│   ├── config/               # Konfigurasi (database, session, dll)
│   ├── controllers/          # Controller
│   ├── models/               # Model
│   └── views/                # View
├── system/                    # Core framework CodeIgniter
├── database/
│   └── shortlink.sql         # Struktur tabel + data demo
├── docs/                      # Screenshot & dokumentasi
│   └── screenshot-dashboard.png
├── Dockerfile                 # Image untuk PHP + Apache
├── docker-compose.yml         # Orkestrasi 3 service
├── .dockerignore              # File yang di-exclude dari image
├── .htaccess                  # Rewrite rules CodeIgniter
├── index.php                  # Front controller
└── README.md
```

---

## 🐳 Detail Arsitektur Docker

### Service 1: `app` (Aplikasi Web)

- **Image:** `php:7.4-apache` (custom build)
- **Port:** `8082 → 80`
- **Ekstensi PHP:** `mysqli`, `pdo`, `pdo_mysql`
- **Modul Apache:** `mod_rewrite` (aktif)
- **Volume:** `.` di-mount ke `/var/www/html` (live edit)

### Service 2: `db` (Database)

- **Image:** `mysql:5.7`
- **Port:** `3307 → 3306`
- **Volume:** `db_data` (persisten di `/var/lib/mysql`)
- **Env:** `MYSQL_ROOT_PASSWORD`, `MYSQL_DATABASE`

### Service 3: `phpmyadmin` (Web UI DB)

- **Image:** `phpmyadmin/phpmyadmin`
- **Port:** `8081 → 80`
- **Koneksi ke `db`** otomatis

### Diagram

```
                    ┌──────────────────────┐
    Browser ──────► │  localhost:8082      │
                    │  shortlink-app       │
                    │  (PHP 7.4 + Apache)  │
                    └──────────┬───────────┘
                               │
                               ▼
                    ┌──────────────────────┐
                    │  shortlink-db        │
                    │  (MySQL 5.7)         │
                    │  Volume: db_data     │
                    └──────────┬───────────┘
                               ▲
                               │
                    ┌──────────┴───────────┐
                    │  localhost:8081      │
                    │  shortlink-pma       │
                    │  (phpMyAdmin)        │
                    └──────────────────────┘
```

---

## 🔧 Konfigurasi Penting

### `application/config/database.php`

```php
'hostname' => getenv('DB_HOST'),
'username' => getenv('DB_USER'),
'password' => getenv('DB_PASS'),
'database' => getenv('DB_NAME'),
```

### `application/config/config.php`

```php
$config['sess_driver'] = 'database';        // session di DB, bukan file
$config['sess_save_path'] = 'ci_sessions';
```

---

## 🐛 Troubleshooting

### Port 8082 sudah dipakai?

Ganti port di `docker-compose.yml`:
```yaml
ports:
  - "${APP_BIND:-127.0.0.1}:8090:80"    # ganti ke port lain
```

### Error `mkdir(): Invalid path`

Session driver perlu diganti ke `database` (lihat `config.php` di atas).

### Error `Unknown collation: 'utf8mb4_0900_ai_ci'`

Ini karena MySQL 8 vs 5.7. Edit file `.sql` kamu, ganti semua:
- `utf8mb4_0900_ai_ci` → `utf8mb4_general_ci`

### Database kosong padahal sudah `docker compose up`

Data demo hanya diimpor saat volume database masih kosong. Import `database/shortlink.sql` lewat phpMyAdmin, atau jalankan `docker compose down -v` (**menghapus semua data**) lalu `up` lagi.

---

## 📸 Screenshot

### Dashboard Admin
![Dashboard](docs/screenshot-dashboard.png)

---

## 🎯 Fitur Utama

- 🔗 **Short link** — buat link pendek tanpa login
- 👤 **Dashboard user** — kode pendek kustom, judul, aktif/nonaktif, salin link
- 📊 **Hitung klik** per link
- 🛍️ **Produk affiliate** — tambah, aktifkan/nonaktifkan, kategori otomatis
- 📱 **Statistik affiliate** — device dan referrer terakhir per produk
- 🛍️ **Produk kreator per link** — nama, foto, link Shopee, hitungan tampil dan klik; paket gratis berbagi 1 dari 4 rekomendasi
- 💡 **Rekomendasi transparan** — setiap klik ke-4 tampil halaman berlabel affiliate; pengunjung memilih sendiri

**Belum selesai:** halaman Statistik dan Profil user.

## 🔒 Keamanan

- Konfigurasi Docker terpisah untuk development dan production
- Kredensial database lewat `.env`
- Password di-hash dengan bcrypt, halaman admin hanya untuk role admin
- File internal diblokir lewat `.htaccess`

---

## 📌 Changelog

### v1.0.0 — Dockerized
- Containerize aplikasi ke Docker Compose
- Migrasi session dari file ke database
- Setup phpMyAdmin sebagai service terpisah

---

## 📄 Lisensi

MIT License — silakan dipakai dan dimodifikasi.

---

## 👨‍💻 Author

**Ahmad Widodo**
- GitHub: [@ahmadwidodo](https://github.com/Rangers69)