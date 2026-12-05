# Klinik App

Sistem Informasi Klinik berbasis web untuk **admin/petugas klinik**. Aplikasi ini digunakan untuk mengelola data poliklinik, dokter, pasien, dan kunjungan pasien. Dibuat sebagai Tugas Pengganti UTS menggunakan Laravel.

## Anggota Kelompok 1

| Nama                   | NIM      | Kelas |
| ---------------------- | -------- | ----- |
| Muhammad Dwi Putra     | 10124049 | IF-2  |
| Rogio Fardan Yamiharja | 10124066 | IF-2  |

Program Studi Teknik Informatika, Universitas Komputer Indonesia (UNIKOM).

## Fitur

- Login, register, dan logout (authentication).
- CRUD **Poliklinik**, **Dokter**, **Pasien**, dan **Kunjungan**.
- Relasi antar tabel dengan Eloquent:
    - Poliklinik **has many** Dokter
    - Dokter **belongs to** Poliklinik
    - Kunjungan **belongs to** Pasien dan Dokter
- Form dengan validasi dan proteksi CSRF.
- Tampilan menggunakan Blade dan Bootstrap.

## Teknologi yang Digunakan

- Laravel 13.43.0 (PHP 8.3.33)
- MySQL/MariaDB (Laragon)
- Blade Template
- Bootstrap 5.3.9
- Eloquent ORM
- Composer 2.10.2
- Node.js dan npm (Vite)

## Kebutuhan Sistem

- PHP 8.3
- Laravel 13
- Composer
- Node.js dan npm
- MySQL/MariaDB (dikembangkan dengan Laragon)

## Cara Menjalankan

1. Clone repository:

    ```bash
    git clone https://github.com/dPutra01/klinik-app.git
    cd klinik-app
    ```

2. Install dependensi:

    ```bash
    composer install
    npm install
    npm run build
    ```

3. Buat file environment:

    ```bash
    copy .env.example .env
    php artisan key:generate
    ```

    Di Linux/macOS gunakan `cp .env.example .env`.

4. Buat database kosong bernama **`db_klinik_app`** (lewat HeidiSQL, phpMyAdmin, atau MySQL CLI), lalu sesuaikan bagian database di file `.env`:

    ```env
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=db_klinik_app
    DB_USERNAME=root
    DB_PASSWORD=
    ```

5. Jalankan migrasi dan seeder:

    ```bash
    php artisan migrate:fresh --seed
    ```

    Seeder mengisi data awal Poliklinik (Poli Umum dan Poli Gigi), Dokter, dan Pasien.

6. Jalankan aplikasi:

    ```bash
    php artisan serve
    ```

    Buka http://127.0.0.1:8000 di browser.

## Akun Login

Aplikasi ini tidak menyediakan akun bawaan. Buka halaman **Register** untuk membuat akun baru, lalu login menggunakan akun tersebut.

## Catatan

- File `.env` tidak disertakan di repository. Buat sendiri dari `.env.example` seperti pada langkah 3.
- Perintah `migrate:fresh` menghapus semua tabel dan datanya, termasuk akun user. Gunakan hanya di database lokal.

## Pembagian Tugas

| Anggota Tugas          |
| ---------------------- | ------------------------------------------------------------------------------------------------------ |
| Muhammad Dwi Putra     | Setup project, authentication, CRUD Poliklinik dan Dokter, seeder, penyelesaian merge conflict, README |
| Rogio Fardan Yamiharja | CRUD Pasien dan Kunjungan                                                                              |
