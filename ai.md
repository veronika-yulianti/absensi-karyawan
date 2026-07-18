# AI.md

# Project
Sistem Absensi Karyawan

## Objective

Bangun aplikasi web **Sistem Absensi Karyawan** menggunakan **Laravel 13**, **PHP 8.4**, **MySQL**, dan **Tailwind CSS**. Aplikasi digunakan untuk mengelola data karyawan, departemen, jabatan, serta pencatatan absensi harian (check-in dan check-out) beserta laporan kehadiran.

Aplikasi memiliki dua bagian utama:

1. **Landing Page** (halaman publik/company profile)
2. **Dashboard Admin** (setelah login)

Project harus mengikuti best practice Laravel sehingga mudah dikembangkan menjadi sistem HRIS di masa depan.

---

# Tech Stack

- Laravel 13
- PHP 8.4
- MySQL 8+
- Tailwind CSS 4
- Laravel Breeze (Blade)
- Vite
- Eloquent ORM

---

# Development Guidelines

Ikuti standar Laravel terbaru.

- MVC Architecture
- Resource Controller
- Eloquent ORM
- Form Request Validation
- Resource Route
- Migration
- Seeder
- Factory
- Blade Components
- Tailwind CSS
- Responsive Design

Gunakan:

- Eloquent Relationship
- Route Model Binding
- Pagination
- Eager Loading

Hindari query SQL mentah apabila dapat menggunakan Eloquent.

---

# Authentication

Gunakan Laravel Breeze.

Fitur:

- Login
- Logout
- Register

Halaman login dan register memiliki judul nama aplikasi serta sedikit penjelasan untuk mendaftar akun atau memulai

Tidak diperlukan:

- Forgot Password
- Email Verification
- Multi Role

Semua halaman dashboard harus menggunakan middleware `auth`.

Landing page dapat diakses tanpa login.

---

# Landing Page

Landing page berfungsi sebagai halaman profil perusahaan.

## Navbar

Menu:

- Home
- Features
- About
- Contact
- Login

---

## Hero Section

Menampilkan:

- Nama aplikasi
- Deskripsi singkat
- Tombol Login
- Tombol Pelajari Lebih Lanjut

---

## Features

Menampilkan fitur utama:

- Manajemen Karyawan
- Manajemen Departemen
- Manajemen Jabatan
- Absensi Harian
- Dashboard Statistik
- Laporan Kehadiran

---

## Company Statistics

Menampilkan statistik secara realtime:

- Total Karyawan
- Total Departemen
- Total Kehadiran Hari Ini

---

## CTA

Ajakan menggunakan aplikasi.

Button:

```
Masuk Dashboard
```

---

## Footer

Berisi:

- Copyright
- Company Information
- Email
- Social Media Placeholder

---

# Dashboard

Dashboard menampilkan ringkasan data.

Statistik:

- Total Karyawan
- Total Departemen
- Total Jabatan
- Hadir Hari Ini
- Terlambat Hari Ini
- Tidak Hadir Hari Ini

Tambahkan widget:

- Absensi Hari Ini
- Karyawan Terbaru
- Grafik Kehadiran Mingguan

---

# Modules

---

## Departemen

CRUD lengkap.

Field:

- nama
- deskripsi

Validasi:

- nama wajib
- nama unik

Relationship:

Department hasMany Employee

---

## Jabatan

CRUD lengkap.

Field:

- nama
- deskripsi

Validasi:

- nama wajib
- nama unik

Relationship:

Position hasMany Employee

---

## Karyawan

CRUD lengkap.

Field:

- NIK
- Nama
- Jenis Kelamin
- Tanggal Lahir
- Email
- Nomor Telepon
- Alamat
- Departemen
- Jabatan
- Foto

Validasi:

- NIK unik
- Email unik
- Nama wajib

Relationship:

Employee belongsTo Department

Employee belongsTo Position

Employee hasMany Attendance

Upload foto menggunakan Laravel Storage.

---

## Absensi

CRUD lengkap.

Field:

- Karyawan
- Tanggal
- Jam Masuk
- Jam Keluar
- Status
- Keterangan

Pilihan Status:

- Hadir
- Terlambat
- Izin
- Sakit
- Alpha

Business Rules

Saat check-in:

- otomatis mengisi jam masuk

Saat check-out:

- otomatis mengisi jam keluar

Satu karyawan hanya boleh memiliki satu absensi setiap hari.

Status Terlambat otomatis apabila jam masuk melewati pukul **08:00**.

Jam kerja:

```
Masuk : 08:00

Pulang : 17:00
```

---

## Laporan Kehadiran

Menampilkan seluruh data absensi.

