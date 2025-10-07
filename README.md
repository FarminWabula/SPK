# Sistem Penilaian Kinerja - Metode MOORA (Laravel)

Sistem Pendukung Keputusan untuk menentukan rekomendasi jurusan siswa menggunakan metode MOORA (Multi-Objective Optimization on the basis of Ratio Analysis).

## Teknologi yang Digunakan

- **Framework:** Laravel 10
- **Database:** PostgreSQL (Supabase)
- **Frontend:** Bootstrap 5, Blade Template
- **PHP:** 8.1+

## Fitur Utama

### 1. Role Admin
- Kelola data users (Admin, Guru BK, Siswa)
- Kelola data siswa
- Kelola kriteria penilaian
- Lihat hasil perhitungan MOORA
- Cetak laporan PDF

### 2. Role Guru BK
- Input penilaian siswa untuk setiap kriteria
- Jalankan proses perhitungan MOORA
- Lihat hasil dan ranking siswa
- Lihat detail perhitungan per siswa
- Cetak laporan PDF

### 3. Role Siswa
- Melihat hasil rekomendasi jurusan (IPA/IPS)
- Melihat ranking dan skor akhir
- Melihat detail penilaian

## Kriteria Penilaian Default

1. **C1 - Nilai Rata-rata Rapor** (Bobot: 0.25, Benefit)
2. **C2 - Nilai Matematika** (Bobot: 0.20, Benefit)
3. **C3 - Nilai IPA/Biologi** (Bobot: 0.20, Benefit)
4. **C4 - Minat Siswa** (Bobot: 0.15, Benefit)
5. **C5 - Kehadiran** (Bobot: 0.20, Benefit)

## Cara Instalasi

### 1. Persiapan

Pastikan Anda sudah menginstall:
- PHP 8.1 atau lebih tinggi
- Composer
- PostgreSQL Client (jika ingin akses database lokal)

### 2. Clone/Download Project

Download atau clone project ini ke komputer Anda.

### 3. Install Dependencies

Jalankan perintah berikut di terminal:
```bash
composer install
npm install
```

### 4. Konfigurasi Environment

File `.env` sudah dikonfigurasi untuk menggunakan Supabase. Database sudah siap digunakan dengan data default.

### 5. Generate Application Key

```bash
php artisan key:generate
```

### 6. Build Assets

```bash
npm run build
```

### 7. Jalankan Aplikasi

Gunakan PHP built-in server:
```bash
php artisan serve
```

Atau gunakan Laravel Valet, Laragon, atau web server lainnya.

Akses aplikasi di browser:
```
http://localhost:8000
```

## Akun Default

Setelah import database, Anda bisa login dengan akun berikut:

| Role | Username | Password |
|------|----------|----------|
| Admin | admin | password |
| Guru BK | guru_bk | password |
| Siswa | siswa1 | password |

**PENTING:** Segera ubah password default setelah login pertama kali!

## Alur Penggunaan Sistem

### Untuk Guru BK:

1. **Login** dengan akun Guru BK
2. **Input Penilaian:**
   - Pilih menu "Input Penilaian"
   - Pilih siswa dari daftar
   - Masukkan nilai untuk setiap kriteria
   - Simpan penilaian
3. **Proses MOORA:**
   - Pilih menu "Proses MOORA"
   - Klik tombol "Proses Perhitungan MOORA"
   - Sistem akan menghitung dan menghasilkan ranking
4. **Lihat Hasil:**
   - Pilih menu "Hasil & Ranking"
   - Lihat ranking dan rekomendasi jurusan setiap siswa
   - Klik "Detail" untuk melihat perhitungan lengkap
5. **Cetak Laporan:**
   - Pilih menu "Laporan"
   - Klik "Cetak PDF"

### Untuk Siswa:

1. **Login** dengan akun siswa
2. **Dashboard** akan menampilkan:
   - Profil siswa
   - Nilai penilaian per kriteria
   - Hasil rekomendasi jurusan
   - Ranking dan skor akhir

### Untuk Admin:

1. **Login** dengan akun admin
2. **Kelola Data:**
   - Kelola users (tambah/edit/hapus)
   - Kelola siswa
   - Kelola kriteria penilaian
3. **Monitoring:**
   - Lihat semua hasil perhitungan
   - Cetak laporan

## Struktur Folder Laravel

```
spk-moora/
├── app/
│   ├── Http/
│   │   ├── Controllers/    # AdminController, GuruBKController, SiswaController
│   │   └── Middleware/     # RoleMiddleware
│   ├── Models/             # User, Siswa, Kriteria, Penilaian, HasilMoora
│   └── Services/           # MooraService (logika perhitungan)
├── config/                 # Konfigurasi Laravel
├── database/
│   └── migrations/         # Database schema (Supabase)
├── public/                 # Entry point aplikasi
├── resources/
│   ├── views/              # Blade templates (Admin, Guru BK, Siswa)
│   ├── css/
│   └── js/
├── routes/
│   └── web.php            # Route definitions
└── .env                   # Environment configuration
```

## Metode MOORA

### Langkah-langkah Perhitungan:

1. **Normalisasi**
   - Rumus: xij* = xij / √(Σxij²)
   - Menormalkan nilai setiap kriteria

2. **Optimasi**
   - Rumus: Yi = Σ(wj × xij*) benefit - Σ(wj × xij*) cost
   - Mengalikan dengan bobot dan menghitung benefit-cost

3. **Ranking**
   - Mengurutkan berdasarkan nilai Yi tertinggi

4. **Rekomendasi**
   - 50% teratas → IPA
   - 50% terbawah → IPS

## Troubleshooting

### Error: Class not found
**Solusi:** Jalankan `composer dump-autoload` atau `composer install`

### Error: Database connection
**Solusi:** Periksa konfigurasi database di file `.env` dan pastikan koneksi ke Supabase berjalan

### Error: Permission denied
**Solusi:**
```bash
chmod -R 775 storage bootstrap/cache
```

### Hasil perhitungan tidak muncul
**Solusi:**
- Pastikan siswa sudah dinilai untuk semua kriteria
- Jalankan ulang proses MOORA dari menu Guru BK

### Error 404 Not Found
**Solusi:**
- Pastikan file `.htaccess` ada di folder `public/`
- Jika menggunakan PHP built-in server, gunakan `php artisan serve`

## Pengembangan

Aplikasi ini menggunakan Laravel Framework. Untuk pengembangan lebih lanjut:

1. Tambah kriteria baru melalui menu Admin → Kelola Kriteria
2. Sesuaikan bobot kriteria sesuai kebutuhan (total harus = 1)
3. Modifikasi logika rekomendasi di `app/Services/MooraService.php`
4. Tambah fitur baru dengan membuat Controller dan View di Laravel
5. Gunakan Eloquent ORM untuk query database

## Lisensi

Aplikasi ini dibuat untuk keperluan pendidikan dan pembelajaran.

## Kontak & Support

Jika ada pertanyaan atau butuh bantuan, silakan hubungi administrator sistem.

## Fitur Laravel yang Digunakan

- **Eloquent ORM** untuk interaksi database
- **Blade Template Engine** untuk view
- **Middleware** untuk role-based access control
- **Service Layer** untuk logika bisnis (MooraService)
- **Migration** untuk schema database (Supabase)
- **Routing** dengan named routes
- **Authentication** dengan Laravel Auth

---

**Selamat Menggunakan Sistem SPK MOORA dengan Laravel!**
