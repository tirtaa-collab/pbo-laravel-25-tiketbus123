# 268 Trans – Sistem Informasi Pemesanan Tiket Bus

Aplikasi web **268 Trans** merupakan sistem informasi pemesanan tiket bus berbasis Laravel 12 yang dikembangkan sebagai Tugas Praktikum Pemrograman Berorientasi Objek (PBO).

Aplikasi ini digunakan untuk mengelola data terminal, bus, kursi, rute perjalanan, jadwal keberangkatan, pemesanan tiket, dan pembayaran.

Sistem memiliki dua hak akses, yaitu **Admin** dan **User**. Admin bertugas mengelola data operasional dan laporan, sedangkan User dapat mencari jadwal, memilih kursi, melakukan pemesanan, dan melakukan simulasi pembayaran.

Salah satu fitur utama aplikasi adalah sistem reservasi kursi menggunakan service layer dan database transaction untuk mencegah pemesanan kursi yang sama pada jadwal yang sama.

---

## Identitas Mahasiswa

| Identitas | Keterangan |
|---|---|
| Nama | Tirta Saputra |
| NPM | 2025606601028 |
| Kelas | A |
| Nomor Urut | 25 |
| Tema Project | Sistem Informasi Pemesanan Tiket Bus |

## Fitur Aplikasi

### 1. Autentikasi dan Hak Akses
- Login dan logout menggunakan session Laravel.
- Dua role pengguna: `admin` dan `user`.
- Pembatasan akses halaman berdasarkan role.
- Middleware untuk melindungi halaman administrator dan pengguna.

### 2. Manajemen Data oleh Admin
- CRUD data terminal.
- CRUD data bus.
- CRUD data rute perjalanan.
- CRUD jadwal keberangkatan.
- Pengelolaan data pemesanan.
- Dashboard administrator.
- Laporan pemesanan dan transaksi.

### 3. Pemesanan Tiket oleh User
- Melihat daftar jadwal bus.
- Pencarian perjalanan berdasarkan terminal asal dan tujuan.
- Melihat informasi bus, rute, harga, dan jadwal.
- Memilih kursi berdasarkan nomor kursi.
- Mengisi nama penumpang.
- Melihat daftar pemesanan.
- Membatalkan reservasi sesuai ketentuan.

### 4. Pembayaran
- Simulasi pembayaran melalui QRIS.
- Simulasi pembayaran melalui transfer bank.
- Simulasi pembayaran melalui e-wallet.
- Penyimpanan informasi pembayaran.
- Pembaruan status pemesanan setelah pembayaran.

**Catatan:** Pembayaran pada aplikasi merupakan simulasi dan belum terhubung dengan payment gateway sungguhan.

### 5. Fitur Unggulan
- Reservasi kursi menggunakan `SeatReservationService`.
- Pencegahan pemesanan kursi ganda berdasarkan jadwal.
- Database transaction untuk menjaga konsistensi pemesanan.
- Custom exception ketika kursi tidak tersedia.
- Perhitungan total harga pemesanan secara otomatis.
- Pembuatan kode pemesanan menggunakan Trait.

---

## Teknologi yang Digunakan

| Komponen | Versi / Keterangan |
|---|---|
| PHP | 8.5.13 |
| Laravel | 12.77.0 |
| Database | MySQL melalui XAMPP |
| Database Testing | SQLite In-Memory |
| Bootstrap | 5.3.3 |
| Bootstrap Icons | CDN |
| JavaScript | ES6 |
| Testing | PHPUnit melalui Laravel Artisan |
| Web Server Development | Laravel Artisan Serve |

---

## Struktur Database

Aplikasi menggunakan sembilan tabel utama.

### Entity Relationship Diagram

