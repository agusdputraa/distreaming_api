# diStreaming API - Laravel Backend

Backend API untuk aplikasi streaming film diStreaming. Dibuat dengan Laravel 11 dan MySQL.

## 🚀 Fitur

- **CRUD Complete** untuk Movies dan Movie Categories
- **Filter & Search** - Pencarian berdasarkan judul, kategori, tahun rilis, dan rating
- **Sorting** - Urutkan berdasarkan rating, judul, atau tahun rilis
- **Rating Classification** - Otomatis mengklasifikasikan film (Top Rated, Popular, Regular)
- **Validasi Input** - Validasi lengkap dengan pesan error dalam Bahasa Indonesia
- **API Response Standar** - Struktur response yang konsisten
- **Pagination** - Mendukung pagination untuk data besar

## 📋 Requirements

- PHP >= 8.2
- Composer
- MySQL
- Laravel 11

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
DB_PASSWORD=
```

**Catatan:** Pastikan database `diStreaming` sudah di-import dari file `diStreaming.sql`

### 3. Generate Application Key
```bash
php artisan key:generate
```

### 4. Jalankan Server
```bash
php artisan serve
```

Server akan berjalan di `http://localhost:8000`

## 📚 API Endpoints

Base URL: `http://localhost:8000/api/v1`

### Movie Categories

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/categories` | Dapatkan semua kategori |
| GET | `/categories/{id}` | Dapatkan detail kategori |
| POST | `/categories` | Tambah kategori baru |
| PUT/PATCH | `/categories/{id}` | Update kategori |
| DELETE | `/categories/{id}` | Hapus kategori |

#### Query Parameters (Categories)
- `search` - Cari berdasarkan nama kategori
- `sort_by` - Field untuk sorting (category_name, category_id)
- `sort_order` - Urutan sorting (asc, desc)
- `per_page` - Jumlah item per halaman (default: 15)

#### Contoh Request:
```bash
# Get all categories
GET http://localhost:8000/api/v1/categories

# Search categories
GET http://localhost:8000/api/v1/categories?search=Action

# Create category
POST http://localhost:8000/api/v1/categories
Content-Type: application/json

{
  "category_name": "Horror"
}
```

---

### Movies

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/movies` | Dapatkan semua film |
| GET | `/movies/{id}` | Dapatkan detail film |
| POST | `/movies` | Tambah film baru |
| PUT/PATCH | `/movies/{id}` | Update film |
| DELETE | `/movies/{id}` | Hapus film |

#### Query Parameters (Movies)
- `search` - Cari berdasarkan judul film
- `category_id` - Filter berdasarkan kategori
- `release_year` - Filter berdasarkan tahun rilis
- `min_rating` - Rating minimum
- `max_rating` - Rating maksimum
- `sort_by` - Field untuk sorting (rating, title, release_year)
- `sort_order` - Urutan sorting (asc, desc)
- `per_page` - Jumlah item per halaman (default: 15)

#### Contoh Request:
```bash
# Get all movies
GET http://localhost:8000/api/v1/movies

# Search movies
GET http://localhost:8000/api/v1/movies?search=Love

# Filter by category
GET http://localhost:8000/api/v1/movies?category_id=5

# Filter by rating
GET http://localhost:8000/api/v1/movies?min_rating=8.0

# Sort by rating (descending)
GET http://localhost:8000/api/v1/movies?sort_by=rating&sort_order=desc

# Combine filters
GET http://localhost:8000/api/v1/movies?category_id=1&min_rating=8.0&sort_by=rating

# Create movie
POST http://localhost:8000/api/v1/movies
Content-Type: application/json

{
  "movie_title": "Inception",
  "movie_rating": 8.8,
  "movie_release_year": 2010,
  "category_id": 6
}

# Update movie
PUT http://localhost:8000/api/v1/movies/1
Content-Type: application/json

{
  "movie_rating": 9.0
}
```

## 📝 API Response Format

### Success Response
```json
{
  "success": true,
  "message": "Data film berhasil diambil",
  "data": {
    "movie_id": 1,
    "movie_title": "The Last Warrior",
    "movie_rating": "8.5",
    "movie_release_year": 2023,
    "category_id": 1,
    "rating_classification": "Top Rated",
    "category": {
      "category_id": 1,
      "category_name": "Action"
    }
  }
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
  "success": false,
  "message": "Validation failed",
  "errors": {
    "movie_title": ["Judul film harus diisi"],
    "movie_rating": ["Rating film harus antara 0 sampai 10"]
  }
}
```

## 🎭 Rating Classification

Setiap film otomatis diklasifikasikan berdasarkan rating-nya:

- **Top Rated**: Rating >= 8.5
- **Popular**: Rating >= 7.0 dan < 8.5
- **Regular**: Rating < 7.0

Rating classification akan otomatis muncul di response sebagai `rating_classification`.

## ✅ Validasi

### Movie Validation
- `movie_title`: Required, string, max 150 karakter
- `movie_rating`: Required, numeric, antara 0-10
- `movie_release_year`: Required, integer, min 1900, max tahun sekarang
- `category_id`: Required, harus ada di tabel movie_categories

### Category Validation
- `category_name`: Required, string, max 100 karakter, unique

## 🗂️ Struktur Project

```
distreaming-api/
├── app/
│   ├── Helpers/
│   │   └── ApiResponse.php          # Helper untuk response API
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── Api/
│   │   │       ├── MovieCategoryController.php
│   │   │       └── MovieController.php
│   │   └── Requests/
│   │       ├── StoreCategoryRequest.php
│   │       ├── UpdateCategoryRequest.php
│   │       ├── StoreMovieRequest.php
│   │       └── UpdateMovieRequest.php
│   └── Models/
│       ├── Movie.php
│       └── MovieCategory.php
├── database/
│   └── migrations/
│       ├── xxxx_create_movie_categories_table.php
│       └── xxxx_create_movies_table.php
└── routes/
    └── api.php                      # API routes
```

## 🧪 Testing dengan Postman/Thunder Client

Import collection atau gunakan endpoint di atas untuk testing.

### Contoh Testing Flow:
1. **Get all categories** - Lihat kategori yang ada
2. **Create new movie** - Tambah film baru
3. **Filter movies** - Test filtering berdasarkan kategori
4. **Search movies** - Test pencarian judul
5. **Sort by rating** - Test sorting berdasarkan rating
6. **Update movie** - Update rating film
7. **Delete movie** - Hapus film

## 📖 Dokumentasi Tambahan

- Migration files ada di `database/migrations/`
- Model relationships sudah dikonfigurasi (hasMany & belongsTo)
- Semua error message dalam Bahasa Indonesia
- Response selalu dalam format JSON

## 🐛 Troubleshooting

### Error: Database connection failed
- Pastikan MySQL server berjalan
- Periksa kredensial di file `.env`
- Pastikan database `diStreaming` sudah dibuat dan di-import

### Error: Class not found
```bash
composer dump-autoload
```

### Error: Route not found
```bash
php artisan route:clear
php artisan route:cache
```

## 👨‍💻 Author

Dibuat untuk pembelajaran Laravel Backend Development

## 📄 License

Open source untuk keperluan edukasi
