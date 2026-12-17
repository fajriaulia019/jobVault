# JobVault — Personal Job Archive

> **JobVault** adalah aplikasi web untuk menyimpan dan mengelola informasi lowongan kerja serta riwayat lamaran pekerjaan secara terpusat. Aplikasi ini membantu Anda mengelola proses pencarian kerja tanpa perlu mengandalkan ingatan pribadi.

## 🎯 Mengapa JobVault Dibuat?

### Problem Statement

Dalam proses mencari pekerjaan, sering kali kita mengalami kesulitan:

1. **Lupa Riwayat Lamaran** — Sulit mengingat perusahaan dan posisi apa saja yang sudah pernah dilamar
2. **Informasi Lowongan Hilang** — Job description dan requirements tidak dapat diakses lagi karena lowongan telah ditutup, kedaluwarsa, atau dihapus dari platform sumbernya
3. **Kehilangan Konteks** — Ketika menerima undangan interview setelah berminggu-minggu atau berbulan-bulan sejak melamar, sulit mengingat detail lowongan tersebut
4. **Tidak Terorganisir** — Informasi lowongan tersebar di berbagai platform (LinkedIn, JobStreet, Glints, email, dll) tanpa sistem terpusat

### Solusi

JobVault menyediakan tempat penyimpanan terpusat untuk:
- Menyimpan snapshot lengkap informasi lowongan (job description, requirements, dll)
- Melacak status setiap lamaran dari awal hingga akhir
- Mencari kembali riwayat lowongan dengan mudah
- Memantau deadline lamaran yang mendekat
- Mengelola catatan pribadi untuk setiap lowongan

**Prinsip Utama:** *JobVault bukan aplikasi untuk mengingat lamaran kerja, melainkan aplikasi yang memungkinkan penggunanya berhenti mengandalkan ingatan untuk mengelola lamaran kerja.*

---

## ✨ Fitur Utama

### 1. **Job Listing Archive**
Simpan informasi lowongan kerja secara lengkap:
- Nama perusahaan & posisi pekerjaan
- Deskripsi pekerjaan (job description)
- Persyaratan (requirements)
- Lokasi kerja
- Platform sumber & URL asli lowongan
- Tanggal ditemukan & deadline lamaran
- Catatan pribadi

### 2. **Application Progress Tracking**
Lacak status setiap lamaran dengan 8 tahapan:
- **Saved** — Lowongan ditemukan dan diarsipkan
- **Interested** — Tertarik untuk melamar
- **Applied** — Lamaran sudah dikirim
- **Assessment** — Sedang menjalani tahap tes
- **Interview** — Sedang menjalani tahap wawancara
- **Offered** — Mendapatkan penawaran pekerjaan
- **Rejected** — Lamaran ditolak
- **Withdrawn** — Membatalkan proses lamaran

### 3. **Search & Filter**
Temukan kembali arsip lowongan dengan mudah:
- Cari berdasarkan nama perusahaan atau posisi
- Filter berdasarkan status lamaran
- Filter berdasarkan platform sumber
- Hasil pencarian real-time

### 4. **Dashboard**
Halaman utama yang menampilkan:
- Total lowongan yang diarsipkan
- Jumlah lowongan yang sudah dilamar
- Jumlah lowongan dalam proses
- Ringkasan status semua lamaran
- Deadline yang mendekat dengan peringatan visual
- Daftar lowongan terbaru

### 5. **Deadline Alert System**
Sistem peringatan otomatis untuk deadline lamaran:
- **Normal** (>7 hari)
- **Pengingat** (4-7 hari) — Warna kuning
- **Peringatan** (1-3 hari) — Warna orange
- **Peringatan Tinggi** (<24 jam) — Warna merah
- **Kedaluwarsa** (terlewat) — Ditandai sebagai expired

### 6. **Persistent Storage**
- Informasi lowongan tetap tersedia meskipun URL sumber sudah tidak aktif
- Data tersimpan di database, bukan hanya mengandalkan link eksternal
- Snapshot informasi disimpan saat pertama kali diarsipkan

---

## 🛠️ Tech Stack

- **Framework:** Laravel 13
- **Frontend:** Blade + Tailwind CSS 4
- **Database:** MySQL
- **Build Tool:** Vite
- **PHP Version:** 8.5+