```mermaid
erDiagram
    USERS ||--o{ BOOKINGS : membuat
    TERMINALS ||--o{ ROUTES : asal
    TERMINALS ||--o{ ROUTES : tujuan
    BUSES ||--o{ SEATS : memiliki
    BUSES ||--o{ SCHEDULES : digunakan
    ROUTES ||--o{ SCHEDULES : memiliki
    SCHEDULES ||--o{ BOOKINGS : dipesan
    BOOKINGS ||--o{ BOOKING_SEATS : memiliki
    SCHEDULES ||--o{ BOOKING_SEATS : mencatat
    SEATS ||--o{ BOOKING_SEATS : dipilih
    BOOKINGS ||--o{ PAYMENTS : dibayar

    USERS {
        bigint id PK
        string name
        string email
        string password
        string role
    }

    TERMINALS {
        bigint id PK
        string terminal_code
        string terminal_name
        string city
        string address
        string status
    }

    BUSES {
        bigint id PK
        string bus_code
        string bus_name
        string plate_number
        string bus_type
        int capacity
        json facilities
        string status
    }

    SEATS {
        bigint id PK
        bigint bus_id FK
        string seat_number
        string seat_type
        string status
    }

    ROUTES {
        bigint id PK
        bigint origin_terminal_id FK
        bigint destination_terminal_id FK
        string route_code
        int distance_km
        string estimated_duration
        decimal base_price
        string status
    }

    SCHEDULES {
        bigint id PK
        bigint bus_id FK
        bigint route_id FK
        string schedule_code
        datetime departure_time
        datetime arrival_time
        decimal ticket_price
        string status
    }

    BOOKINGS {
        bigint id PK
        bigint user_id FK
        bigint schedule_id FK
        string booking_code
        date booking_date
        decimal total_amount
        string status
    }

    BOOKING_SEATS {
        bigint id PK
        bigint booking_id FK
        bigint schedule_id FK
        bigint seat_id FK
        string passenger_name
        decimal price
    }

    PAYMENTS {
        bigint id PK
        bigint booking_id FK
        string payment_code
        string payment_method
        decimal amount
        string payment_status
        string reference_number
        datetime paid_at
    }
```

### Fungsi Setiap Tabel

| Tabel | Fungsi |
|---|---|
| `users` | Menyimpan akun Admin dan User |
| `terminals` | Menyimpan informasi terminal asal dan tujuan |
| `buses` | Menyimpan informasi armada bus |
| `seats` | Menyimpan nomor dan status kursi bus |
| `routes` | Menyimpan rute perjalanan |
| `schedules` | Menyimpan jadwal keberangkatan bus |
| `bookings` | Menyimpan transaksi pemesanan tiket |
| `booking_seats` | Menyimpan detail kursi dan penumpang |
| `payments` | Menyimpan informasi pembayaran |

### Relasi Database

- User memiliki banyak Booking.
- Terminal dapat menjadi terminal asal maupun tujuan pada banyak Route.
- Bus memiliki banyak Seat.
- Bus memiliki banyak Schedule.
- Route memiliki banyak Schedule.
- Schedule memiliki banyak Booking.
- Booking memiliki banyak BookingSeat.
- BookingSeat berhubungan dengan Seat dan Schedule.
- Booking memiliki banyak Payment.

**Proteksi pemesanan kursi:** Tabel `booking_seats` menggunakan unique constraint pada kombinasi `schedule_id` dan `seat_id`. Dengan demikian, satu kursi tidak dapat dipesan dua kali pada jadwal yang sama.

---

## Aturan Bisnis Aplikasi

### 1. Pemesanan Tiket
User memilih jadwal perjalanan, kemudian memilih kursi yang tersedia dan mengisi nama penumpang.

Sistem membuat data Booking dan BookingSeat serta menghitung total harga berdasarkan jumlah kursi yang dipesan.

### 2. Reservasi Kursi
Reservasi dilakukan melalui `SeatReservationService`.

Sebelum menyimpan reservasi, sistem melakukan pemeriksaan:
- Booking harus memiliki status `pending`.
- Kursi harus tersedia dan berstatus aktif.
- Kursi harus sesuai dengan bus pada jadwal yang dipilih.
- Kursi tidak boleh sudah dipesan pada jadwal tersebut.

Jika kursi tidak tersedia, sistem melempar `SeatUnavailableException`.

### 3. Pembatalan Reservasi
Reservasi dapat dibatalkan selama Booking masih berstatus `pending`.

Setelah pembatalan, sistem menghitung ulang total harga Booking.

### 4. Pembayaran
User dapat melakukan simulasi pembayaran melalui QRIS, transfer bank, atau e-wallet.

Setelah pembayaran simulasi berhasil diproses, sistem menyimpan data Payment dan memperbarui status Booking menjadi `confirmed`.

---

## Arsitektur Aplikasi

Aplikasi menerapkan pola arsitektur MVC Laravel dan Service Layer untuk memisahkan tanggung jawab setiap bagian.

