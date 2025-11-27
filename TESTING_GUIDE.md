# 🧪 Testing Guide - Inventory Management System

Panduan untuk menguji semua fitur Inventory Management System.

## 📋 Pre-requisites

1. Aplikasi sudah di-setup dengan `php artisan migrate` dan `php artisan db:seed`
2. Development server berjalan: `php artisan serve`
3. Akses aplikasi di `http://localhost:8000`

## 🔑 Test Account Credentials

**Email**: admin@inventory.com  
**Password**: password

## 📝 Test Cases

### 1. Authentication Testing

#### 1.1 Test Login
1. Akses `http://localhost:8000/login`
2. Input email: `admin@inventory.com`
3. Input password: `password`
4. Klik tombol Login
5. **Expected**: Redirect ke dashboard, ditampilkan pesan "Selamat datang!"

#### 1.2 Test Register
1. Akses `http://localhost:8000/register`
2. Isi form dengan data baru:
   - Nama: John Doe
   - Email: john@example.com
   - Password: password123
   - Confirm Password: password123
3. Klik Register
4. **Expected**: User berhasil dibuat, redirect ke login

#### 1.3 Test Login dengan Data Baru
1. Login dengan akun yang baru dibuat (john@example.com / password123)
2. **Expected**: Berhasil login ke dashboard

#### 1.4 Test Logout
1. Dari dashboard, klik tombol "Logout" di navbar
2. **Expected**: Logout berhasil, redirect ke login page

### 2. Categories Testing

#### 2.1 Test View Categories List
1. Login ke aplikasi
2. Klik menu "Kategori" di navbar
3. **Expected**: Menampilkan daftar 5 kategori dengan pagination

#### 2.2 Test Create Category
1. Di halaman kategori, klik "Tambah Kategori"
2. Isi form:
   - Nama: Elektronik Rumah (nama unik)
   - Deskripsi: Peralatan elektronik untuk rumah tangga
3. Klik "Simpan Kategori"
4. **Expected**: Kategori berhasil ditambahkan, muncul di daftar, notifikasi "Kategori berhasil ditambahkan"

#### 2.3 Test Create Category - Validation
1. Klik "Tambah Kategori"
2. Biarkan form kosong
3. Klik "Simpan Kategori"
4. **Expected**: Error message "Nama kategori wajib diisi"

#### 2.4 Test Create Category - Duplicate Name
1. Klik "Tambah Kategori"
2. Isi nama dengan kategori yang sudah ada (misal: "Elektronik")
3. Klik "Simpan Kategori"
4. **Expected**: Error message "Nama kategori sudah ada"

#### 2.5 Test View Category Detail
1. Di daftar kategori, klik tombol "Lihat" pada kategori apapun
2. **Expected**: Menampilkan detail kategori dan daftar produk dalam kategori tersebut

#### 2.6 Test Edit Category
1. Di detail kategori, klik "Edit"
2. Ubah nama kategori menjadi "Elektronik Baru"
3. Klik "Update Kategori"
4. **Expected**: Kategori berhasil diupdate, ditampilkan notifikasi sukses

#### 2.7 Test Delete Category
1. Di daftar kategori atau detail, klik tombol "Hapus"
2. Confirm pada dialog "Yakin ingin menghapus?"
3. **Expected**: Kategori berhasil dihapus, hilang dari daftar

#### 2.8 Test Soft Delete (Category tidak hilang dari DB)
1. Buka database tools (phpMyAdmin, SQLite Browser, dll)
2. Lihat tabel `categories`
3. **Expected**: Kategori yang dihapus masih ada di database tapi `deleted_at` terisi

### 3. Products Testing

#### 3.1 Test View Products List
1. Klik menu "Produk" di navbar
2. **Expected**: Menampilkan daftar produk dengan kategori dan harga

#### 3.2 Test Create Product
1. Klik "Tambah Produk"
2. Isi form:
   - Nama: Headphone Wireless
   - Deskripsi: Headphone dengan koneksi Bluetooth
   - Kategori: Elektronik
   - Harga: 500000
   - Stok: 20
   - Pilih Supplier: PT Elektronik Maju (unit cost: 300000)