Filter:

- Tanggal
- Bulan
- Tahun
- Departemen
- Jabatan
- Status

Statistik:

- Total Hadir
- Total Terlambat
- Total Izin
- Total Sakit
- Total Alpha

Fitur:

- Search
- Pagination
- Export CSV
- Print

---

# Database

## users

```
id
name
email
password
remember_token
timestamps
```

---

## departments

```
id
nama
deskripsi
timestamps
```

---

## positions

```
id
nama
deskripsi
timestamps
```

---

## employees

```
id
department_id
position_id
nik
nama
jenis_kelamin
tanggal_lahir
email
telepon
alamat
foto
timestamps
```

Foreign Key

```
department_id

position_id
```

---

## attendances

```
id
employee_id
tanggal
jam_masuk
jam_keluar
status
keterangan
timestamps
```

Foreign Key

```
employee_id
```

---

# Relationships

Department

```
hasMany(Employee)
```

Position

```
hasMany(Employee)
```

Employee

```
belongsTo(Department)

belongsTo(Position)

hasMany(Attendance)
```

Attendance

```
belongsTo(Employee)
```

---

# Navigation

```
Dashboard

Master Data
    Departemen
    Jabatan
    Karyawan

Absensi

Laporan

Logout
```

---

# UI Requirements

Gunakan Tailwind CSS sepenuhnya.

Dashboard memiliki:

- Responsive Sidebar
- Top Navigation
- Breadcrumb
- Flash Notification
- Empty State
- Loading State

Semua tabel memiliki:

- Search
- Pagination
- Sorting
- Filter

Semua form memiliki:

- Client Validation
- Server Validation
- Cancel Button
- Save Button

Gunakan Heroicons.

Desain modern, clean, dan minimalis.

---

# Dashboard Components

Dashboard minimal memiliki:

- Statistics Cards
- Weekly Attendance Chart
- Today's Attendance Table
- New Employees
- Attendance Summary

---

# Landing Page Design

Gunakan warna:

- White
- Slate
- Emerald

Layout:

```
Navbar

Hero

Features

Statistics

CTA

Footer
```

Navbar sticky ketika di-scroll.

Gunakan animasi sederhana pada Hero dan Card.

---

# Validation Rules

Department

```
nama required
unique
```

Position

```
nama required
unique
```

Employee

```
nik required
unique

nama required

email unique

departemen required

jabatan required
```

Attendance

```
employee required

tanggal required

unique(employee,tanggal)

status required
```

---

# Seeder

Generate menggunakan Factory.

Departemen

```
6 data
```

Contoh:

- HR
- IT
- Finance
- Marketing
- Production
- General Affairs

---

Jabatan

```
8 data
```

Contoh:

- Manager
- Supervisor
- Staff
- Operator
- Admin
- Security
- Driver
- Technician

---

Karyawan

```
100 data
```

---

Absensi

```
1000 data
```

Generate data absensi selama 30 hari terakhir.

---

Admin

```
Email

admin@example.com

Password

password
```

---

# Folder Structure

```
app/

    Models/

    Http/
        Controllers/
        Requests/

database/

    migrations/
    factories/
    seeders/

resources/

    views/

        layouts/

        landing/

        dashboard/

        departments/

        positions/

        employees/

        attendances/

        reports/

        components/
```

---

# Workflow

Landing Page

```
Visitor membuka website

↓

Melihat profil perusahaan

↓

Melihat fitur aplikasi

↓

Klik Login

↓

Masuk Dashboard
```

Dashboard

```
Login

↓

Kelola Departemen

↓

Kelola Jabatan

↓

Kelola Karyawan

↓

Input Absensi

↓

Dashboard otomatis diperbarui

↓

Laporan Kehadiran
```

---

# Deliverables

Project harus menghasilkan aplikasi Laravel yang memiliki:

- Landing Page modern
- Authentication (Laravel Breeze)
- Dashboard Admin
- CRUD Departemen
- CRUD Jabatan
- CRUD Karyawan
- Upload Foto Karyawan
- CRUD Absensi
- Dashboard Statistik
- Grafik Kehadiran
- Riwayat Kehadiran
- Search
- Pagination
- Sorting
- Filtering
- Export CSV
- Print
- Seeder
- Factory
- Responsive Tailwind CSS
- Validasi lengkap
- Kode mengikuti best practice Laravel

---

# Run Instructions

Project harus dapat dijalankan dengan:

```bash
composer install

cp .env.example .env

php artisan key:generate

php artisan migrate --seed

npm install

npm run build

php artisan serve
```

Cukup mengatur koneksi database pada file `.env`, tanpa konfigurasi tambahan lainnya.