| Bagian | Lokasi | Keterangan |
|---|---|---|
| Model | `app/Models/` | Representasi data dan relasi database |
| Controller | `app/Http/Controllers/` | Mengelola request dan response |
| Middleware | `app/Http/Middleware/` | Pemeriksaan hak akses Admin dan User |
| View | `resources/views/` | Tampilan aplikasi menggunakan Blade |
| Route | `routes/web.php` | Mengatur URL dan pemanggilan controller |
| OOP Bus | `app/OOP/Buses/` | Abstract class dan turunan class bus |
| Contract | `app/OOP/Contracts/` | Interface reservasi kursi |
| Exception | `app/OOP/Exceptions/` | Custom exception |
| Trait | `app/OOP/Traits/` | Generator kode |
| Service | `app/Services/` | Logika bisnis reservasi kursi |

### Alur Arsitektur Pemesanan

```text
User
  |
  v
Route
  |
  v
BookingController
  |
  v
SeatReservationService
  |
  +---- SeatReservationInterface
  |
  +---- Seat Model
  |
  +---- Booking Model
  |
  +---- BookingSeat Model
  |
  v
Database Transaction
  |
  v
Response ke User
```

`SeatReservationService` bertanggung jawab menjalankan proses reservasi, pembatalan, pemeriksaan ketersediaan kursi, dan perhitungan total pemesanan.

---

## Pemetaan Implementasi 14 Materi PBO

Berikut penerapan 14 materi Pemrograman Berorientasi Objek dalam aplikasi 268 Trans.

| No. | Materi PBO | Implementasi | Lokasi File |
|---|---|---|---|
| 1 | Class dan Object | Class bus, reservasi, dan exception | `app/OOP/Buses/`, `app/Services/` |
| 2 | Properties dan Methods | Properti bus dan method perhitungan harga | `app/OOP/Buses/BusClass.php` |
| 3 | Constructor dan Destructor | `__construct()` dan `__destruct()` | `app/OOP/Buses/BusClass.php` |
| 4 | Encapsulation | Properti `protected` dan getter | `app/OOP/Buses/BusClass.php` |
| 5 | Inheritance | `ExecutiveBus` dan `EconomyBus` mewarisi `BusClass` | `app/OOP/Buses/ExecutiveBus.php`, `EconomyBus.php` |
| 6 | Polymorphism | Override `calculateTicketPrice()` | `app/OOP/Buses/ExecutiveBus.php`, `EconomyBus.php` |
| 7 | Abstraction | Abstract class `BusClass` | `app/OOP/Buses/BusClass.php` |
| 8 | Interface | `SeatReservationInterface` diimplementasikan service reservasi | `app/OOP/Contracts/SeatReservationInterface.php`, `app/Services/SeatReservationService.php` |
| 9 | Static Method | Generator kode pemesanan | `app/OOP/Traits/GeneratesCode.php`, `app/Services/SeatReservationService.php` |
| 10 | Final Class | `SeatUnavailableException` menggunakan keyword `final` | `app/OOP/Exceptions/SeatUnavailableException.php` |
| 11 | Trait | `GeneratesCode` digunakan oleh service | `app/OOP/Traits/GeneratesCode.php`, `app/Services/SeatReservationService.php` |
| 12 | Exception Handling | Custom exception dan penanganan kesalahan reservasi | `app/OOP/Exceptions/SeatUnavailableException.php`, `app/Services/SeatReservationService.php` |
| 13 | Relasi Object dan Database | Relasi Eloquent antara Bus, Seat, Route, Schedule, Booking, dan Payment | `app/Models/` |
| 14 | MVC, Service Layer, Testing dan Publikasi | Controller, service, unit test, feature test, dan dokumentasi | `app/Http/Controllers/`, `app/Services/`, `tests/`, `README.md` |

### Contoh Implementasi OOP

**Abstract Class**

`app/OOP/Buses/BusClass.php`

Menjadi class induk yang memiliki properti dan method umum untuk jenis bus.

**Inheritance**

- `ExecutiveBus.php`
- `EconomyBus.php`

Kedua class mewarisi `BusClass`.

**Interface**

`app/OOP/Contracts/SeatReservationInterface.php`

Menentukan kontrak method reservasi kursi yang harus diimplementasikan service.

**Trait**

`app/OOP/Traits/GeneratesCode.php`

Menyediakan method static untuk menghasilkan kode unik.

**Custom Exception**

`app/OOP/Exceptions/SeatUnavailableException.php`

Digunakan ketika kursi yang ingin dipesan tidak tersedia.

