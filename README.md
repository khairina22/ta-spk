# SPK Pemilihan Program Studi (Laravel 12)

Instruksi singkat untuk menjalankan aplikasi:

1. Salin `.env.example` menjadi `.env` dan set `DB_` konfigurasi MySQL Anda.
2. Install dependency Composer:

```bash
composer install
```

3. Generate app key:

```bash
php artisan key:generate
```

4. Jalankan migrasi dan seeder:

```bash
php artisan migrate
php artisan db:seed
```

5. Jalankan server:

```bash
php artisan serve
```

Admin default:
- username: `admin`
- password: `admin`

Catatan:
- Preferensi awal sudah diset ke: Nilai Rapor=0.70, Mapel Pendukung=0.20, Kuesioner=0.10
- AHP dan TOPSIS diimplementasikan pada `app/Services/AhpService.php` dan `app/Services/TopsisService.php`.
