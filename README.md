# GEBOG SIPP

**Sistem Informasi Pelayanan Publik Kecamatan Gebog, Kabupaten Kudus.** Warga mengajukan permohonan layanan administrasi (KTP, KK, SKTM, dan lainnya) secara online, memantau statusnya, lalu mengunduh dokumen hasil. Petugas kecamatan memverifikasi, memproses, dan memantau ketepatan waktu layanan (SLA) dari satu dashboard.

Dibuat sebagai proyek Praktik Kerja Lapangan (PKL).

## Alur permohonan

```
Warga daftar (NIK) ─► Ajukan permohonan + dokumen pendukung (wajib) ─► MENUNGGU_VERIFIKASI
                                                                           │
                       Petugas memeriksa dokumen ──────────────────────────┤
                                                                           ├─► DITOLAK + alasan ─► warga "Ajukan Ulang"
                                                                           └─► DIPROSES (SLA mulai dihitung)
                                                                                  │
                       Petugas unggah dokumen hasil + nomor surat ────────────────┘
                                                                                  ▼
                                                    SELESAI ─► warga unduh dokumen ─► warga beri ulasan
```

- Status hanya bisa berpindah sesuai alur di atas. Setiap perubahan dicatat di riwayat status dan dikunci di database, sehingga klik ganda tidak membuat data ganda.
- Permohonan baru bisa **SELESAI** bersamaan dengan diunggahnya dokumen hasil, jadi warga tidak pernah melihat status selesai tanpa dokumen.
- Setelah mengubah status, petugas mendapat tombol **Kabari via WhatsApp** berisi pesan yang sudah disiapkan untuk warga.
- **Jadwal konsultasi** (video call atau chat WhatsApp) bersifat opsional untuk permohonan yang masih berjalan, dan otomatis dibatalkan bila permohonan selesai atau ditolak.

## Fitur

### Warga

- Mendaftar dan masuk menggunakan username atau NIK.
- Mengajukan permohonan dengan minimal satu dokumen pendukung (PDF/JPG/PNG).
- Memantau status, riwayat, alasan penolakan, dan jadwal konsultasi.
- Mengajukan ulang permohonan yang ditolak dengan layanan yang sudah terpilih.
- Melihat dan mengunduh dokumen hasil layanan.
- Memberikan ulasan untuk permohonan yang sudah selesai.
- Mengelola profil (NIK, nama, alamat, nomor WhatsApp, password).

### Petugas (admin)

- Dashboard ringkasan permohonan.
- Verifikasi permohonan: setujui, atau tolak dengan alasan yang terlihat oleh warga.
- Proses permohonan dengan penanda SLA (**hari kerja** sejak disetujui) dan checklist proses.
- Menyelesaikan permohonan sekaligus mengunggah dokumen hasil; dokumen tambahan bisa diunggah kemudian.
- Mengelola jenis layanan dan target waktunya (SLA).
- Mengelola jadwal konsultasi, melihat ulasan warga, dan mengelola profil petugas.

### Keamanan data

- Dokumen warga (dokumen pendukung dan hasil) disimpan di penyimpanan privat dan hanya bisa dibuka oleh petugas atau warga pemilik permohonan.
- Akses halaman dibatasi per peran (`ADMIN` / `WARGA`).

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

   Dokumen warga (dokumen pendukung dan hasil layanan) disimpan privat di `storage/app/private` dan hanya bisa dibuka oleh admin atau warga pemilik permohonan. Jika database Anda berisi data lama yang filenya masih di `storage/app/public`, pindahkan sekali dengan:

   ```bash
   php artisan documents:make-private
   ```

7. Jalankan aplikasi:

   ```bash
   npm run dev
   ```

   Perintah ini menjalankan server Laravel dan Vite (hot reload) sekaligus dalam satu terminal. Buka `http://127.0.0.1:8000`, lalu tekan `Ctrl+C` untuk menghentikan keduanya. Untuk menjalankan Vite saja, gunakan `npm run vite`. Untuk membuat asset production, jalankan `npm run build`.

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

Test memakai SQLite in-memory, jadi tidak menyentuh database MySQL lokal. Cakupannya meliputi login dengan username/NIK, pendaftaran warga, alur status permohonan (termasuk perpindahan status yang tidak sah), dokumen wajib, perhitungan SLA hari kerja, akses dokumen privat, jadwal konsultasi, dan sinkronisasi NIK di profil.
