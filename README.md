# Peer-Tutoring Platform

Aplikasi web platform **Peer-Tutoring** berbasis **Laravel**, **MySQL**, dan **Tailwind CSS** untuk memfasilitasi mahasiswa (Student) mencari tutor sebaya, mengajukan jadwal bimbingan, serta dikelola oleh Admin.

## Fitur Utama

### 1. Student
- Melihat **Direktori Tutor** beserta mata kuliah dan jadwal tersedia.
- Mengajukan permintaan *booking* sesi tutoring.
- Memantau status pengajuan di halaman **Jadwal Saya** (*pending*, *approved*, *rejected*, *completed*).

### 2. Tutor
- Melihat daftar **Permintaan Masuk** dari mahasiswa.
- Menyetujui (*approve*), menolak (*reject*), atau menandai sesi sebagai selesai (*completed*).

### 3. Admin
- **Kelola Mata Kuliah** (tambah & hapus data *subjects*).
- Memantau **Daftar Tutor** yang terdaftar beserta mata kuliah dan jadwalnya.

### 4. Dashboard Berbasis Role
- Menampilkan ringkasan statistik dan tombol pintas yang berbeda sesuai role pengguna yang sedang login.

## Tech Stack
- **Backend:** Laravel
- **Database:** MySQL (`peer_tutoring_db`)
- **Frontend:** Blade Template, Tailwind CSS, Vite

## Cara Instalasi Lokal
1. Clone repositori:
   ```bash
   git clone [https://github.com/Renotheo/peer-tutoring-platform.git](https://github.com/Renotheo/peer-tutoring-platform.git)
   cd peer-tutoring-platform
   ```
2. Install dependensi PHP & JS:
   ```bash
   composer install
   npm install
   ```
3. Salin file environment dan generate key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. Atur koneksi database MySQL (`peer_tutoring_db`) di file `.env`.
5. Jalankan migrasi dan seeder:
   ```bash
   php artisan migrate --seed
   ```
6. Build aset frontend dan jalankan server:
   ```bash
   npm run build
   php artisan serve
   ```

## Akun Demo
| Role | Email | Password |
| --- | --- | --- |
| **Admin** | `admin@kampus.ac.id` | `password` |
| **Tutor** | `tutor@kampus.ac.id` | `password` |
| **Student** | `student@kampus.ac.id` | `password` |