**Service Layer**

`app/Services/SeatReservationService.php`

Menangani logika bisnis reservasi kursi dan pembatalan reservasi.

---

## Alur Singkat Proses Bisnis

### Alur Admin
1. Admin login ke aplikasi.
2. Admin masuk ke dashboard.
3. Admin mengelola terminal, bus, rute, dan jadwal.
4. Admin memeriksa pemesanan.
5. Admin melihat laporan pemesanan dan transaksi.

### Alur User
1. User login ke aplikasi.
2. User mencari perjalanan berdasarkan terminal asal dan tujuan.
3. User memilih jadwal bus.
4. User memilih kursi yang tersedia.
5. User mengisi data penumpang.
6. Sistem menyimpan pemesanan.
7. User melakukan simulasi pembayaran.
8. Sistem memperbarui status pemesanan.

---

## Prasyarat Sistem

Sebelum menjalankan aplikasi, pastikan perangkat sudah memiliki:

- PHP 8.2 atau lebih baru yang kompatibel dengan Laravel 12.
- Composer.
- MySQL.
- XAMPP.
- Git.
- Web browser.

---

## Instalasi dan Konfigurasi

### 1. Clone Repository

```bash
git clone https://github.com/USERNAME/pbo-laravel-25-tiketbus.git
cd pbo-laravel-25-tiketbus
```

Ganti `USERNAME` dengan username GitHub pemilik repository.

### 2. Install Dependency

```bash
composer install
```

### 3. Siapkan File Environment

Windows:

```powershell
copy .env.example .env
```

Buat application key:

```bash
php artisan key:generate
```

### 4. Buat Database

1. Jalankan XAMPP Control Panel.
2. Aktifkan Apache dan MySQL.
3. Buka phpMyAdmin melalui `http://localhost/phpmyadmin`.
4. Buat database baru dengan nama:

```sql
CREATE DATABASE db_268_trans;
```

### 5. Konfigurasi Database

Buka file `.env` dan sesuaikan konfigurasi:

```env
APP_NAME="268 Trans"
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_268_trans
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan username dan password dengan konfigurasi MySQL masing-masing.

### 6. Jalankan Migration

```bash
php artisan migrate
```

### 7. Isi Data Demo

```bash
php artisan db:seed --class=DemoDataSeeder
```

### 8. Jalankan Aplikasi

```bash
php artisan serve
```

Buka browser:

`http://127.0.0.1:8000`

---

## Akun Demo

### Administrator

| Keterangan | Akun |
|---|---|
| Email | `admin@268trans.test` |
| Password | `admin12345` |

### User

| Keterangan | Akun |
|---|---|
| Email | `user@268trans.test` |
| Password | `password123` |

---

## Pengujian

Pengujian dilakukan menggunakan PHPUnit melalui Laravel Artisan.

Jalankan seluruh pengujian:

```bash
php artisan test
```

### Hasil Pengujian Terakhir

| Test Suite | Jumlah Test | Status |
|---|---:|---|
| BusClassTest | 4 | PASS |
| ExampleTest (Unit) | 1 | PASS |
| SeatReservationOOPTest | 4 | PASS |
| SeatReservationServiceTest | 4 | PASS |
| ExampleTest (Feature) | 1 | PASS |
| **Total** | **14** | **PASS** |

Total assertions: **24 passed**.

Pengujian menggunakan SQLite in-memory sesuai konfigurasi `phpunit.xml`, sehingga tidak mengubah database MySQL utama.

---


**Link YouTube:**

[Masukkan Link Video Demonstrasi di Sini]

---



Riwayat commit aktual dapat diperiksa menggunakan:

```bash
git log --oneline
```

Setiap commit harus menggambarkan perubahan yang benar-benar dilakukan pada tahap pengembangan terkait.

---

## Informasi Repository

| Keterangan | Detail |
|---|---|
| Nama Aplikasi | 268 Trans |
| Nama Repository | `pbo-laravel-25-tiketbus` |
| Framework | Laravel 12 |
| Bahasa Pemrograman | PHP |
| Database | MySQL |
| Jenis Aplikasi | Sistem Informasi Pemesanan Tiket Bus |
| Mata Kuliah | Pemrograman Berorientasi Objek |

Repository GitHub:

`https://github.com/tirtaa/pbo-laravel-25-tiketbus`

---

**Dikembangkan oleh Tirta Saputra – Praktikum Pemrograman Berorientasi Objek.**
