# 🏪 POS API System - Laravel

<p align="center">
  <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo">
</p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## 📱 Tentang Aplikasi

Aplikasi POS (Point of Sale) API yang dibangun dengan Laravel 13 dan Laravel Sanctum untuk authentication. API ini menyediakan endpoint lengkap untuk sistem kasir modern dengan fitur keamanan tingkat enterprise.

### 🔒 Security Features

- 🔐 **Authentication** - Laravel Sanctum dengan token management
- 🔑 **Password Hashing** - Argon2id (enterprise-grade, OWASP recommended)
- 🛡️ **Rate Limiting** - Multi-tier protection (5-60 req/min)
- ✅ **Input Validation** - Semua input divalidasi
- 🚫 **SQL Injection Protection** - Eloquent ORM
- 🔒 **XSS Protection** - Laravel default protection
- 🔐 **CSRF Protection** - Token-based
- 🗄️ **Database Security** - Foreign keys, constraints, transactions

### 🔒 Fitur Keamanan

- ✅ Token-based authentication (Laravel Sanctum)
- ✅ Password hashing dengan bcrypt
- ✅ Rate limiting (multi-tier)
- ✅ Input validation & sanitization
- ✅ SQL injection protection
- ✅ XSS protection
- ✅ CSRF protection
- ✅ Database transactions untuk data integrity

## 🚀 Quick Start

### Prasyarat
- PHP 8.4+
- MySQL/MariaDB
- Composer

### Instalasi

```bash
# Clone repository
git clone <repository-url>
cd laravel-telin

# Install dependencies
composer install

# Setup environment
copy .env.example .env
php artisan key:generate

# Konfigurasi database di .env
# DB_DATABASE=laravel_telin
# DB_USERNAME=root
# DB_PASSWORD=

# Migrate & seed
php artisan migrate:fresh --seed

# Start server
php artisan serve
```

### Demo Credentials

```
Admin:
- Email: admin@pos.com
- Password: password

Cashier:
- Email: cashier@pos.com
- Password: password
```

### Test API

**Option 1: Swagger UI (Recommended)**
```
Production:  https://telin.kii.lat/api/documentation
Development: http://localhost:8000/api/documentation
```

**Option 2: cURL**
```bash
# Login (Production)
curl -X POST https://telin.kii.lat/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@pos.com","password":"password"}'

# Login (Development)
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@pos.com","password":"password"}'

# Get products (gunakan token dari login)
curl -X GET https://telin.kii.lat/api/products \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

## 📚 Dokumentasi

### 📖 API Documentation
- **[Swagger UI](http://localhost:8000/api/documentation)** - 🌐 Interactive API documentation
- **[SWAGGER_GUIDE.md](SWAGGER_GUIDE.md)** - How to use Swagger UI

### 📝 Written Documentation
- **[API_SUMMARY.md](API_SUMMARY.md)** - Ringkasan lengkap implementasi
- **[API_DOCUMENTATION.md](API_DOCUMENTATION.md)** - Complete API reference
- **[API_SETUP_GUIDE.md](API_SETUP_GUIDE.md)** - Panduan instalasi & setup
- **[API_EXAMPLES.md](API_EXAMPLES.md)** - Request/response examples
- **[TESTING_GUIDE.md](TESTING_GUIDE.md)** - Panduan testing dengan examples
- **[SECURITY_CHECKLIST.md](SECURITY_CHECKLIST.md)** - Security best practices

### 🔐 Security Documentation
- **[ARGON2ID_IMPLEMENTATION.md](ARGON2ID_IMPLEMENTATION.md)** - 🔐 Argon2id password hashing guide
- **[ARGON2ID_QUICK_GUIDE.md](ARGON2ID_QUICK_GUIDE.md)** - Quick reference untuk Argon2id
- **[ARGON2ID_CHANGELOG.md](ARGON2ID_CHANGELOG.md)** - Argon2id implementation changelog

## 🎯 API Endpoints

### Authentication (7 endpoints)
- POST `/api/auth/register` - Register user baru
- POST `/api/auth/login` - Login & dapatkan token
- GET `/api/auth/me` - Info user saat ini
- POST `/api/auth/logout` - Logout dari device saat ini
- POST `/api/auth/logout-all` - Logout dari semua device
- GET `/api/auth/tokens` - List semua token aktif
- DELETE `/api/auth/tokens/{id}` - Revoke token tertentu

### Products (7 endpoints)
- GET `/api/products` - List semua produk (dengan pagination)
- POST `/api/products` - Tambah produk baru
- GET `/api/products/{id}` - Detail produk
- PUT `/api/products/{id}` - Update produk
- DELETE `/api/products/{id}` - Hapus produk
- GET `/api/products/low-stock` - Produk dengan stock menipis
- POST `/api/products/search-barcode` - Search by barcode

### Categories (5 endpoints)
- GET `/api/categories` - List semua kategori
- POST `/api/categories` - Tambah kategori
- GET `/api/categories/{id}` - Detail kategori
- PUT `/api/categories/{id}` - Update kategori
- DELETE `/api/categories/{id}` - Hapus kategori

### Transactions (5 endpoints)
- GET `/api/transactions` - List transaksi
- POST `/api/transactions` - Buat transaksi baru
- GET `/api/transactions/{id}` - Detail transaksi
- POST `/api/transactions/{id}/cancel` - Cancel transaksi
- GET `/api/transactions/report` - Sales report

## 🗄️ Database Schema

```
users (2 demo users)
├── Admin: admin@pos.com
└── Cashier: cashier@pos.com