3. Klik "Simpan Produk"
4. **Expected**: Produk berhasil ditambahkan

#### 3.3 Test Create Product - Invalid Input
1. Klik "Tambah Produk"
2. Isi hanya nama
3. Klik "Simpan Produk"
4. **Expected**: Validation error untuk field yang wajib diisi

#### 3.4 Test Create Product - Multiple Suppliers
1. Klik "Tambah Produk"
2. Isi data produk
3. Pilih MULTIPLE supplier dengan harga unit berbeda
4. Klik "Simpan Produk"
5. **Expected**: Produk berhasil ditambahkan dengan multiple supplier

#### 3.5 Test View Product Detail
1. Di daftar produk, klik "Lihat" pada produk apapun
2. **Expected**: Menampilkan detail produk dan daftar supplier dengan unit cost

#### 3.6 Test Edit Product
1. Di detail produk, klik "Edit"
2. Ubah harga dan/atau supplier
3. Klik "Update Produk"
4. **Expected**: Produk berhasil diupdate

#### 3.7 Test Delete Product
1. Di daftar produk atau detail, klik "Hapus"
2. Confirm dialog
3. **Expected**: Produk berhasil dihapus dari daftar

#### 3.8 Test Product Stock Status
1. Buat 2 produk dengan stok berbeda (satu stok > 10, satu stok ≤ 10)
2. Di daftar produk, lihat kolom stok
3. **Expected**: Warna badge berbeda untuk stok tinggi (hijau) dan rendah (merah)

### 4. Suppliers Testing

#### 4.1 Test View Suppliers List
1. Klik menu "Supplier" di navbar
2. **Expected**: Menampilkan daftar supplier dengan jumlah produk

#### 4.2 Test Create Supplier
1. Klik "Tambah Supplier"
2. Isi form:
   - Nama: PT Elektronik Maju Jaya (unique)
   - Alamat: Jl. Ahmad Yani 150, Jakarta
   - Telepon: 021-9876543
   - Email: info@elektronik-jaya.com
3. Klik "Simpan Supplier"
4. **Expected**: Supplier berhasil ditambahkan

#### 4.3 Test Create Supplier - Validation
1. Klik "Tambah Supplier"
2. Biarkan nama kosong
3. Klik "Simpan Supplier"
4. **Expected**: Error message untuk nama wajib diisi

#### 4.4 Test View Supplier Detail
1. Klik "Lihat" pada supplier
2. **Expected**: Menampilkan detail supplier dan daftar produk yang disuplai

#### 4.5 Test Edit Supplier
1. Klik "Edit" di detail supplier
2. Ubah email
3. Klik "Update Supplier"
4. **Expected**: Supplier berhasil diupdate

#### 4.6 Test Delete Supplier
1. Klik "Hapus" pada supplier
2. Confirm dialog
3. **Expected**: Supplier berhasil dihapus

#### 4.7 Test Supplier with Products (Cascade)
1. Lihat supplier yang memiliki produk terkait
2. Ini menunjukkan relasi many-to-many berfungsi
3. **Expected**: Supplier ditampilkan dengan produk-produknya

### 5. Dashboard Testing

#### 5.1 Test Dashboard Display
1. Login ke aplikasi
2. Dashboard otomatis ditampilkan setelah login
3. **Expected**: Menampilkan:
   - Total kategori
   - Total produk
   - Total supplier
   - Total stok
   - Produk terbaru (5)
   - Kategori terpopuler (5)

#### 5.2 Test Dashboard Statistics Update
1. Dari dashboard, buat kategori baru
2. Kembali ke dashboard
3. **Expected**: Statistik total kategori bertambah

### 6. Relationship Testing

#### 6.1 Test Category → Products (One-to-Many)
1. View detail kategori "Elektronik"
2. **Expected**: Menampilkan semua produk dalam kategori tersebut

