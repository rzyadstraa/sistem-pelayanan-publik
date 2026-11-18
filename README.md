<<<<<<< HEAD
# GEBOG SIPP

GEBOG SIPP adalah aplikasi Sistem Informasi Pelayanan Publik Kecamatan Gebog. Aplikasi ini membantu warga mengajukan permohonan layanan dan memantau prosesnya, serta membantu petugas mengelola layanan dan permohonan.

## Fitur

### Warga

- Mendaftar dan masuk menggunakan username atau NIK.
- Mengelola profil.
- Mengajukan permohonan layanan dan mengunggah dokumen pendukung.
- Melihat riwayat, status, dan jadwal permohonan.
- Mengunduh atau melihat dokumen hasil layanan.
- Memberikan ulasan untuk permohonan yang sudah selesai.

### Admin/petugas

- Melihat ringkasan permohonan.
- Memverifikasi permohonan, menyetujui atau menolak dengan alasan, dan menyelesaikan proses.
- Mengelola jenis layanan dan target waktu layanan (SLA).
- Membuat dan mengelola jadwal.
- Mengunggah dokumen hasil layanan.
- Melihat ulasan warga dan mengelola profil petugas.

Status permohonan yang digunakan: `MENUNGGU_VERIFIKASI`, `DIPROSES`, `SELESAI`, dan `DITOLAK`.

## Teknologi

- PHP 8.2 atau lebih baru
- Laravel 12
- MySQL atau MariaDB
- Composer
- Node.js dan npm
- Vite, Tailwind CSS, dan Alpine.js

## Menjalankan di komputer lokal

Jalankan perintah berikut dari folder proyek.

1. Pasang dependency PHP:

   ```bash
   composer install
   ```

2. Buat file konfigurasi lokal jika belum ada, lalu buat application key:

   ```powershell
   if (-not (Test-Path .env)) { Copy-Item .env.example .env }
   php artisan key:generate
   ```

3. Buat database MySQL, misalnya:

   ```sql
   CREATE DATABASE pkl_gebogsipp
   CHARACTER SET utf8mb4
   COLLATE utf8mb4_unicode_ci;
   ```

4. Atur koneksi database di `.env` sesuai pengaturan MySQL lokal:

   ```dotenv
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=pkl_gebogsipp
   DB_USERNAME=root
   DB_PASSWORD=password_mysql_anda
   ```

   Ganti username dan password sesuai konfigurasi MySQL di komputer Anda. Setelah mengubah `.env`, bersihkan konfigurasi yang tersimpan:

   ```bash
   php artisan config:clear
   ```

5. Buat tabel dan data awal:

   ```bash
   php artisan migrate --seed
   ```

   Seeder mengisi akun admin dan lima layanan contoh. Jalankan pada database baru/kosong; seeder mengosongkan data pengguna dan layanan sebelum mengisi data awal.

6. Siapkan akses file yang diunggah dan dependency frontend:

   ```bash
   php artisan storage:link
   npm install
   ```

7. Jalankan aplikasi:

   ```bash
   php artisan serve
   ```

   Buka `http://127.0.0.1:8000`. Untuk pengembangan frontend dengan hot reload, jalankan `npm run dev` di terminal terpisah. Untuk membuat asset production, jalankan `npm run build`.

## Akun awal

Setelah menjalankan seeder:

| Peran | Username | Password |
| --- | --- | --- |
| Admin | `admin` | `admin123` |

Akun ini hanya untuk pengembangan lokal. Ganti password sebelum aplikasi digunakan di lingkungan lain. Warga dapat membuat akun melalui halaman pendaftaran.

## Pengujian

Jalankan test aplikasi dengan:

```bash
php artisan test
```
=======
# sistem-pelayanan-publik
Gebog SIPP (Sistem Informasi Pelayanan Publik)
>>>>>>> 7d89a969757406119e2c187ec67361f2c172b491
