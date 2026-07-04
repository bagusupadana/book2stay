# Book2Stay

**Language / Bahasa:** [English](#english) | [Indonesia](#bahasa-indonesia)

---

## English

A web-based accommodation booking application built with Laravel 12. Supports booking through both the web interface and a REST API, complete with check-in/check-out date validation and overlap detection per room type.

### Table of Contents

- [Features](#features)
- [Tech Stack](#tech-stack)
- [Project Structure](#project-structure)
- [Installation](#installation)
- [Running the App (Development)](#running-the-app-development)
- [Data Model: Booking](#data-model-booking)
- [REST API](#rest-api)
- [Web Routes](#web-routes)
- [Running Tests](#running-tests)
- [License](#license)

### Features

- Villa booking via web form (home, accommodation, detail, edit, payment)
- REST API CRUD for bookings (`GET`, `POST`, `PUT`, `DELETE`)
- Automatic validation: check-out must be after check-in
- Overlap detection for the same villa type on conflicting dates
- Automatic unique booking code generation
- Informational pages: About, Accommodation, Contact

### Tech Stack

- **Backend**: Laravel 12 (PHP 8.2+)
- **Frontend**: Blade Templates, Tailwind CSS 4
- **Build Tool**: Vite
- **Database**: SQLite (default, can be swapped for MySQL/PostgreSQL)

### Project Structure

```
app/
├── Http/Controllers/
│   ├── Api/BookingController.php      
│   └── Web/BookingWebController.php   
└── Models/
    ├── Booking.php
    └── User.php

resources/views/pages/
├── home.blade.php
├── about.blade.php
├── accommodation.blade.php
├── contact.blade.php
├── booking-detail.blade.php
├── booking-edit.blade.php
└── payment.blade.php

database/migrations/
└── create_bookings_table.php
```

### Installation

#### Prerequisites

- PHP >= 8.2
- Composer
- Node.js & npm

#### Steps

```bash
# Clone the repository
git clone https://github.com/bagusupadana/book2stay.git
cd book2stay

# Install PHP dependencies
composer install

# Install JS dependencies
npm install

# Copy the environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Create the SQLite database file (if not present)
touch database/database.sqlite

# Run migrations
php artisan migrate

# Build frontend assets
npm run build
```

### Running the App

```bash
composer run dev
```

This command runs the Laravel server, queue listener, log viewer, and Vite concurrently.

Or run manually:

```bash
php artisan serve
npm run dev
```

Access the app at `http://localhost:8000`.

### Data Model: Booking

| Column         | Type    | Description                     |
|----------------|---------|----------------------------------|
| id             | bigint  | Primary key                     |
| booking_code   | string  | Unique booking code (auto-generated) |
| guest_name     | string  | Guest name                       |
| phone          | string  | Phone number                     |
| check_in       | date    | Check-in date                    |
| check_out      | date    | Check-out date                   |
| guests         | integer | Number of guests                 |
| villa_type     | string  | Villa type                       |

### REST API

Base URL: `/api`

| Method | Endpoint              | Description                  |
|--------|-----------------------|--------------------------------|
| GET    | `/bookings`           | Get all bookings               |
| POST   | `/bookings`           | Create a new booking           |
| GET    | `/bookings/{id}`      | Get a single booking's detail  |
| PUT    | `/bookings/{id}`      | Update a booking                |
| DELETE | `/bookings/{id}`      | Delete a booking                |

#### Example Request

```http
POST /api/bookings
Content-Type: application/json

{
  "guest_name": "Budi Santoso",
  "phone": "081234567890",
  "check_in": "2026-08-01",
  "check_out": "2026-08-03",
  "guests": 2,
  "villa_type": "Deluxe"
}
```

#### Example Response

```json
{
  "id": 1,
  "booking_code": "NU847213956",
  "guest_name": "Budi Santoso",
  "phone": "081234567890",
  "check_in": "2026-08-01",
  "check_out": "2026-08-03",
  "guests": 2,
  "villa_type": "Deluxe",
  "created_at": "2026-07-04T10:00:00.000000Z",
  "updated_at": "2026-07-04T10:00:00.000000Z"
}
```

If the dates conflict with another booking for the same villa type, the API returns a `422` status with an error message.

### Web Routes

| Route                     | Description             |
|----------------------------|---------------------------|
| `/`                        | Home page                 |
| `/about`                   | About page                 |
| `/accommodation`           | Accommodation listing       |
| `/contact`                 | Contact page               |
| `/booking` (POST)          | Submit booking             |
| `/booking/{id}`            | Booking detail              |
| `/booking/{id}/edit`       | Edit booking                |
| `/payment/{id}`            | Payment page                |

### Running Tests

```bash
composer run test
```

### License

© 2026 Bagus Upadana

---

## Bahasa Indonesia

Aplikasi pemesanan akomodasi berbasis web yang dibangun dengan Laravel 12. Mendukung pemesanan melalui antarmuka web maupun REST API, lengkap dengan validasi tanggal check-in/check-out dan deteksi tumpang tindih (overlap) jadwal berdasarkan tipe kamar.

### Daftar Isi

- [Fitur](#fitur)
- [Tech Stack](#tech-stack-1)
- [Struktur Proyek](#struktur-proyek)
- [Instalasi](#instalasi)
- [Menjalankan Aplikasi (Development)](#menjalankan-aplikasi-development)
- [Model Data: Booking](#model-data-booking)
- [REST API](#rest-api-1)
- [Web Routes](#web-routes-1)
- [Menjalankan Test](#menjalankan-test)
- [Lisensi](#lisensi)

### Fitur

- Booking villa melalui form web (home, accommodation, detail, edit, payment)
- REST API CRUD untuk booking (`GET`, `POST`, `PUT`, `DELETE`)
- Validasi otomatis: check-out harus setelah check-in
- Deteksi bentrok tanggal (overlap) untuk tipe villa yang sama
- Generate kode booking unik otomatis
- Halaman informasi: About, Accommodation, Contact

### Tech Stack

- **Backend**: Laravel 12 (PHP 8.2+)
- **Frontend**: Blade Templates, Tailwind CSS 4
- **Build Tool**: Vite
- **Database**: MySQL (default, bisa diganti ke PostgreSQL)

### Struktur Proyek

```
app/
├── Http/Controllers/
│   ├── Api/BookingController.php      
│   └── Web/BookingWebController.php   
└── Models/
    ├── Booking.php
    └── User.php

resources/views/pages/
├── home.blade.php
├── about.blade.php
├── accommodation.blade.php
├── contact.blade.php
├── booking-detail.blade.php
├── booking-edit.blade.php
└── payment.blade.php

database/migrations/
└── create_bookings_table.php
```

### Instalasi

#### Prasyarat

- PHP >= 8.2
- Composer
- Node.js & npm

#### Langkah

```bash
# Clone repository
git clone https://github.com/bagusupadana/book2stay.git
cd book2stay

# Install dependency PHP
composer install

# Install dependency JS
npm install

# Copy file environment
cp .env.example .env

# Generate application key
php artisan key:generate

# Buat file database SQLite (jika belum ada)
touch database/database.sqlite

# Jalankan migrasi
php artisan migrate

# Build asset frontend
npm run build
```

### Menjalankan Aplikasi

```bash
composer run dev
```

Command di atas menjalankan server Laravel, queue listener, log viewer, dan Vite secara bersamaan.

Atau jalankan manual:

```bash
php artisan serve
npm run dev
```

Akses aplikasi di `http://localhost:8000`.

### Model Data: Booking

| Kolom          | Tipe    | Keterangan                     |
|----------------|---------|----------------------------------|
| id             | bigint  | Primary key                     |
| booking_code   | string  | Kode booking unik (auto-generate) |
| guest_name     | string  | Nama tamu                       |
| phone          | string  | Nomor telepon                   |
| check_in       | date    | Tanggal check-in                |
| check_out      | date    | Tanggal check-out                |
| guests         | integer | Jumlah tamu                     |
| villa_type     | string  | Tipe villa                      |

### REST API

Base URL: `/api`

| Method | Endpoint              | Keterangan                  |
|--------|-----------------------|------------------------------|
| GET    | `/bookings`           | Ambil semua data booking     |
| POST   | `/bookings`           | Buat booking baru             |
| GET    | `/bookings/{id}`      | Ambil detail satu booking     |
| PUT    | `/bookings/{id}`      | Update booking                |
| DELETE | `/bookings/{id}`      | Hapus booking                 |

#### Contoh Request

```http
POST /api/bookings
Content-Type: application/json

{
  "guest_name": "Budi Santoso",
  "phone": "081234567890",
  "check_in": "2026-08-01",
  "check_out": "2026-08-03",
  "guests": 2,
  "villa_type": "Deluxe"
}
```

#### Contoh Response

```json
{
  "id": 1,
  "booking_code": "NU847213956",
  "guest_name": "Budi Santoso",
  "phone": "081234567890",
  "check_in": "2026-08-01",
  "check_out": "2026-08-03",
  "guests": 2,
  "villa_type": "Deluxe",
  "created_at": "2026-07-04T10:00:00.000000Z",
  "updated_at": "2026-07-04T10:00:00.000000Z"
}
```

Jika tanggal bentrok dengan booking lain pada villa type yang sama, API akan mengembalikan status `422` dengan pesan error.

### Web Routes

| Route                     | Keterangan             |
|----------------------------|--------------------------|
| `/`                        | Halaman utama           |
| `/about`                   | Tentang                 |
| `/accommodation`           | Daftar akomodasi         |
| `/contact`                 | Kontak                  |
| `/booking` (POST)          | Submit booking          |
| `/booking/{id}`            | Detail booking           |
| `/booking/{id}/edit`       | Edit booking             |
| `/payment/{id}`            | Halaman pembayaran        |

### Menjalankan Test

```bash
composer run test
```

### Lisensi

© 2026 Bagus Upadana