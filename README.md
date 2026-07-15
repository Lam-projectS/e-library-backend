# 📚 E-Library Management System

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 13">
  <img src="https://img.shields.io/badge/PHP-8.3-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.3">
  <img src="https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL">
  <img src="https://img.shields.io/badge/Sanctum-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Sanctum">
  <img src="https://img.shields.io/badge/API-RESTful-25D366?style=for-the-badge&logo=api&logoColor=white" alt="RESTful API">
</p>

<p align="center">
  RESTful API untuk manajemen perpustakaan digital (E-Library) berbasis <strong>Laravel 13</strong> dengan sistem role multi-level, autentikasi token, dan manajemen peminjaman buku yang lengkap.
</p>

---

## ✨ Fitur Utama

| Fitur | Deskripsi |
|-------|-----------|
| 🔐 **Multi Role** | Super Admin, Admin, Pustakawan (Santri/Staff), dan Member |
| 📖 **Manajemen Buku** | CRUD buku dengan kategori, pencarian, dan filter |
| 📋 **Peminjaman Manual** | Petugas mencatat peminjaman dengan status langsung aktif |
| 🤲 **Peminjaman Mandiri** | User mengajukan peminjaman online → disetujui petugas |
| 🔄 **Pengembalian** | Proses pengembalian dengan hitung denda otomatis (Rp 1.000/hari) |
| 💰 **Pembayaran Denda** | Tracking pembayaran denda per peminjaman |
| 📊 **Dashboard** | Statistik real-time: total buku, peminjaman aktif, denda, dll |
| ⭐ **Rating & Ulasan** | User bisa memberi rating (1-5) dan ulasan buku |
| ❤️ **Favorit** | Simpan buku favorit (wishlist) per user |
| 👥 **Manajemen User** | CRUD user dengan assignment role (khusus admin) |
| 🏷️ **Kategori** | Pengelompokan buku dengan kategori many-to-many |

---

## 🛠️ Tech Stack

| Teknologi | Version |
|-----------|---------|
| **Laravel** | 13.x |
| **PHP** | ^8.3 |
| **MySQL** | 8.0+ |
| **Laravel Sanctum** | ^4.0 |
| **Spatie Permission** | ^8.3 |

---

## 📋 Prerequisites

Sebelum memulai, pastikan environment Anda sudah memiliki:

