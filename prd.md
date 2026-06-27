# Product Requirements Document (PRD)
## NINEVENTORY — Sistem Reservasi Booking & Manajemen Kos Digital

**Versi:** 1.0.0  
**Tanggal:** 27 Juni 2026  
**Status:** Ready for Development

---

## 1. Overview

### 1.1 Latar Belakang
Pengelolaan kos-kosan konvensional sering menghadapi kendala pengarsipan data penghuni yang berantakan, pelacakan status ketersediaan kamar yang membingungkan, hingga keterlambatan penagihan sewa bulanan. RentKos hadir sebagai solusi web *mobile-first* untuk membantu pemilik kos mengelola operasional properti mereka secara otomatis sekaligus memudahkan calon penghuni melakukan booking kamar secara online.

### 1.2 Tujuan Produk
- Menyediakan katalog visual status kamar (Tersedia, Ter-booking, Terisi) untuk pemilik kos.
- Membuka jalur reservasi mandiri bagi calon penghuni (pilih kamar, input durasi, upload DP).
- Mengotomatisasi sistem pencatatan tagihan bulanan dan pengingat jatuh tempo.
- Menyajikan laporan keuangan bersih (Pemasukan Sewa - Biaya Operasional Kos).

### 1.3 Target Pengguna
- **Pemilik / Pengelola Kos:** Manajemen properti, kontrol keuangan, dan validasi booking.
- **Penghuni / Calon Penghuni:** Pencarian kamar kos dan pencatatan riwayat pembayaran sewa.

---

## 2. Requirements & Tech Stack

### 2.1 Functional Requirements (FR)
- **FR-01 [P0]:** Multi-Auth: Sistem memisahkan hak akses untuk **Admin (Pemilik Kos)** dan **Tenant (Penghuni)**.
- **FR-02 [P0]:** Admin dapat melakukan CRUD data kamar (Nomor, Tipe/Fasilitas, Harga, Status).
- **FR-03 [P0]:** Tampilan denah kamar visual berbentuk matriks warna sesuai status hunian terkini.
- **FR-04 [P0]:** Calon penghuni dapat melakukan booking kamar, memilih tanggal masuk, dan mengunggah bukti transfer.
- **FR-05 [P0]:** Admin dapat menyetujui (*Approve*) atau menolak (*Reject*) reservasi booking yang masuk.
- **FR-06 [P1]:** Otomatisasi Tagihan: Sistem otomatis membuat tagihan sewa baru setiap bulan untuk penghuni aktif.
- **FR-07 [P1]:** Admin dapat mencatat biaya operasional kos (listrik, air, gaji penjaga, perbaikan bangunan).
- **FR-08 [P1]:** Laporan Keuangan: Grafik laba-rugi bersih otomatis (*Pemasukan - Pengeluaran*).
- **FR-09 [P2]:** Pengiriman email pengingat tagihan otomatis H-3 sebelum tanggal jatuh tempo sewa bulanan.

### 2.2 Non-Functional Requirements (NFR)
- **NFR-01:** *Mobile-First Design* menggunakan Tailwind CSS, responsif dari layar smartphone (360px) hingga desktop.
- **NFR-02:** Keamanan enkripsi password bawaan Laravel 12 menggunakan `Argon2id` / `Bcrypt`.
- **NFR-03:** Konsistensi lingkungan menggunakan Docker (Laravel Sail) PHP 8.4 & MySQL 8.x.

### 2.3 Tech Stack
- **Backend & Frontend Framework:** Laravel 12 (Monolith, Blade + Alpine.js / Livewire)
- **CSS Framework:** Tailwind CSS
- **Database:** MySQL 8.x
- **Development Environment:** Docker via Laravel Sail

---

## 3. Database Schema (MySQL & Laravel Migration)

### 3.1 ERD Blueprint

users (admin & penghuni)
├── id (BigInt - PK)
├── name (Varchar)
├── email (Varchar - Unique)
├── password (Varchar)
├── role (Enum: 'ADMIN', 'TENANT')
├── phone (Varchar)
└── timestamps

rooms (data kamar)
├── id (BigInt - PK)
├── room_number (Varchar)
├── type (Enum: 'STANDARD', 'DELUXE', 'SUITE')
├── price_per_month (Decimal 15,2)
├── status (Enum: 'AVAILABLE', 'BOOKED', 'OCCUPIED')
├── facilities (Text/JSON - isi: AC, Wifi, dll)
└── timestamps

bookings (reservasi awal)
├── id (BigInt - PK)
├── user_id (BigInt - FK → users)
├── room_id (BigInt - FK → rooms)
├── start_date (Date - rencana masuk)
├── proof_of_payment (Varchar - path foto DP)
├── status (Enum: 'PENDING', 'APPROVED', 'REJECTED')
└── timestamps

