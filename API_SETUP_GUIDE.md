# Panduan Setup dan Penggunaan API POS

## 🔐 Fitur Keamanan

API ini telah dilengkapi dengan berbagai fitur keamanan:

1. **Laravel Sanctum Authentication**
   - Token-based authentication untuk API
   - Setiap user dapat memiliki multiple tokens
   - Token dapat di-revoke secara individual atau semua sekaligus

2. **Rate Limiting**
   - Auth endpoints: 5 requests/minute per IP (mencegah brute force)
   - Transaction endpoints: 30 requests/minute per user
   - General API: 60 requests/minute per user

### 3. Password Security
   - Password di-hash menggunakan **Argon2id** (modern & paling aman)
   - Argon2id: Winner of Password Hashing Competition 2015
   - Memory-hard algorithm (resistant to GPU/ASIC attacks)
   - Configurable memory, threads, and time cost
   - Minimum 8 karakter
   - Validasi password confirmation

4. **Input Validation**
   - Semua input divalidasi untuk mencegah SQL injection
   - CSRF protection
   - XSS protection

5. **Database Security**
   - Foreign key constraints
   - Cascade delete untuk data integrity
   - Transaction support untuk operasi kompleks

## 📋 Prasyarat

- PHP 8.4+
- MySQL/MariaDB
- Composer
- Laravel 13

## 🚀 Instalasi

### 1. Clone Repository (jika dari Git)
```bash
git clone <repository-url>
cd laravel-telin
```

### 2. Install Dependencies
```bash
composer install
```

### 3. Setup Environment
```bash
copy .env.example .env
php artisan key:generate
```

### 4. Konfigurasi Database
Edit file `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_telin
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Jalankan Migration dan Seeder
```bash
php artisan migrate:fresh --seed
```

Ini akan membuat:
- 2 user demo (admin@pos.com dan cashier@pos.com, password: "password")
- 5 kategori produk
- 35-50 produk sample

### 6. Jalankan Server
```bash
php artisan serve
```

API akan berjalan di: `http://localhost:8000`

## 🔑 Cara Menggunakan API

### 1. Register User Baru
```bash
curl -X POST http://localhost:8000/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123"
  }'
```

Response akan berisi token yang harus disimpan:
```json
{
  "token": "1|xxxxxxxxxxxxxx",
  "token_type": "Bearer"
}
```

### 2. Login (Alternatif dari Register)
```bash
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "admin@pos.com",
    "password": "password"
  }'
```

### 3. Menggunakan Token untuk Request
Semua request selanjutnya harus menyertakan header Authorization:
```bash
curl -X GET http://localhost:8000/api/products \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

### 4. Contoh Create Transaction
```bash
curl -X POST http://localhost:8000/api/transactions \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -H "Content-Type: application/json" \
  -d '{
    "customer_name": "Jane Smith",
    "items": [
      {
        "product_id": 1,
        "quantity": 2,
        "discount": 0
      }
    ],
    "tax": 10000,
    "discount": 0,
    "payment_method": "cash",
    "paid_amount": 100000
  }'
```

## 📱 Testing dengan Postman

### Setup Postman
1. Buka Postman
2. Create New Collection: "POS API"
3. Add Environment dengan variables:
   - `base_url`: `http://localhost:8000/api`
   - `token`: (akan diisi otomatis setelah login)

### Contoh Request di Postman

#### 1. Register/Login
```
POST {{base_url}}/auth/login
Body (JSON):
{
  "email": "admin@pos.com",
  "password": "password"
}

Tests Script (untuk auto-save token):
pm.environment.set("token", pm.response.json().token);
```

#### 2. Get Products
```
GET {{base_url}}/products
Headers:
Authorization: Bearer {{token}}
```

#### 3. Create Transaction
```
POST {{base_url}}/transactions
Headers:
Authorization: Bearer {{token}}
Content-Type: application/json

Body:
{
  "customer_name": "Jane Smith",
  "items": [
    {
      "product_id": 1,
      "quantity": 2,
      "discount": 0
    }
  ],
  "payment_method": "cash",
  "paid_amount": 100000
}
```

## 🎯 Use Cases POS