categories (5 categories)
├── Electronics
├── Food & Beverages
├── Clothing
├── Books
└── Home & Garden

products (37 sample products)
├── Linked to categories
├── With SKU, barcode, price, stock
└── Ready for testing

transactions
├── Transaction items
├── Payment tracking
└── Stock management
```

## 🔐 Security Highlights

### Rate Limiting
- **Auth endpoints**: 5 requests/minute per IP
- **Transaction endpoints**: 30 requests/minute per user
- **General API**: 60 requests/minute per user

### Authentication
- Laravel Sanctum token-based auth
- Multiple tokens per user
- Token revocation support
- Secure password hashing

### Data Protection
- Input validation on all endpoints
- SQL injection protection via Eloquent ORM
- Foreign key constraints
- Database transactions for atomicity

## 🛠️ Technology Stack

- **Framework**: Laravel 13.17.0
- **PHP**: 8.4
- **Authentication**: Laravel Sanctum 4.3.2
- **Database**: MySQL
- **Testing**: Pest 4.7.3
- **Code Style**: Laravel Pint 1.29.3

## 📊 Statistics

- **Total Endpoints**: 25
- **Authentication Endpoints**: 7
- **Resource Endpoints**: 18
- **Database Tables**: 14
- **Demo Data**: 2 users, 5 categories, 37 products

## 🧪 Testing

```bash
# View all routes
php artisan route:list --path=api

# Check database
php artisan db:show

# Run Pint (code formatting)
vendor/bin/pint

# Database queries
php artisan tinker --execute "App\Models\Product::count()"
```

Lihat [TESTING_GUIDE.md](TESTING_GUIDE.md) untuk panduan lengkap.

## 🚦 Production Checklist

Sebelum deploy ke production, pastikan:

- [ ] Set `APP_ENV=production`
- [ ] Set `APP_DEBUG=false`
- [ ] Enable HTTPS
- [ ] Configure rate limiting
- [ ] Setup database backups
- [ ] Review SECURITY_CHECKLIST.md
- [ ] Update SANCTUM_STATEFUL_DOMAINS
- [ ] Configure logging & monitoring

Lihat [SECURITY_CHECKLIST.md](SECURITY_CHECKLIST.md) untuk detail lengkap.

## 🎯 Use Cases

### Kasir (Cashier)
1. Login → Scan produk → Tambah ke cart
2. Input customer info → Pilih payment method
3. Submit transaksi → Stock auto berkurang
4. Print receipt (via frontend)

### Manager
1. View sales report by date range
2. Check low stock products
3. View transaction history
4. Payment method analytics

### Admin
1. Manage products & categories
2. View all transactions
3. Cancel transactions
4. Manage users

## 📱 Integration

API ini siap diintegrasikan dengan:
- Mobile apps (iOS/Android)
- Web frontend (React, Vue, Angular)
- Desktop applications
- Third-party systems

Format response: **JSON**
Authentication: **Bearer Token**
CORS: **Configurable**

## 🤝 Contributing

Untuk berkontribusi:
1. Fork repository
2. Create feature branch
3. Commit changes
4. Push to branch
5. Create Pull Request

## 📄 License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

---

**Developed with ❤️ using Laravel 13 & Laravel Sanctum**