- **PHP** >= 8.3 ([download](https://www.php.net/downloads))
- **Composer** >= 2.x ([download](https://getcomposer.org/download/))
- **MySQL** >= 8.0 (atau MariaDB >= 10.3)
- **Node.js** & **NPM** (untuk frontend assets, opsional)
- **Git** ([download](https://git-scm.com/downloads))

---

## 🚀 Cara Menjalankan Project

### 1. Clone Repository

```bash
git clone https://github.com/username/library-management.git
cd library-management
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Konfigurasi Environment

```bash
cp .env.example .env
```

Buka file `.env` dan sesuaikan konfigurasi database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=library_management
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Jalankan Migrasi & Seeder

```bash
php artisan migrate:fresh --seed
```

Perintah ini akan:
- Membuat semua tabel (users, books, borrowings, categories, dll)
- Mengisi data awal: **8 kategori buku** + **6 akun demo**

### 6. Jalankan Server

```bash
php artisan serve
```

Server akan berjalan di **http://127.0.0.1:8000**

### 7. (Opsional) Symlink Storage

```bash
php artisan storage:link
```

---

## 👤 Akun Demo

Setelah menjalankan seeder, tersedia 6 akun demo dengan password default: **`password`**

| Role | Email | Type | Akses |
|------|-------|------|-------|
| 🛡️ **Super Admin** | `superadmin@library.test` | — | Full akses seluruh sistem |
| ⚙️ **Admin** | `admin@library.test` | — | Manajemen buku, user, peminjaman |
| 📚 **Pustakawan Santri** | `pustakawan.santri@library.test` | santri | Manajemen buku & peminjaman |
| 📚 **Pustakawan Staff** | `pustakawan.staff@library.test` | staff | Manajemen buku & peminjaman |
| 👤 **Santri User** | `santri@library.test` | santri | Lihat buku, peminjaman mandiri |
| 👤 **Staff User** | `staff@library.test` | staff | Lihat buku, peminjaman mandiri |

> **Login**: `POST /api/login` dengan email + password → dapatkan **Bearer Token**

---

## 📖 Dokumentasi API

### Autentikasi

Semua endpoint (kecuali login) memerlukan **Bearer Token** yang dikirim via header:

```
Authorization: Bearer {token}
```

---

### 🔐 Auth Endpoints

#### Login
```http
POST /api/login
Content-Type: application/json

{
  "email": "superadmin@library.test",
  "password": "password"
}
```

**Response (200):**
```json
{
  "message": "Login successful",
  "token": "1|abc123def456...",
  "user": {
    "id": 1,
    "name": "Super Admin",
    "email": "superadmin@library.test",
    "pustakawan_type": null,
    "roles": ["super_admin"]
  }
}
```

#### Logout
```http
POST /api/logout
Authorization: Bearer {token}
```

#### Get Current User
```http
GET /api/user
Authorization: Bearer {token}
```

---

### 📖 Book Endpoints

#### List Buku (dengan filter)
```http
GET /api/books?judul=Laravel&penulis=Ahmad&category_id=1&tersedia=1&per_page=10
```

**Parameter Filter:**

| Parameter | Type | Deskripsi |
|-----------|------|-----------|
| `judul` | string | Cari berdasarkan judul |
| `penulis` | string | Cari berdasarkan penulis |
| `isbn` | string | Cari berdasarkan ISBN |
| `penerbit` | string | Cari berdasarkan penerbit |
| `tahun_terbit` | integer | Filter tahun terbit |
| `rak_lokasi` | string | Cari berdasarkan rak |
| `category_id` | integer | Filter kategori |
| `tersedia` | boolean | `1` = hanya yang stok > 0 |
| `per_page` | integer | Jumlah per halaman (default 10) |

#### Detail Buku
```http
GET /api/books/{id}
```

#### Tambah Buku `[super_admin | admin | pustakawan]`
```http
POST /api/books
Content-Type: application/json

{
  "judul_buku": "Laravel 13 untuk Pemula",
  "isbn": "978-602-1234-56-7",
  "penulis": "Ahmad Fauzi",
  "penerbit": "Edu Publisher",
  "tahun_terbit": 2025,
  "stok_buku": 10,
  "rak_lokasi": "B-03",
  "category_ids": [1, 2]
}
```

#### Update Buku `[super_admin | admin | pustakawan]`
```http
PUT /api/books/{id}
```

#### Hapus Buku `[super_admin | admin | pustakawan]`
```http
DELETE /api/books/{id}
```

---

### 🏷️ Category Endpoints

#### List Kategori
```http
GET /api/categories
```

#### Detail Kategori
```http
GET /api/categories/{id}
```

#### Tambah Kategori `[super_admin | admin | pustakawan]`
```http
POST /api/categories
Content-Type: application/json

{
  "nama": "Kecerdasan Buatan",
  "deskripsi": "Buku tentang AI dan Machine Learning"
}
```

#### Update Kategori `[super_admin | admin | pustakawan]`
```http
PUT /api/categories/{id}
```

#### Hapus Kategori `[super_admin | admin | pustakawan]`
```http
DELETE /api/categories/{id}
```

---

### 📋 Borrowing Endpoints

#### List Peminjaman
```http
GET /api/borrowings?user_id=5&status=dipinjam&terlambat=1&dari=2026-01-01&sampai=2026-12-31
```

**Parameter Filter:**

| Parameter | Type | Deskripsi |
|-----------|------|-----------|
| `user_id` | integer | Filter berdasarkan peminjam |
| `status` | string | `pending`, `dipinjam`, `dikembalikan`, `ditolak` |
| `dari` | date | Filter tanggal awal dibuat |
| `sampai` | date | Filter tanggal akhir dibuat |
| `terlambat` | boolean | `1` = hanya peminjaman terlambat |
| `per_page` | integer | Jumlah per halaman (default 10) |

> **User biasa** hanya bisa melihat peminjaman miliknya sendiri.

#### Tambah Peminjaman Manual `[super_admin | admin | pustakawan]`
```http
POST /api/borrowings
Content-Type: application/json

{
  "user_id": 5,
  "id_pustakawan": 1,
  "jadwal_pengembalian": "2026-07-22",
  "book_ids": [1, 2]
}
```

**Business Logic:**
- ✅ Validasi stok buku
- ✅ DB Transaction — data integrity terjamin
- ✅ Status langsung `dipinjam`
- ✅ Stok berkurang otomatis
- ⛔ Maksimal **2 buku** per transaksi

#### Peminjaman Mandiri (Self-Service)
```http
POST /api/borrowings/mandiri
Content-Type: application/json

{
  "jadwal_pengembalian": "2026-07-22",
  "book_ids": [1]
}
```

- Status menjadi **`pending`** — menunggu persetujuan pustakawan
- Stok **belum** berkurang sampai disetujui

#### Approve Peminjaman `[super_admin | admin | pustakawan]`
```http
PUT /api/borrowings/{id}/approve
Content-Type: application/json

{
  "id_pustakawan": 1,
  "status": "dipinjam"
}
```

| `status` | Hasil |
|----------|-------|
| `dipinjam` | ✅ Disetujui — stok berkurang |
| `ditolak` | ❌ Ditolak — stok tetap |

#### Detail Peminjaman
```http
GET /api/borrowings/{id}
```

---

### 🔄 Return Endpoints

#### Proses Pengembalian `[super_admin | admin | pustakawan]`
```http
POST /api/returns
Content-Type: application/json

{
  "id_pustakawan": 1,
  "id_peminjaman": 1,
  "book_ids": [1, 2]
}
```

**Business Logic:**
- ✅ DB Transaction
- ✅ `is_returned` = true pada BorrowingItem
- ✅ Stok buku bertambah otomatis
- ✅ Jika semua buku dikembalikan → status `dikembalikan`
- ✅ Denda otomatis: **Rp 1.000 per hari** keterlambatan

---

### 💰 Fine Payment Endpoints

#### Bayar Denda `[super_admin | admin | pustakawan]`
```http
PUT /api/borrowings/{id}/bayar-denda
Content-Type: application/json

{
  "id_pustakawan": 1
}
```

- ✅ Hanya bisa jika `denda > 0` dan `denda_lunas = false`
- ✅ Mengisi `tanggal_pelunasan` dengan tanggal hari ini

---

### ⭐ Review Endpoints

#### List Ulasan Buku
```http
GET /api/books/{id}/reviews
```

#### Tambah Ulasan
```http
POST /api/books/{id}/reviews
Content-Type: application/json

{
  "rating": 5,
  "ulasan": "Buku sangat bagus dan mudah dipahami"
}
```

- Rating: **1–5**
- 1 user hanya bisa 1 ulasan per buku

#### Update Ulasan
```http
PUT /api/reviews/{id}
```

#### Hapus Ulasan
```http
DELETE /api/reviews/{id}
```

---

### ❤️ Favorite Endpoints

#### Toggle Favorit
```http
POST /api/books/{id}/favorites
```

- Jika belum difavoritkan → tambah
- Jika sudah → hapus

#### List Favorit Saya
```http
GET /api/favorites
```

---

### 👥 User Management Endpoints `[super_admin | admin]`

#### List Semua User
```http
GET /api/users
```

#### Tambah User
```http
POST /api/users
Content-Type: application/json

{
  "name": "Budi Santoso",
  "email": "budi@library.test",
  "password": "password123",
  "pustakawan_type": "santri",
  "role": "pustakawan"
}
```

#### Detail User
```http
GET /api/users/{id}
```

#### Update User
```http
PUT /api/users/{id}
Content-Type: application/json

{
  "name": "Budi Update",
  "role": "admin"
}
```

#### Hapus User
```http
DELETE /api/users/{id}
```

> ❌ Tidak bisa menghapus akun sendiri

---

### 📊 Dashboard Endpoints `[super_admin | admin | pustakawan]`

#### Statistik Lengkap
```http
GET /api/dashboard
```

**Response (200):**
```json
{
  "data": {
    "statistik_utama": {
      "total_buku": 25,
      "total_user": 6,
      "peminjaman_aktif": 3,
      "peminjaman_tertunda": 1,
      "pengembalian_selesai": 12,
      "peminjaman_terlambat": 1
    },
    "denda": {
      "belum_lunas": 15000,
      "sudah_lunas": 5000
    },
    "buku_terpopuler": [ ... ],
    "peminjaman_terbaru": [ ... ],
    "peminjaman_per_bulan": [
      { "bulan": "2026-01", "total": 5 },
      { "bulan": "2026-02", "total": 8 }
    ]
  }
}
```

---

## 🧩 Role & Permission Matrix

| Fitur | Super Admin | Admin | Pustakawan | User Biasa |
|-------|:-----------:|:-----:|:----------:|:----------:|
| Manajemen Buku (CRUD) | ✅ | ✅ | ✅ | ❌ |
| Manajemen Kategori | ✅ | ✅ | ✅ | ❌ |
| Peminjaman Manual | ✅ | ✅ | ✅ | ❌ |
| Approve Peminjaman | ✅ | ✅ | ✅ | ❌ |
| Pengembalian | ✅ | ✅ | ✅ | ❌ |
| Pembayaran Denda | ✅ | ✅ | ✅ | ❌ |
| Manajemen User | ✅ | ✅ | ❌ | ❌ |
| Dashboard | ✅ | ✅ | ✅ | ❌ |
| Lihat Buku | ✅ | ✅ | ✅ | ✅ |
| Peminjaman Mandiri | ✅ | ✅ | ✅ | ✅ |
| Rating & Ulasan | ✅ | ✅ | ✅ | ✅ |
| Favorit | ✅ | ✅ | ✅ | ✅ |

---

## 🗄️ Struktur Database

```
users                    → id, name, email, password, pustakawan_type
  ├── roles              ← Spatie Permission (many-to-many)
  └── permissions        ← Spatie Permission (many-to-many)
books                    → id, judul_buku, isbn, penulis, penerbit, tahun_terbit, stok_buku, rak_lokasi
  └── categories         ← many-to-many via book_category
categories               → id, nama, slug, deskripsi
borrowings               → id, user_id, pustakawan_id, jadwal_pengembalian, tanggal_pengembalian, status, denda, denda_lunas
  └── borrowing_items    → id, borrowing_id, book_id, is_returned
reviews                  → id, user_id, book_id, rating, ulasan
favorites                → id, user_id, book_id
```

---

## ⚠️ Error Handling

API menggunakan HTTP status code standar:

| Status Code | Deskripsi |
|:-----------:|-----------|
| **200** | Success |
| **201** | Created |
| **400** | Bad Request |
| **401** | Unauthenticated (token tidak valid) |
| **403** | Forbidden (tidak punya akses role) |
| **404** | Resource tidak ditemukan |
| **422** | Validation Error — detail error di `errors` |
| **500** | Internal Server Error |

**Contoh response error (422):**
```json
{
  "message": "Judul buku wajib diisi (and 2 more errors)",
  "errors": {
    "judul_buku": ["Judul buku wajib diisi"],
    "isbn": ["ISBN sudah terdaftar"],
    "stok_buku": ["Stok buku tidak boleh negatif"]
  }
}
```

**Contoh response error (403):**
```json
{
  "message": "Forbidden",
  "exception": "This action is unauthorized."
}
```

---

## 🧪 Testing

```bash
# Menjalankan semua test
php artisan test

# Refresh database dengan data sample
php artisan migrate:fresh --seed
```

---

## 🏗️ Arsitektur

```
app/
├── Http/
│   ├── Controllers/
│   │   └── Api/
│   │       ├── AuthController.php
│   │       ├── BookController.php
│   │       ├── BorrowingController.php
│   │       ├── CategoryController.php
│   │       ├── DashboardController.php
│   │       ├── FavoriteController.php
│   │       ├── ReturnController.php
│   │       ├── ReviewController.php
│   │       └── UserManagementController.php
│   ├── Requests/
│   │   ├── ApproveBorrowingRequest.php
│   │   ├── PayFineRequest.php
│   │   ├── SelfBorrowingRequest.php
│   │   ├── StoreBookRequest.php
│   │   ├── StoreBorrowingRequest.php
│   │   ├── StoreCategoryRequest.php
│   │   ├── StoreReviewRequest.php
│   │   ├── StoreReturnRequest.php
│   │   ├── StoreUserRequest.php
│   │   ├── UpdateBookRequest.php
│   │   ├── UpdateCategoryRequest.php
│   │   └── UpdateUserRequest.php
│   └── Resources/
│       ├── BookResource.php
│       ├── BorrowingItemResource.php
│       ├── BorrowingResource.php
│       ├── CategoryResource.php
│       ├── ReviewResource.php
│       └── UserResource.php
├── Models/
│   ├── Book.php
│   ├── Borrowing.php
│   ├── BorrowingItem.php
│   ├── Category.php
│   ├── Favorite.php
│   ├── Review.php
│   └── User.php
└── ...
```

<p align="center">
  <b>Developed by Labib Al Mubarok </b>
</p>
---