### 1. Kasir Melakukan Transaksi
```
1. Login → Dapatkan token
2. Scan/Search product → GET /api/products/search-barcode
3. Tambahkan ke cart (di frontend)
4. Submit transaksi → POST /api/transactions
5. Cetak struk (di frontend)
```

### 2. Manager Melihat Laporan
```
1. Login sebagai manager
2. Lihat laporan penjualan → GET /api/transactions/report?date_from=2026-01-01&date_to=2026-01-31
3. Lihat produk yang stoknya menipis → GET /api/products/low-stock
```

### 3. Admin Mengelola Produk
```
1. Login sebagai admin
2. Lihat semua produk → GET /api/products
3. Tambah produk baru → POST /api/products
4. Update produk → PUT /api/products/{id}
```

## 🔒 Best Practices Keamanan

### Untuk Production:

1. **Gunakan HTTPS**
```env
APP_URL=https://yourdomain.com
```

2. **Simpan Token dengan Aman**
   - Jangan simpan di localStorage (rentan XSS)
   - Gunakan httpOnly cookies atau secure storage
   - Set expiration time untuk token

3. **Rate Limiting**
   - Rate limiting sudah dikonfigurasi
   - Bisa disesuaikan di `AppServiceProvider.php`

4. **Environment Variables**
   - Jangan commit file `.env`
   - Gunakan strong database password
   - Ganti APP_KEY di production

5. **Database Security**
   - Gunakan user database dengan privilege terbatas
   - Backup database secara rutin
   - Enable SSL/TLS untuk database connection

6. **API Security Headers**
   Edit `bootstrap/app.php` untuk menambahkan security headers

7. **Logging & Monitoring**
```bash
# Monitor log untuk aktivitas mencurigakan
php artisan pail
```

## 📊 Database Schema

### Users
- id, name, email, password, timestamps

### Categories
- id, name, description, is_active, timestamps

### Products
- id, category_id, name, sku, description, price, cost, stock, minimum_stock, barcode, image, is_active, timestamps

### Transactions
- id, transaction_number, user_id, customer_name, subtotal, tax, discount, total, payment_method, paid_amount, change_amount, status, notes, timestamps

### Transaction Items
- id, transaction_id, product_id, product_name, price, quantity, discount, subtotal, timestamps

### Personal Access Tokens (Sanctum)
- id, tokenable_type, tokenable_id, name, token, abilities, last_used_at, expires_at, timestamps

## 🛠️ Troubleshooting

### Token tidak bekerja
```bash
# Clear cache
php artisan config:clear
php artisan cache:clear
```

### Database error
```bash
# Reset database
php artisan migrate:fresh --seed
```

### Rate limit terlalu ketat untuk development
Edit `app/Providers/AppServiceProvider.php` dan ubah nilai limit

### CORS error (jika menggunakan frontend terpisah)
Install dan konfigurasi CORS:
```bash
# Sudah built-in di Laravel
# Edit config/cors.php jika perlu
```

## 📝 Testing Credentials

Setelah menjalankan seeder:

```
Admin:
Email: admin@pos.com
Password: password

Cashier:
Email: cashier@pos.com
Password: password
```

## 🔄 Token Management

### Logout dari device saat ini
```bash
POST /api/auth/logout
```

### Logout dari semua device
```bash
POST /api/auth/logout-all
```

### Lihat semua token aktif
```bash
GET /api/auth/tokens
```

### Hapus token spesifik
```bash
DELETE /api/auth/tokens/{tokenId}
```

## 📞 Support

Untuk dokumentasi lengkap, lihat file `API_DOCUMENTATION.md`

## 🚀 Production Deployment

### Checklist sebelum deploy:
- [ ] Set `APP_ENV=production`
- [ ] Set `APP_DEBUG=false`
- [ ] Gunakan HTTPS
- [ ] Konfigurasi rate limiting sesuai kebutuhan
- [ ] Setup backup database otomatis
- [ ] Enable logging
- [ ] Test semua endpoint
- [ ] Update SANCTUM_STATEFUL_DOMAINS
- [ ] Setup monitoring (Laravel Telescope/Horizon)
- [ ] Configure queue workers untuk better performance
