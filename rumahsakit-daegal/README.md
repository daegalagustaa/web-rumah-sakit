# 🏥 Web Sistem Informasi Rumah Sakit Daegal

Sistem informasi berbasis web untuk manajemen tamu, pengunjung, dan kunjungan pasien ke poli rumah sakit, dibangun menggunakan PHP 8.1+ tanpa framework.

---

## Fitur Utama

- **Login / Logout** — autentikasi admin dan petugas RS
- **Manajemen Tamu** — CRUD data tamu/pengunjung (tambah, lihat, edit, hapus)
- **Daftar Kunjungan** — pendaftaran pasien ke poli dengan generate nomor antrian otomatis
- **Cetak Tiket Antrian** — output tiket langsung dari browser

---

## Tech Stack

| Layer | Teknologi |
|---|---|
| Backend | PHP 8.1+ |
| Database | MySQL 8.0+ via PDO |
| Library | vlucas/phpdotenv, friendsofphp/php-cs-fixer |
| Coding Standard | PSR-12 |
| Server Dev | PHP Built-in Server |

---

## Struktur Proyek

```
rumahsakit-daegal/
├── config/
│   └── database.php          # Konfigurasi koneksi PDO
├── database/
│   └── schema.sql            # DDL tabel dan seed data
├── public/
│   └── index.php             # Entry point & router
├── src/
│   ├── Contracts/
│   │   └── GuestRepositoryInterface.php   # Interface repository
│   ├── Controllers/
│   │   ├── AuthController.php             # Login/logout
│   │   ├── GuestController.php            # CRUD tamu
│   │   └── VisitController.php            # Kunjungan & antrian
│   ├── Core/
│   │   ├── BaseController.php             # Abstract controller
│   │   └── Database.php                   # Singleton PDO
│   ├── Models/
│   │   └── ServiceResult.php              # DTO hasil service
│   ├── Repositories/
│   │   └── PdoGuestRepository.php         # Implementasi PDO
│   ├── Services/
│   │   ├── GuestService.php               # Logika bisnis tamu
│   │   └── GuestFilterParser.php          # Filter pencarian
│   └── Validators/
│       └── GuestValidator.php             # Validasi input
├── views/
│   ├── auth/login.php
│   ├── guest/{create,index,show,edit}.php
│   ├── visit/{form,tiket,list}.php
│   └── layouts/main.php
├── .env.example
├── composer.json
└── README.md
```

---

## Cara Menjalankan di VSCode

### Prasyarat
- PHP >= 8.1 (cek: `php -v`)
- MySQL / MariaDB
- Composer

### Instalasi

```bash
# 1. Masuk ke folder proyek
cd rumahsakit-daegal

# 2. Install dependencies
composer install

# 3. Salin file environment
cp .env.example .env
# Edit .env sesuaikan DB_DATABASE, DB_USERNAME, DB_PASSWORD

# 4. Buat database & tabel
mysql -u root -p < database/schema.sql

# 5. Jalankan server development
php -S localhost:8000 -t public/

# 6. Buka browser
# http://localhost:8000
```

---

## Coding Guidelines (PSR-12)

- **Indentasi**: 4 spasi (bukan tab)
- **Namespace**: mengikuti struktur direktori (`App\Controllers`, `App\Services`, dll)
- **Class**: PascalCase (`GuestController`)
- **Method & variabel**: camelCase (`getErrors()`, `$namaPasien`)
- **Konstanta**: UPPER_SNAKE_CASE
- **Tipe data**: selalu deklarasikan tipe parameter dan return type
- **PHPDoc**: setiap class dan method wajib memiliki docblock
- **Prepared Statement**: semua query ke database menggunakan PDO prepared statement

### Menjalankan Linter

```bash
# Cek gaya kode
composer lint:style

# Format otomatis
composer format
```

---

## Pemetaan Poin Sertifikasi

| Poin | Keterangan | File Utama |
|---|---|---|
| c | Interface input & output | `views/guest/`, `views/visit/` |
| d | Tipe data, sintaks, percabangan, pengulangan | `GuestValidator.php`, `PdoGuestRepository.php` |
| e | Prosedur / fungsi / method | `GuestService.php`, `GuestController.php` |
| f | Penggunaan array | `GuestController::only()`, `paginate()` |
| g | Simpan & baca data | `PdoGuestRepository.php` |
| h | OOP: hak akses, properties, inheritance, interface, polymorphism, overloading | `GuestController`, `GuestFilterParser`, `GuestRepositoryInterface` |
| i | Namespace / package | Semua namespace `App\*` |
| j | Library eksternal | `vlucas/phpdotenv`, `php-cs-fixer` |
| k | Basis data | `Database.php`, `schema.sql` |
| l | Dokumentasi | `README.md`, PHPDoc di semua file |
