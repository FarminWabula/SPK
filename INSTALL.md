# Panduan Instalasi SPK MOORA (Laravel)

## Persyaratan Sistem

- PHP 8.2 atau lebih tinggi
- Composer
- Node.js & NPM
- PostgreSQL Client (opsional, untuk akses database)
- Web Server (Apache/Nginx) atau PHP built-in server

## Langkah-langkah Instalasi

### 1. Download Project

Download atau clone repository ini ke komputer Anda.

### 2. Install Dependencies PHP

Buka terminal di folder project dan jalankan:

```bash
composer install
```

### 3. Install Dependencies JavaScript

```bash
npm install
```

### 4. Konfigurasi Environment

File `.env` sudah dikonfigurasi dengan database Supabase. Pastikan konfigurasi sudah benar.

### 5. Generate Application Key

```bash
php artisan key:generate
```

### 6. Set Permission untuk Storage

Di Linux/Mac:
```bash
chmod -R 775 storage bootstrap/cache
```

Di Windows, pastikan folder `storage` dan `bootstrap/cache` memiliki write permission.

### 7. Build Assets

```bash
npm run build
```

### 8. Cek Instalasi (Opsional)

Jalankan script checker:
```bash
php install.php
```

### 9. Jalankan Aplikasi

Menggunakan PHP built-in server:
```bash
php artisan serve
```

Aplikasi akan berjalan di: `http://localhost:8000`

Atau gunakan web server (Apache/Nginx) dengan document root ke folder `public/`

## Login Default

Setelah instalasi selesai, gunakan akun berikut untuk login:

| Role | Username | Password |
|------|----------|----------|
| Admin | admin | password |
| Guru BK | guru_bk | password |

**PENTING:** Segera ubah password default setelah login pertama kali!

## Database

Database menggunakan PostgreSQL di Supabase dan sudah dikonfigurasi dengan:
- Tabel users, siswa, kriteria, penilaian, hasil_moora
- Data default (users dan kriteria)
- Row Level Security (RLS) policies

## Troubleshooting

### Error: Class not found
**Solusi:**
```bash
composer dump-autoload
```

### Error: Permission denied
**Solusi:**
```bash
chmod -R 775 storage bootstrap/cache
```

### Error: Database connection
**Solusi:**
- Periksa file `.env`
- Pastikan koneksi internet aktif (untuk Supabase)
- Verifikasi credentials database

### Error: Route not found
**Solusi:**
```bash
php artisan route:clear
php artisan cache:clear
```

## Struktur Aplikasi

```
spk-moora/
├── app/
│   ├── Http/Controllers/    # Controllers
│   ├── Models/               # Models
│   └── Services/             # Business Logic
├── config/                   # Configuration
├── database/migrations/      # Database schema
├── public/                   # Public assets & entry point
├── resources/
│   ├── views/                # Blade templates
│   ├── css/                  # Stylesheets
│   └── js/                   # JavaScript
├── routes/web.php           # Routes
└── .env                     # Environment config
```

## Fitur Utama

### Admin
- Kelola users (CRUD)
- Kelola data siswa (CRUD)
- Kelola kriteria penilaian (CRUD)
- Lihat hasil perhitungan MOORA

### Guru BK
- Input penilaian siswa per kriteria
- Proses perhitungan MOORA
- Lihat hasil & ranking siswa
- Lihat detail perhitungan

### Siswa
- Lihat profil dan nilai penilaian
- Lihat hasil rekomendasi jurusan (IPA/IPS)
- Lihat ranking dan skor akhir

## Metode MOORA

Sistem menggunakan metode MOORA dengan langkah:
1. Normalisasi nilai
2. Optimasi dengan bobot kriteria
3. Ranking berdasarkan nilai optimasi
4. Rekomendasi: 50% teratas → IPA, 50% terbawah → IPS

## Support

Jika mengalami masalah, periksa:
1. PHP error log
2. Laravel log di `storage/logs/laravel.log`
3. Browser console untuk error JavaScript

## Lisensi

Aplikasi ini dibuat untuk keperluan pendidikan dan pembelajaran.