rentals (kontrak aktif penghuni)
├── id (BigInt - PK)
├── user_id (BigInt - FK → users)
├── room_id (BigInt - FK → rooms)
├── start_rent (Date)
├── due_date (Date - jatuh tempo bulan berjalan)
├── status (Enum: 'ACTIVE', 'ENDED')
└── timestamps

expenses (biaya operasional kos)
├── id (BigInt - PK)
├── title (Varchar - misal: 'Bayar Listrik')
├── amount (Decimal 15,2)
├── expense_date (Date)
└── timestamps

### 3.2 Implementasi File Migration Laravel 12

#### 1. Users Table Migration
```php
Schema::create('users', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('email')->unique();
    $table->string('password');
    $table->enum('role', ['ADMIN', 'TENANT'])->default('TENANT');
    $table->string('phone');
    $table->rememberToken();
    $table->timestamps();
});
```

#### 2. Rooms Table Migration
```php
Schema::create('rooms', function (Blueprint $table) {
    $table->id();
    $table->string('room_number');
    $table->enum('type', ['STANDARD', 'DELUXE', 'SUITE']);
    $table->decimal('price_per_month', 15, 2);
    $table->enum('status', ['AVAILABLE', 'BOOKED', 'OCCUPIED'])->default('AVAILABLE');
    $table->text('facilities')->nullable();
    $table->timestamps();
});
```

#### 3. Bookings Table Migration
```php
Schema::create('bookings', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->foreignId('room_id')->constrained()->onDelete('cascade');
    $table->date('start_date');
    $table->string('proof_of_payment')->nullable();
    $table->enum('status', ['PENDING', 'APPROVED', 'REJECTED'])->default('PENDING');
    $table->timestamps();
});
```

#### 4. Rentals Table Migration
```php
Schema::create('rentals', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->foreignId('room_id')->constrained()->onDelete('cascade');
    $table->date('start_rent');
    $table->date('due_date');
    $table->enum('status', ['ACTIVE', 'ENDED'])->default('ACTIVE');
    $table->timestamps();
});
```

#### 5. Expenses Table Migration
```php
Schema::create('expenses', function (Blueprint $table) {
    $table->id();
    $table->string('title');
    $table->decimal('amount', 15, 2);
    $table->date('expense_date');
    $table->timestamps();
});
```
### 4. Docker Architecture (docker-compose.yml)
Mendukung spesifikasi PHP 8.4 bawaan Laravel 12, MySQL 8.0, dan Mailpit untuk intercept email testing penagihan lokal:
```yaml
services:
    laravel.test:
        build:
            context: ./vendor/laravel/sail/runtimes/8.4
            dockerfile: Dockerfile
            args:
                WWWGROUP: '${WWWGROUP:-1000}'
        ports:
            - '${APP_PORT:-80}:80'
            - '${VITE_PORT:-5173}:5173'
        environment:
            WWWUSER: '${WWWUSER:-1000}'
            LARAVEL_SAIL: 1
            XDEBUG_MODE: '${SAIL_XDEBUG_MODE:-off}'
        volumes:
            - '.:/var/www/html'
        networks:
            - sail
        depends_on:
            - mysql
            - mailpit
    mysql:
        image: 'mysql:8.0'
        ports:
            - '${FORWARD_DB_PORT:-3306}:3306'
        environment:
            MYSQL_ROOT_PASSWORD: '${DB_PASSWORD}'
            MYSQL_DATABASE: '${DB_DATABASE}'
            MYSQL_USER: '${DB_USERNAME}'
            MYSQL_PASSWORD: '${DB_PASSWORD}'
        volumes:
            - 'sail-mysql:/var/lib/mysql'
        networks:
            - sail
    mailpit:
        image: 'axllent/mailpit:latest'
        ports:
            - '${FORWARD_MAILPIT_PORT:-1025}:1025'
            - '${FORWARD_MAILPIT_DASHBOARD_PORT:-8025}:8025'
        networks:
            - sail
networks:
    sail:
        driver: bridge
volumes:
    sail-mysql:
        driver: local
```

### 5. Environment Variables (.env)
APP_NAME=RentKos
APP_ENV=local
APP_KEY=base64:AutomatedLaravel12Key...
APP_DEBUG=true
APP_TIMEZONE=Asia/Jakarta
APP_URL=http://localhost

APP_PORT=80
FORWARD_DB_PORT=3306
FORWARD_MAILPIT_PORT=1025
FORWARD_MAILPIT_DASHBOARD_PORT=8025

DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=rentkos_db
DB_USERNAME=sail
DB_PASSWORD=secret

LOG_CHANNEL=stack
LOG_LEVEL=debug

SESSION_DRIVER=database
SESSION_LIFETIME=120

MAIL_MAILER=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_FROM_ADDRESS="noreply@rentkos.com"
MAIL_FROM_NAME="${APP_NAME}"

