# Taskora

Taskora adalah aplikasi manajemen tugas pribadi berbasis CodeIgniter 4 dan MySQL. Antarmukanya berbahasa Indonesia dan setiap akun hanya dapat mengakses tugas serta catatannya sendiri.

## Fitur

- Registrasi dan login dengan kata sandi yang di-hash.
- Dashboard produktivitas, pencarian tugas, statistik penyelesaian, aktivitas mingguan, dan kalender bulanan.
- Buat, edit, selesaikan/buka kembali, dan hapus tugas dengan prioritas serta tenggat opsional.
- Kalender menampilkan tenggat tugas; tugas tanpa tenggat tetap ditampilkan menurut tanggal dibuat.
- Catatan pribadi dan penggantian kata sandi dengan verifikasi kata sandi saat ini.
- Perlindungan CSRF dan pemeriksaan autentikasi pada seluruh halaman privat.
- Migrasi database untuk instalasi baru maupun database lama.

## Cara termudah: Docker Desktop

Persyaratan: Docker Desktop dengan Docker Compose v2.

Di PowerShell pada direktori proyek:

```powershell
.\setup_docker.ps1
```

Script membuat `.env` lokal dengan rahasia acak jika belum tersedia, membangun aplikasi, menunggu MySQL sehat, dan menjalankan migrasi. Buka [http://localhost:8082](http://localhost:8082), lalu buat akun dari halaman **Register**.

Perintah Docker yang berguna:

```powershell
docker compose logs -f app
docker compose logs -f mysql
docker compose exec app php spark migrate
docker compose down
```

Data MySQL tersimpan di volume `mysql_data`. **Jangan gunakan `docker compose down -v` kecuali memang ingin menghapus seluruh database.** Buat backup database secara berkala sebelum memperbarui aplikasi.

## Menjalankan tanpa Docker

Persyaratan: PHP 8.2+, Composer, MySQL 8+, dan ekstensi PHP `intl`, `mbstring`, `mysqli`, `pdo_mysql`, `pdo_sqlite`, `sqlite3`, serta `zip`.

1. Salin `.env.example` menjadi `.env`.
2. Atur `APP_BASE_URL=http://localhost:8080/` serta `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, dan `DB_PASSWORD` sesuai MySQL lokal.
3. Pasang dependensi dan buat skema:

   ```powershell
   composer install
   php spark migrate
   ```

4. Jalankan server pengembangan:

   ```powershell
   php spark serve --host 127.0.0.1 --port 8080
   ```

5. Buka [http://localhost:8080](http://localhost:8080).

Database harus sudah dibuat dan akun MySQL harus memiliki izin membuat tabel serta indeks. Migrasi menyediakan tabel `users`, `todos`, dan `notes`; impor SQL manual tidak diperlukan.

## Pengujian

```powershell
composer install
composer test -- --no-coverage
```

Test menggunakan konfigurasi SQLite sementara CodeIgniter; aplikasi tetap menggunakan MySQL saat dijalankan.

## Deployment

- Gunakan HTTPS dan set `APP_BASE_URL` ke URL HTTPS publik.
- Set `CI_ENVIRONMENT=production`, `COOKIE_SECURE=true`, `DB_*`, dan `ENCRYPTION_KEY` dengan nilai rahasia yang unik melalui environment/secret manager.
- Buat key acak, misalnya `php -r "echo bin2hex(random_bytes(32)), PHP_EOL;"`.
- Jangan commit `.env`, kredensial, file sesi, atau backup database.
- Jalankan `php spark migrate` saat deploy setelah membuat backup.
- Pastikan web server hanya mengekspos direktori `public/`; berikan akses tulis ke direktori `writable/`.

## Teknologi

- PHP 8.2+
- CodeIgniter 4.7
- MySQL 8
- PHPUnit 10
- Docker Compose
