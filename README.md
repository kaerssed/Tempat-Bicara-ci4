# Tempat Bicara — Migrasi CodeIgniter 4

Projek ini adalah hasil pemindahan aplikasi Tempat Bicara dari PHP Native (PDO) ke pola MVC CodeIgniter 4 **4.7.6**. Tampilan halaman dashboard, tab, CSS, JavaScript, aset Sora, audio, dan alur interaksi utama dipertahankan sedekat mungkin dengan source asli.

## Isi migrasi

- Controller CI4: `Home`, `Auth`, `Api`, dan `DashboardAjax`.
- Model CI4 untuk tabel pengguna, chat, jurnal, mood, skrining, komunitas, musik, artikel, misi harian, dan catatan tidur.
- View CI4 untuk dashboard, autentikasi, check-in, seluruh tab, dan partials.
- Alias route `.php` lama agar request `fetch()` dan tautan JavaScript asli tetap kompatibel.
- Integrasi chatbot Groq dipindahkan ke konfigurasi `.env`; credential lama tidak disalin.
- Perbaikan mismatch kolom password, `user_id` pada posting komunitas, dan tabel `sleep_logs`.

## Persyaratan

- PHP 8.2 atau lebih baru.
- MariaDB 10.6+ / MySQL 8+.
- Ekstensi PHP aktif: `intl`, `mbstring`, `mysqli`, `curl`, `fileinfo`, dan `openssl`.
- Apache dengan `mod_rewrite` aktif (XAMPP) atau server PHP bawaan.

CI4 framework source sudah disertakan di folder `system/`, sehingga Composer bukan prasyarat untuk menjalankan salinan source ini. Pastikan ekstensi PHP yang disebutkan aktif.

## Instalasi di XAMPP

1. Ekstrak folder projek ke `C:\xampp\htdocs\tempat-bicara-ci4`.
2. Jalankan Apache dan MySQL dari XAMPP.
3. Buat database bernama `tempat_bicara` melalui phpMyAdmin.
4. Import file `database/tempat_bicara_ci4.sql`. File ini memuat data asli yang diberikan dan tambahan tabel `sleep_logs`.
5. Buka `.env`, sesuaikan `app.baseURL` dengan folder instalasi. Nilai bawaan:

   `http://localhost/tempat-bicara-ci4/public/`

6. Pastikan `database.default.username`, `database.default.password`, dan `database.default.port` cocok dengan pengaturan MySQL lokal.
7. Aktifkan ekstensi `intl`, `mbstring`, `mysqli`, dan `curl` di `php.ini`, lalu restart Apache.
8. Buka `http://localhost/tempat-bicara-ci4/public/`.

**Penting:** arahkan DocumentRoot/vhost ke folder `public/` untuk deployment. Jangan jadikan root projek sebagai DocumentRoot karena folder `app/`, `system/`, `writable/`, dan file konfigurasi harus tetap berada di luar web root.

## Instalasi memakai PHP built-in server

Ubah `app.baseURL` di `.env` menjadi `http://localhost:8080/`, lalu dari root projek jalankan:

```bash
php spark serve
```

Buka `http://localhost:8080/`.

## Konfigurasi chatbot dan OTP WhatsApp

- Isi `GROQ_API_KEY` di `.env` dengan API key Groq baru milik Anda. `GROQ_CHAT_MODEL` dapat disesuaikan dengan model yang tersedia pada akun/provider Anda.
- Isi `WA_GATEWAY_TOKEN` dengan token Fonnte baru untuk pengiriman OTP WhatsApp. Jika kosong, sistem memakai mode simulasi lokal dan menampilkan kode OTP pada respons.
- **Jangan mengunggah `.env` ke Git atau membagikan file ini ke publik.** Source PHP asli yang diunggah berisi credential API yang tertanam langsung di kode. Credential itu sengaja tidak dibawa ke hasil migrasi; segera cabut/rotasi API key dan token lama sebelum dipakai lagi.

## Database

- `database/tempat_bicara_asli.sql`: salinan SQL asli, tidak diubah.
- `database/tempat_bicara_ci4.sql`: SQL import yang disiapkan untuk migrasi, termasuk tabel `sleep_logs` yang diperlukan oleh formulir check-in lama.
- `database/upgrade_sleep_logs.sql`: jalankan hanya jika database asli sudah terlanjur diimpor dan Anda tidak ingin mengimpor ulang dump.

Jangan mengimpor `tempat_bicara_ci4.sql` di atas database yang sudah berisi data karena dump ini berisi data aplikasi asli.

## Catatan kompatibilitas dan pengujian

- Route lama `login.php`, `register.php`, `logout.php`, `checkin_mood.php`, `api/handler.php`, dan `api/dashboard_ajax.php` dipetakan ke controller CI4 untuk mengurangi perubahan frontend.
- Aksi change-password menggunakan kolom `users.password_hash` sesuai dump.
- Post komunitas menyimpan `user_id` agar sesuai dengan constraint `NOT NULL`/foreign key.
- Endpoint dan view telah diperiksa secara sintaks PHP. Eksekusi end-to-end perlu dilakukan di XAMPP dengan ekstensi PHP serta database yang sesuai; runtime container pembuat tidak menyediakan ekstensi `intl`, `mbstring`, dan `mysqli`, sehingga koneksi aplikasi langsung tidak dapat diuji di sini.
- Data akun, jurnal, dan riwayat chat pada dump tetap menjadi data asli. Gunakan backup database sebelum melakukan uji coba atau perubahan.
