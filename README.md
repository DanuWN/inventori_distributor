# Laravel Inventory Management System

A comprehensive inventory management application built with Laravel 12, featuring complete CRUD operations, database relationships, authentication, and soft deletes.

## Features

✅ **Complete CRUD Operations**
- Categories: Create, Read, Update, Delete, Restore (with SoftDeletes)
- Products: Create, Read, Update, Delete, Restore (with SoftDeletes)
- Suppliers: Create, Read, Update, Delete
- Dashboard with statistics and analytics

✅ **Database Relationships**
- One-to-Many: Categories → Products
- Many-to-Many: Products ↔ Suppliers (with unit_cost pivot field)
- Foreign key constraints with cascade delete

✅ **Authentication & Security**
- User registration and login
- Session management
- Protected routes with auth middleware
- CSRF protection
- Password encryption with bcrypt

✅ **Form Validation**
- Server-side validation for all inputs
- Unique constraint validation
- Business rule enforcement
- User-friendly error messages

✅ **Soft Deletes**
- Data preservation with SoftDeletes on categories and products
- Easy restoration of deleted items
- Maintains data integrity

✅ **User Interface**
- Responsive design with embedded CSS styling
- Paginated list views
- Form validation feedback
- Status badges for product stock levels
- Dashboard with quick statistics

## Quick Start

### Prerequisites
- PHP 8.2 or higher
- Composer
- Node.js 16+ (for frontend assets)
- MySQL or SQLite

### Installation

1. **Clone the repository**
   ```bash
   cd c:\laragon\www\inventory-management
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install frontend dependencies**
   ```bash
   npm install
   ```

4. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Database configuration**
   - Edit `.env` file and configure your database connection
   - Default uses SQLite (database.sqlite in database/ folder)

6. **Run migrations**
   ```bash
   php artisan migrate
   ```

7. **Seed sample data**
   ```bash
   php artisan db:seed
   ```

### Running the Application

**Development mode:**
```bash
php artisan serve
npm run dev
```

Access the application at `http://localhost:8000`

**Default Credentials:**
- Email: `admin@inventory.com`
- Password: `password`

## Documentation

For detailed information, refer to the following documentation files:

- **[DOCUMENTATION.md](./DOCUMENTATION.md)** - Complete user guide, features, database structure, and API routes
- **[IMPLEMENTATION_SUMMARY.md](./IMPLEMENTATION_SUMMARY.md)** - Technical implementation details and architecture
- **[TESTING_GUIDE.md](./TESTING_GUIDE.md)** - Comprehensive test cases and validation procedures

## Project Structure

```
inventory-management/
├── app/
│   ├── Http/
│   │   └── Controllers/          # Request handlers
│   │       ├── AuthController.php
│   │       ├── CategoryController.php
│   │       ├── ProductController.php
│   │       └── SupplierController.php
│   ├── Http/Requests/            # Form validation
│   │   ├── StoreCategoryRequest.php
│   │   ├── UpdateCategoryRequest.php
│   │   ├── StoreProductRequest.php
│   │   ├── UpdateProductRequest.php
│   │   ├── StoreSupplierRequest.php
│   │   └── UpdateSupplierRequest.php
│   └── Models/                   # Eloquent models
│       ├── User.php
│       ├── Category.php
│       ├── Product.php
│       └── Supplier.php
├── database/
│   ├── migrations/               # Database schema
│   └── seeders/                  # Sample data
│       ├── CategorySeeder.php
│       ├── ProductSeeder.php
│       ├── SupplierSeeder.php
│       └── DatabaseSeeder.php
├── resources/
│   └── views/                    # Blade templates
│       ├── layouts/
│       │   └── app.blade.php    # Master layout
│       ├── auth/                # Authentication views
│       ├── categories/          # Category CRUD views
│       ├── products/            # Product CRUD views
│       ├── suppliers/           # Supplier CRUD views
│       └── dashboard.blade.php  # Dashboard
├── routes/
│   └── web.php                  # Route definitions
└── DOCUMENTATION.md             # Complete documentation
```

## Database Schema

### Tables
- **users**: User accounts and authentication
- **categories**: Product categories (with SoftDeletes)
- **products**: Inventory items (with SoftDeletes)
- **suppliers**: Supplier information
- **product_supplier**: Many-to-Many relationship with unit_cost

## API Routes

### Authentication
- `GET/POST /login` - User login
- `GET/POST /register` - User registration
- `POST /logout` - User logout

### Categories (Protected Routes)
- `GET /categories` - List all categories
- `GET /categories/create` - Show create form
- `POST /categories` - Store new category
- `GET /categories/{id}` - Show category details
- `GET /categories/{id}/edit` - Show edit form
- `PUT /categories/{id}` - Update category
- `DELETE /categories/{id}` - Delete category (soft delete)
- `POST /categories/{id}/restore` - Restore deleted category

### Products (Protected Routes)
- `GET /products` - List all products
- `GET /products/create` - Show create form
- `POST /products` - Store new product
- `GET /products/{id}` - Show product details
- `GET /products/{id}/edit` - Show edit form
- `PUT /products/{id}` - Update product
- `DELETE /products/{id}` - Delete product (soft delete)
- `POST /products/{id}/restore` - Restore deleted product

### Suppliers (Protected Routes)
- `GET /suppliers` - List all suppliers
- `GET /suppliers/create` - Show create form
- `POST /suppliers` - Store new supplier
- `GET /suppliers/{id}` - Show supplier details
- `GET /suppliers/{id}/edit` - Show edit form
- `PUT /suppliers/{id}` - Update supplier
- `DELETE /suppliers/{id}` - Delete supplier

## Technology Stack

- **Backend**: Laravel 12
- **ORM**: Eloquent
- **Templating**: Blade
- **Database**: MySQL/SQLite
- **Frontend**: HTML5, CSS3, JavaScript
- **Authentication**: Laravel's built-in authentication

## Sample Data

The application comes with pre-seeded sample data:
- **5 Categories**: Elektronik, Peralatan Kantor, Furniture, Alat Tulis, Pakaian
- **4 Suppliers**: With complete contact information
- **8 Products**: With categories and supplier relationships
- **1 Admin User**: admin@inventory.com / password

## Testing

Run the comprehensive test suite following the guide in `TESTING_GUIDE.md`:
- 50+ test cases covering all features
- Authentication tests
- CRUD operation validation
- Relationship testing
- Form validation tests
- Security tests
- UI/UX verification

## Security Features

- CSRF token protection on all forms
- Password encryption with bcrypt
- SQL injection prevention via Eloquent ORM
- Soft deletes for data preservation
- Authentication middleware on protected routes
- Server-side form validation
- Secure session management

## License

This project is open-sourced software licensed under the MIT license.