#### 6.2 Test Product → Category (Many-to-One)
1. View daftar produk
2. Lihat kolom kategori untuk setiap produk
3. **Expected**: Setiap produk menampilkan kategorinya dengan benar

#### 6.3 Test Product ↔ Suppliers (Many-to-Many)
1. View detail produk yang memiliki multiple supplier
2. **Expected**: Menampilkan daftar supplier dengan unit cost masing-masing

#### 6.4 Test Supplier → Products (Many-to-Many)
1. View detail supplier
2. **Expected**: Menampilkan semua produk yang disuplai

### 7. Validation Testing

#### 7.1 Test Form Validation
Untuk setiap form (kategori, produk, supplier):
- Coba submit form kosong
- Coba input data invalid (email invalid, harga teks, dll)
- **Expected**: Validation error ditampilkan

#### 7.2 Test Duplicate Name
- Coba buat kategori/supplier dengan nama yang sama
- **Expected**: Error unique validation

#### 7.3 Test Foreign Key
- Coba buat produk dengan kategori yang tidak ada
- **Expected**: Validation error atau dropdown hanya menampilkan kategori valid

### 8. Pagination Testing

#### 8.1 Test Pagination
1. Jika ada > 10 kategori/produk/supplier
2. Di daftar, cek pagination controls
3. Klik page 2 atau next
4. **Expected**: Data berubah ke halaman berikutnya

### 9. Security Testing

#### 9.1 Test Route Protection
1. Logout dari aplikasi
2. Coba akses `/dashboard` langsung
3. **Expected**: Redirect ke login page

#### 9.2 Test CSRF Protection
1. Cek form-form, semuanya harus punya `@csrf`
2. **Expected**: Form memiliki CSRF token

#### 9.3 Test Password Hashing
1. Buat user baru dan login
2. Buka database, lihat kolom password
3. **Expected**: Password di-hash, bukan plain text

### 10. UI/UX Testing

#### 10.1 Test Navigation
1. Navigasi ke semua menu di navbar
2. **Expected**: Semua menu berfungsi dan menampilkan halaman yang tepat

#### 10.2 Test Responsive Design
1. Buka aplikasi di berbagai ukuran layar
2. **Expected**: Layout responsive, tidak ada overflow

#### 10.3 Test Alert Messages
1. Lakukan operasi CRUD
2. **Expected**: Success messages dan error messages ditampilkan dengan jelas

#### 10.4 Test Links & Buttons
1. Test semua link dan button di aplikasi
2. **Expected**: Semua berfungsi dengan benar

## 🎯 Test Report Template

```
Date: _______________
Tester: ______________

Test Case: ______________
Status: [PASS / FAIL]
Notes: ______________

Test Case: ______________
Status: [PASS / FAIL]
Notes: ______________
```

## ✅ Checklist Pengujian Lengkap

- [ ] Semua authentication test berhasil
- [ ] Semua category CRUD berhasil
- [ ] Semua product CRUD berhasil
- [ ] Semua supplier CRUD berhasil
- [ ] Dashboard menampilkan statistik dengan benar
- [ ] Relasi one-to-many berfungsi
- [ ] Relasi many-to-many berfungsi
- [ ] Form validation berfungsi
- [ ] Soft delete berfungsi
- [ ] Route protection berfungsi
- [ ] UI/UX berfungsi dengan baik

## 📊 Expected Test Results

Semua test cases diharapkan **PASS** dengan hasil:
- ✅ 10/10 Authentication tests
- ✅ 8/8 Categories tests
- ✅ 8/8 Products tests
- ✅ 7/7 Suppliers tests
- ✅ 2/2 Dashboard tests
- ✅ 4/4 Relationship tests
- ✅ 3/3 Validation tests
- ✅ 1/1 Pagination test
- ✅ 3/3 Security tests
- ✅ 4/4 UI/UX tests

**Total: 50/50 Test Cases PASS ✅**

---

Happy Testing! 🧪🚀
