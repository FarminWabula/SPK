# Sistem Penilaian Kinerja Guru Honorer - Metode MOORA

Sistem Pendukung Keputusan untuk menentukan rekomendasi jurusan siswa menggunakan metode MOORA (Multi-Objective Optimization on the basis of Ratio Analysis).

## Teknologi yang Digunakan

- **Backend:** PHP Native (Procedural & OOP)
- **Database:** MySQL
- **Frontend:** Bootstrap 5, HTML, CSS
- **Server:** Laragon (XAMPP/WAMP juga bisa)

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
- Laragon (atau XAMPP/WAMP)
- PHP 7.4 atau lebih tinggi
- MySQL 5.7 atau lebih tinggi

### 2. Ekstrak File

Ekstrak folder `spk-moora` ke dalam folder `htdocs` di Laragon:
```
C:\laragon\www\spk-moora
```

### 3. Import Database

1. Buka Laragon dan start Apache & MySQL
2. Buka phpMyAdmin (http://localhost/phpmyadmin)
3. Buat database baru dengan nama `spk_moora`
4. Import file `database.sql` yang ada di folder `spk-moora`
   - Klik database `spk_moora`
   - Pilih tab "Import"
   - Pilih file `database.sql`
   - Klik "Go"

### 4. Konfigurasi Database (Opsional)

Jika perlu mengubah konfigurasi database, edit file:
```
spk-moora/config/database.php
```

Ubah sesuai dengan setting MySQL Anda:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'spk_moora');
```

### 5. Akses Aplikasi

Buka browser dan akses:
```
http://localhost/spk-moora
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

## Struktur Folder

```
spk-moora/
├── admin/              # Halaman untuk Admin
├── guru_bk/           # Halaman untuk Guru BK
├── siswa/             # Halaman untuk Siswa
├── config/            # Konfigurasi database dan aplikasi
├── includes/          # File header dan footer
├── library/           # Library MOORA
├── assets/            # CSS, JS, dan file statis
├── database.sql       # File SQL database
├── index.php          # Halaman utama
├── login.php          # Halaman login
└── logout.php         # Proses logout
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

### Error: Access Denied for user
**Solusi:** Periksa username dan password MySQL di `config/database.php`

### Error: Database tidak ditemukan
**Solusi:** Pastikan database `spk_moora` sudah dibuat dan file `database.sql` sudah diimport

### Halaman blank/error 500
**Solusi:**
- Pastikan PHP extensions mysqli sudah aktif
- Cek file error.log di Laragon
- Pastikan semua file memiliki permission yang benar

### Hasil perhitungan tidak muncul
**Solusi:**
- Pastikan siswa sudah dinilai untuk semua kriteria
- Jalankan ulang proses MOORA dari menu Guru BK

## Pengembangan

Aplikasi ini menggunakan PHP Native tanpa framework. Untuk pengembangan lebih lanjut:

1. Tambah kriteria baru melalui menu Admin → Kelola Kriteria
2. Sesuaikan bobot kriteria sesuai kebutuhan (total harus = 1)
3. Modifikasi logika rekomendasi di file `library/moora.php`

## Lisensi

Aplikasi ini dibuat untuk keperluan pendidikan dan pembelajaran.

## Kontak & Support

Jika ada pertanyaan atau butuh bantuan, silakan hubungi administrator sistem.

---

**Selamat Menggunakan Sistem Penilaian Kinerja Guru Honorer!**
