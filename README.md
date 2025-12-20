# diStreaming API - Laravel Backend

Backend API untuk aplikasi streaming film diStreaming. Dibuat dengan Laravel 11 dan MySQL.

## 🚀 Fitur

-   **Auth System/Sanctum** - Register, Login, Logout, dan User Profile (/me)
-   **Public & Protected Routes** - Akses data publik (GET) dan manajemen data privat (POST-DELETE)
-   **CRUD Complete** untuk Movies dan Movie Categories
-   **Filter & Search** - Pencarian berdasarkan judul, kategori, tahun rilis, dan rating
-   **Sorting** - Urutkan berdasarkan rating, judul, atau tahun rilis
-   **Rating Classification** - Otomatis mengklasifikasikan film (Top Rated, Popular, Regular)
-   **Validasi Input** - Validasi _Inline_ di Controller dengan pesan error Bahasa Indonesia
-   **API Response Standar** - Struktur response yang konsisten

## 📋 Requirements

-   PHP >= 8.2
-   Composer
-   MySQL
-   Laravel 11/12

## 🛠️ Installation

### 1. Install Dependencies

```bash
cd distreaming-api
composer install
```

### 2. Konfigurasi Environment

Edit file `.env` dan sesuaikan konfigurasi database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=diStreaming
DB_USERNAME=root
DB_PASSWORD=root
```

### 3. Jalankan Server

```bash
php artisan serve
```

Server akan berjalan di `http://localhost:8000`

## 📚 API Endpoints

Base URL: `http://localhost:8000/api/v1`

### Authentication

| Method | Endpoint         | Description                 | Auth Required |
| ------ | ---------------- | --------------------------- | ------------- |
| POST   | `/auth/register` | Register user baru          | No            |
| POST   | `/auth/login`    | Login user & dapatkan token | No            |
| POST   | `/auth/logout`   | Logout & hapus token        | **Yes**       |
| GET    | `/auth/me`       | Lihat profile user login    | **Yes**       |

### Movie Categories

| Method | Endpoint           | Description              | Auth Required |
| ------ | ------------------ | ------------------------ | ------------- |
| GET    | `/categories`      | Dapatkan semua kategori  | **Public**    |
| GET    | `/categories/{id}` | Dapatkan detail kategori | **Public**    |
| POST   | `/categories`      | Tambah kategori baru     | **Yes**       |
| PUT    | `/categories/{id}` | Update kategori          | **Yes**       |
| DELETE | `/categories/{id}` | Hapus kategori           | **Yes**       |

### Movies

| Method | Endpoint       | Description          | Auth Required |
| ------ | -------------- | -------------------- | ------------- |
| GET    | `/movies`      | Dapatkan semua film  | **Public**    |
| GET    | `/movies/{id}` | Dapatkan detail film | **Public**    |
| POST   | `/movies`      | Tambah film baru     | **Yes**       |
| PUT    | `/movies/{id}` | Update film          | **Yes**       |
| DELETE | `/movies/{id}` | Hapus film           | **Yes**       |

---

### Contoh Request (Protected)

Untuk endpoint yang membutuhkan Auth, tambahkan Header:

```http
Authorization: Bearer 1|abcdef12345...
Accept: application/json
```

---

## 📝 API Response Format

### Success Response (List - Tanpa Pagination)

```json
{
  "success": true,
  "message": "Data film berhasil diambil",
  "data": [
      {
        "movie_id": 1,
        "movie_title": "The Last Warrior",
        "category": { "name": "Action" },
        "rating_classification": "Top Rated"
      },
      ...
  ]
}
```

### Error Response

```json
{
    "success": false,
    "message": "Film tidak ditemukan",
    "data": null
}
```

### Validation Error Response

```json
{
    "status": "error",
    "message": "Validation Error",
    "errors": {
        "movie_title": ["Judul film harus diisi"],
        "movie_rating": ["Rating film harus antara 0 sampai 10"]
    }
}
```

## 🗂️ Struktur Project

```
distreaming-api/
├── app/
│   ├── Helpers/
│   │   └── ApiResponse.php           # Helper untuk response API
│   ├── Http/
│   │   └── Controllers/
│   │       └── Api/
│   │           ├── AuthController.php          # Auth logic
│   │           ├── MovieCategoryController.php # Categories logic
│   │           └── MovieController.php         # Movies logic
│   └── Models/
│       ├── User.php
│       ├── Movie.php
│       └── MovieCategory.php
├── database/
│   └── migrations/
│       ├── xxxx_create_users_table.php
│       ├── xxxx_create_personal_access_tokens_table.php
│       ├── xxxx_create_movie_categories_table.php
│       └── xxxx_create_movies_table.php
└── routes/
    └── api.php                       # Definisi Routes (Public & Protected)
```
