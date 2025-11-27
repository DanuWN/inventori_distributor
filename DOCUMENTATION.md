# 📦 Inventory Management System

Sistem manajemen inventory sederhana berbasis Laravel 12 dengan fitur CRUD lengkap, autentikasi, dan relasi database yang kompleks.

## ✨ Fitur Utama

### 1. **Manajemen Kategori**
- Create (Tambah kategori baru)
- Read (Lihat daftar kategori)
- Update (Edit kategori)
- Delete (Hapus kategori dengan soft delete)
- Restore (Kembalikan kategori yang dihapus)
- Relasi One-to-Many dengan Produk

### 2. **Manajemen Produk**
- Create (Tambah produk dengan detail lengkap)
- Read (Lihat daftar produk dengan pagination)
- Update (Edit produk dan supplier-nya)
- Delete (Hapus produk dengan soft delete)
- Restore (Kembalikan produk yang dihapus)
- Relasi Many-to-One dengan Kategori
- Relasi Many-to-Many dengan Supplier

### 3. **Manajemen Supplier**
- Create (Tambah supplier baru)
- Read (Lihat daftar supplier)
- Update (Edit informasi supplier)
- Delete (Hapus supplier)
- Relasi Many-to-Many dengan Produk

### 4. **Autentikasi & Keamanan**
- Registrasi user baru
- Login dengan email & password
- Logout
- Session management
- Password hashing dengan bcrypt
- Semua route protected dengan middleware auth

### 5. **Dashboard**
- Statistik total kategori, produk, dan supplier
- Total stok barang
- Daftar produk terbaru
- Kategori terpopuler

### 6. **Soft Deletes**
- Kategori & Produk menggunakan SoftDeletes
- Data dapat dipulihkan (restore)
- Mencegah kehilangan data penting

## 📊 Struktur Database

### Relasi Data:

```
CATEGORIES (1) ──── (Many) PRODUCTS
                      │
                      ├──── (Many) SUPPLIERS (Pivot: product_supplier)
                      │
                      └──── (1) CATEGORIES

SUPPLIERS (Many) ──── (Many) PRODUCTS (Pivot: product_supplier)
                      │
                      └──── unit_cost (harga per unit)
```

### Tabel yang Digunakan:

1. **users** - Data user untuk login/register
2. **categories** - Kategori produk (dengan soft delete)
3. **products** - Data produk (dengan soft delete)
4. **suppliers** - Data supplier
5. **product_supplier** - Tabel junction untuk relasi many-to-many

## 🛠️ Teknologi yang Digunakan

- **Framework**: Laravel 12
- **Database**: MySQL / SQLite
- **Authentication**: Laravel Built-in Auth
- **Validation**: Form Request Classes
- **ORM**: Eloquent
- **Frontend**: Blade Templates
- **Styling**: CSS Custom (Simple & Clean)

## 📋 Persyaratan Sistem

- PHP >= 8.2
- Composer
- Node.js & NPM (untuk Vite)
- MySQL atau SQLite

## 🚀 Instalasi & Setup

### 1. Clone atau Setup Project

```bash
cd c:\laragon\www\inventory-management
```

### 2. Install Dependencies

```bash
# PHP Dependencies
composer install

# JavaScript Dependencies
npm install
```

### 3. Setup Environment File

```bash
# Buat file .env dari .env.example
copy .env.example .env

# Generate aplikasi key
php artisan key:generate
```

### 4. Setup Database

```bash
# Jalankan migrations
php artisan migrate

# Jalankan seeders (opsional, untuk data dummy)
php artisan db:seed
```

### 5. Build Assets

```bash
# Untuk production
npm run build

# Untuk development dengan hot reload
npm run dev
```

### 6. Jalankan Development Server

```bash
# Terminal 1 - Laravel Server
php artisan serve

# Terminal 2 - Vite Dev Server
npm run dev
```

Aplikasi akan berjalan di: `http://localhost:8000`

## 👤 Default Login Credentials

Setelah menjalankan seeder, Anda bisa login dengan:

- **Email**: admin@inventory.com
- **Password**: password

Atau buat akun baru melalui halaman Register.

## 📁 Struktur Project

```
inventory-management/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php
│   │   │   ├── CategoryController.php
│   │   │   ├── ProductController.php
│   │   │   └── SupplierController.php
│   │   ├── Requests/
│   │   │   ├── StoreCategoryRequest.php
│   │   │   ├── UpdateCategoryRequest.php
│   │   │   ├── StoreProductRequest.php
│   │   │   ├── UpdateProductRequest.php
│   │   │   ├── StoreSupplierRequest.php
│   │   │   └── UpdateSupplierRequest.php
│   └── Models/
│       ├── User.php
│       ├── Category.php
│       ├── Product.php
│       └── Supplier.php
├── database/
│   ├── migrations/
│   └── seeders/
│       ├── CategorySeeder.php
│       ├── SupplierSeeder.php
│       ├── ProductSeeder.php
│       └── DatabaseSeeder.php
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php
│       ├── auth/
│       │   ├── login.blade.php
│       │   └── register.blade.php
│       ├── categories/
│       │   ├── index.blade.php
│       │   ├── create.blade.php
│       │   ├── edit.blade.php
│       │   └── show.blade.php
│       ├── products/
│       │   ├── index.blade.php
│       │   ├── create.blade.php
│       │   ├── edit.blade.php
│       │   └── show.blade.php
│       ├── suppliers/
│       │   ├── index.blade.php
│       │   ├── create.blade.php
│       │   ├── edit.blade.php
│       │   └── show.blade.php
│       ├── dashboard.blade.php
│       └── welcome.blade.php
└── routes/
    └── web.php
```