---

## 📦 Instalasi

### Prasyarat

- PHP 8.5 atau lebih tinggi
- Composer
- MySQL/MariaDB
- Node.js & NPM

### Langkah Instalasi

1. **Clone Repository**
   ```bash
   git clone <repository-url>
   cd job_vault
   ```

2. **Install Dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Setup Environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Konfigurasi Database**
   
   Edit file `.env` dan sesuaikan dengan konfigurasi database Anda:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=job_vault
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Buat Database**
   ```bash
   mysql -u root -e "CREATE DATABASE job_vault;"
   ```

6. **Jalankan Migration**
   ```bash
   php artisan migrate
   ```

7. **Seed Data Dummy (Opsional)**
   ```bash
   php artisan db:seed --class=JobListingSeeder
   ```

8. **Build Assets**
   ```bash
   npm run build
   ```

9. **Jalankan Development Server**
   ```bash
   php artisan serve
   ```

Aplikasi akan berjalan di `http://127.0.0.1:8000`

---

## 🚀 Cara Penggunaan

### Menambah Lowongan Baru

1. Klik tombol **"Tambah Lowongan"** di navigation bar atau dashboard
2. Isi form dengan informasi lowongan:
   - Nama perusahaan dan posisi (wajib)
   - Copy-paste job description dan requirements lengkap (wajib)
   - Tambahkan informasi tambahan seperti lokasi, sumber, URL, deadline
   - Tambahkan catatan pribadi jika perlu
3. Klik **"Simpan Lowongan"**

### Memperbarui Status Lamaran

1. Buka detail lowongan yang ingin diperbarui
2. Klik tombol **"Edit"**
3. Ubah status lamaran sesuai perkembangan terkini
4. Jika mengubah status menjadi "Applied", tanggal lamaran akan otomatis tercatat
5. Klik **"Perbarui Lowongan"**

### Mencari Riwayat Lamaran

1. Buka halaman **"Arsip Lowongan"**
2. Gunakan search box untuk mencari nama perusahaan atau posisi
3. Gunakan filter untuk menyaring berdasarkan status atau platform sumber
4. Klik pada lowongan untuk melihat detail lengkap

### Memantau Deadline

1. Dashboard menampilkan semua deadline yang mendekat
2. Lowongan dengan deadline <7 hari akan ditampilkan dengan warna peringatan
3. Peringatan hanya muncul untuk lowongan yang belum dilamar
4. Setelah status berubah menjadi "Applied", peringatan deadline akan hilang

---

## 📁 Struktur Project

```
job_vault/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── DashboardController.php
│   │   │   └── JobListingController.php
│   │   └── Requests/
│   │       ├── StoreJobListingRequest.php
│   │       └── UpdateJobListingRequest.php
│   └── Models/
│       └── JobListing.php
├── database/
│   ├── factories/
│   │   └── JobListingFactory.php
│   ├── migrations/
│   │   └── 2026_12_17_080743_create_job_listings_table.php
│   └── seeders/
│       └── JobListingSeeder.php
├── resources/
│   ├── css/
│   │   └── app.css
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php
│       ├── job-listings/
│       │   ├── index.blade.php
│       │   ├── create.blade.php
│       │   ├── show.blade.php
│       │   └── edit.blade.php
│       └── dashboard.blade.php
└── routes/
    └── web.php
```

---

## 🤝 Contributing

Aplikasi ini dibuat untuk kebutuhan personal. Jika Anda ingin berkontribusi:

1. Fork repository
2. Buat feature branch (`git checkout -b feature/amazing-feature`)
3. Commit perubahan (`git commit -m 'Add amazing feature'`)
4. Push ke branch (`git push origin feature/amazing-feature`)
5. Buat Pull Request

---

## 📝 License

Aplikasi ini dibuat untuk kebutuhan personal. Silakan gunakan dan modifikasi sesuai kebutuhan Anda.

---

## 🙏 Acknowledgments

- Dibangun dengan [Laravel 13](https://laravel.com)
- Styling menggunakan [Tailwind CSS 4](https://tailwindcss.com)
- Dikembangkan dengan bantuan [Laravel Boost](https://laravel.com/docs/ai)

---

**Version:** 1.0.0  
**Last Updated:** 17 Desember 2026