## 🔗 Routes yang Tersedia

### Authentication Routes
```
GET  /login              - Halaman login
POST /login              - Proses login
GET  /register           - Halaman registrasi
POST /register           - Proses registrasi
POST /logout             - Logout
```

### Dashboard
```
GET  /dashboard          - Dashboard utama
```

### Categories
```
GET    /categories                - Daftar kategori
GET    /categories/create          - Form tambah kategori
POST   /categories                 - Simpan kategori baru
GET    /categories/{id}            - Lihat detail kategori
GET    /categories/{id}/edit       - Form edit kategori
PUT    /categories/{id}            - Update kategori
DELETE /categories/{id}            - Hapus kategori
POST   /categories/{id}/restore    - Restore kategori yang dihapus
```

### Products
```
GET    /products                   - Daftar produk
GET    /products/create            - Form tambah produk
POST   /products                   - Simpan produk baru
GET    /products/{id}              - Lihat detail produk
GET    /products/{id}/edit         - Form edit produk
PUT    /products/{id}              - Update produk
DELETE /products/{id}              - Hapus produk
POST   /products/{id}/restore      - Restore produk yang dihapus
```

### Suppliers
```
GET    /suppliers                  - Daftar supplier
GET    /suppliers/create           - Form tambah supplier
POST   /suppliers                  - Simpan supplier baru
GET    /suppliers/{id}             - Lihat detail supplier
GET    /suppliers/{id}/edit        - Form edit supplier
PUT    /suppliers/{id}             - Update supplier
DELETE /suppliers/{id}             - Hapus supplier
```

## ✅ Form Validation

Semua form dilindungi dengan Form Request Validation:

### Categories
- Nama kategori: required, string, max:255, unique
- Deskripsi: nullable, string

### Products
- Nama produk: required, string, max:255, unique
- Kategori: required, exists di tabel categories
- Harga: required, numeric, min:0
- Jumlah stok: required, integer, min:0
- Deskripsi: nullable, string
- Supplier: bisa pilih multiple, with unit cost

### Suppliers
- Nama supplier: required, string, max:255, unique
- Email: nullable, email, max:255
- Telepon: nullable, string, max:20
- Alamat: nullable, string

## 💡 Contoh Penggunaan

### 1. Tambah Kategori
1. Login ke dashboard
2. Klik menu "Kategori"
3. Klik tombol "Tambah Kategori"
4. Isi form dengan data kategori
5. Klik "Simpan Kategori"

### 2. Tambah Produk dengan Supplier
1. Go to Produk menu
2. Klik "Tambah Produk"
3. Isi detail produk (nama, kategori, harga, stok)
4. Pilih supplier dan isi harga unit dari supplier tersebut
5. Klik "Simpan Produk"

### 3. Lihat Detail Kategori dengan Produknya
1. Klik menu "Kategori"
2. Klik "Lihat" pada kategori yang ingin dilihat
3. Sistem akan menampilkan semua produk dalam kategori tersebut

## 🔄 Soft Delete

Kategori dan Produk menggunakan soft delete, artinya:
- Data tidak benar-benar dihapus dari database
- Data akan ditandai dengan `deleted_at` timestamp
- Data masih bisa dipulihkan (restore)
- Data tidak akan tampil di daftar normal

## 📝 Catatan Penting

1. **Password**: Selalu gunakan password yang kuat saat registrasi
2. **Supplier**: Satu produk bisa memiliki multiple supplier dengan harga unit yang berbeda
3. **Kategori**: Jangan hapus kategori yang masih memiliki produk (atau gunakan restore jika diperlukan)
4. **Validasi**: Semua input divalidasi di server side
5. **Pagination**: Daftar kategori, produk, dan supplier menggunakan pagination (10 items per halaman)

## 🐛 Troubleshooting

### Error: "No application encryption key has been specified"
```bash
php artisan key:generate
```

### Error: "SQLSTATE[HY000]: General error: 1030"
Jalankan migrations:
```bash
php artisan migrate
```

### Error: "Class not found"
Update composer autoloader:
```bash
composer dump-autoload
```

### Assets tidak ter-update
Build ulang assets:
```bash
npm run build
```

## 📚 Resource Pembelajaran

- [Laravel Documentation](https://laravel.com/docs)
- [Laravel Eloquent](https://laravel.com/docs/eloquent)
- [Laravel Authentication](https://laravel.com/docs/authentication)
- [Form Request Validation](https://laravel.com/docs/validation#form-request-validation)

## 📄 License

MIT License - Bebas digunakan untuk keperluan komersial maupun non-komersial.

## 👨‍💻 Author

Inventory Management System - Laravel 12
Built with ❤️ for inventory management

---

**Happy Coding!** 🚀
