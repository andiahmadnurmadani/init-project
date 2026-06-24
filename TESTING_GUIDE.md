# Testing Guide - POS API

## Quick Start Testing

### 1. Verifikasi Server Berjalan
```bash
php artisan serve
```

Buka browser: `http://localhost:8000`

### 2. Test dengan cURL

#### Register User Baru
```bash
curl -X POST http://localhost:8000/api/auth/register ^
  -H "Content-Type: application/json" ^
  -d "{\"name\":\"Test User\",\"email\":\"test@test.com\",\"password\":\"password123\",\"password_confirmation\":\"password123\"}"
```

#### Login dengan User Demo
```bash
curl -X POST http://localhost:8000/api/auth/login ^
  -H "Content-Type: application/json" ^
  -d "{\"email\":\"admin@pos.com\",\"password\":\"password\"}"
```

**Simpan token dari response!** Contoh response:
```json
{
  "message": "Login successful",
  "user": {
    "id": 1,
    "name": "Admin User",
    "email": "admin@pos.com"
  },
  "token": "1|aBcDeFgHiJkLmNoPqRsTuVwXyZ123456789",
  "token_type": "Bearer"
}
```

#### Get All Categories (dengan token)
```bash
curl -X GET http://localhost:8000/api/categories ^
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

#### Get All Products
```bash
curl -X GET http://localhost:8000/api/products ^
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

#### Get Products dengan Pagination
```bash
curl -X GET "http://localhost:8000/api/products?per_page=5" ^
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

#### Search Product
```bash
curl -X GET "http://localhost:8000/api/products?search=laptop" ^
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

#### Get Low Stock Products
```bash
curl -X GET http://localhost:8000/api/products/low-stock ^
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

#### Create Category
```bash
curl -X POST http://localhost:8000/api/categories ^
  -H "Authorization: Bearer YOUR_TOKEN_HERE" ^
  -H "Content-Type: application/json" ^
  -d "{\"name\":\"Toys\",\"description\":\"Toys and games\",\"is_active\":true}"
```

#### Create Product
```bash
curl -X POST http://localhost:8000/api/products ^
  -H "Authorization: Bearer YOUR_TOKEN_HERE" ^
  -H "Content-Type: application/json" ^
  -d "{\"category_id\":1,\"name\":\"iPhone 15 Pro\",\"sku\":\"IPH-15P-001\",\"price\":15000000,\"cost\":12000000,\"stock\":10,\"minimum_stock\":2,\"barcode\":\"1234567890123\"}"
```

#### Create Transaction
```bash
curl -X POST http://localhost:8000/api/transactions ^
  -H "Authorization: Bearer YOUR_TOKEN_HERE" ^
  -H "Content-Type: application/json" ^
  -d "{\"customer_name\":\"Jane Doe\",\"items\":[{\"product_id\":1,\"quantity\":2,\"discount\":0}],\"tax\":10000,\"discount\":5000,\"payment_method\":\"cash\",\"paid_amount\":100000}"
```

#### Get Transactions
```bash
curl -X GET http://localhost:8000/api/transactions ^
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

#### Get Transaction Detail
```bash
curl -X GET http://localhost:8000/api/transactions/1 ^
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

#### Get Sales Report
```bash
curl -X GET "http://localhost:8000/api/transactions/report?date_from=2026-01-01&date_to=2026-12-31" ^
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

#### Cancel Transaction
```bash
curl -X POST http://localhost:8000/api/transactions/1/cancel ^
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

#### Logout
```bash
curl -X POST http://localhost:8000/api/auth/logout ^
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

### 3. Test dengan PowerShell (Windows)

#### Login
```powershell
$body = @{
    email = "admin@pos.com"
    password = "password"
} | ConvertTo-Json

$response = Invoke-RestMethod -Uri "http://localhost:8000/api/auth/login" -Method Post -Body $body -ContentType "application/json"
$token = $response.token
Write-Host "Token: $token"
```

#### Get Products
```powershell
$headers = @{
    "Authorization" = "Bearer $token"
}

$products = Invoke-RestMethod -Uri "http://localhost:8000/api/products" -Method Get -Headers $headers
$products.data
```

#### Create Transaction
```powershell
$headers = @{
    "Authorization" = "Bearer $token"
    "Content-Type" = "application/json"
}

$body = @{
    customer_name = "Jane Doe"
    items = @(
        @{
            product_id = 1
            quantity = 2
            discount = 0
        }
    )
    tax = 10000
    discount = 0
    payment_method = "cash"
    paid_amount = 100000
} | ConvertTo-Json -Depth 10

$transaction = Invoke-RestMethod -Uri "http://localhost:8000/api/transactions" -Method Post -Body $body -Headers $headers
$transaction
```

## Test Rate Limiting

### Test Auth Rate Limit (5 req/min)
Jalankan command ini 6 kali dalam 1 menit untuk trigger rate limit:
```bash
curl -X POST http://localhost:8000/api/auth/login ^
  -H "Content-Type: application/json" ^
  -d "{\"email\":\"wrong@email.com\",\"password\":\"wrongpass\"}"
```

Request ke-6 akan mendapat response 429 (Too Many Requests).

### Test API Rate Limit (60 req/min)
Buat loop untuk test:
```bash
for /L %i in (1,1,70) do curl -X GET http://localhost:8000/api/products -H "Authorization: Bearer YOUR_TOKEN"
```

## Test Error Handling

### Test 401 Unauthorized (tanpa token)
```bash
curl -X GET http://localhost:8000/api/products
```

Response:
```json
{
  "message": "Unauthenticated."
}
```

### Test 422 Validation Error
```bash
curl -X POST http://localhost:8000/api/auth/register ^
  -H "Content-Type: application/json" ^
  -d "{\"name\":\"Test\"}"
```

Response:
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "email": ["The email field is required."],
    "password": ["The password field is required."]
  }
}
```

### Test 404 Not Found
```bash
curl -X GET http://localhost:8000/api/products/99999 ^
  -H "Authorization: Bearer YOUR_TOKEN"
```

### Test Insufficient Stock
```bash
curl -X POST http://localhost:8000/api/transactions ^
  -H "Authorization: Bearer YOUR_TOKEN" ^
  -H "Content-Type: application/json" ^
  -d "{\"items\":[{\"product_id\":1,\"quantity\":99999}],\"payment_method\":\"cash\",\"paid_amount\":100000}"
```

## Test Database Queries

### Cek data di database
```bash
php artisan tinker --execute "User::count()"
php artisan tinker --execute "App\Models\Product::count()"
php artisan tinker --execute "App\Models\Category::count()"
php artisan tinker --execute "App\Models\Transaction::count()"
```

### Lihat struktur database
```bash
php artisan db:show
php artisan db:table users
php artisan db:table products
php artisan db:table transactions
```

## Test dengan Artisan Commands

### Check routes
```bash
php artisan route:list --path=api
```

### Clear cache (jika ada masalah)
```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
```

### Monitor logs
```bash
php artisan pail
```

## Expected Test Results

### ✅ Success Scenarios

1. **Register**: Status 201, return user + token
2. **Login**: Status 200, return user + token
3. **Get Products**: Status 200, return paginated products
4. **Create Transaction**: Status 201, return transaction dengan transaction_number
5. **Cancel Transaction**: Status 200, stock produk kembali

### ❌ Error Scenarios

1. **Login dengan password salah**: Status 422
2. **Request tanpa token**: Status 401
3. **Create product tanpa nama**: Status 422
4. **Create transaction dengan stock tidak cukup**: Status 422
5. **Melebihi rate limit**: Status 429

## Database State After Tests

Setelah menjalankan semua test, cek:
```bash
php artisan tinker --execute "App\Models\Transaction::with('items')->latest()->first()"
```

## Performance Testing

### Test response time
```bash
# Windows
Measure-Command { Invoke-RestMethod -Uri "http://localhost:8000/api/products" -Method Get -Headers @{"Authorization"="Bearer YOUR_TOKEN"} }
```

Target response time:
- Auth endpoints: < 200ms
- GET endpoints: < 100ms
- POST endpoints: < 300ms
- Report endpoints: < 500ms

## Security Testing

### ✅ Harus gagal (secure):
1. Access endpoint tanpa token
2. Token invalid
3. SQL injection di search parameter
4. XSS di input fields
5. Melebihi rate limit

### ❌ Harus berhasil:
1. Valid token di header
2. Proper input validation
3. CORS headers untuk frontend

## Troubleshooting

### Issue: Token tidak bekerja
```bash
php artisan config:clear
php artisan cache:clear
```

### Issue: Database error
```bash
php artisan migrate:fresh --seed
```

### Issue: Route not found
```bash
php artisan route:clear
php artisan route:cache
```

### Issue: Too many connections
```bash
php artisan queue:restart
```

## Next Steps

1. ✅ Setup automated tests dengan Pest
2. ✅ Add API documentation dengan Scribe
3. ✅ Setup CI/CD pipeline
4. ✅ Add monitoring dengan Laravel Telescope
5. ✅ Implement caching untuk better performance

## User Credentials untuk Testing

```
Admin:
- Email: admin@pos.com
- Password: password

Cashier:
- Email: cashier@pos.com
- Password: password
```

## Quick Testing Checklist

- [ ] Server berjalan (php artisan serve)
- [ ] Database migrate dan seed berhasil
- [ ] Login berhasil dan dapat token
- [ ] GET products dengan token berhasil
- [ ] Create transaction berhasil
- [ ] Stock berkurang setelah transaction
- [ ] Cancel transaction mengembalikan stock
- [ ] Rate limiting bekerja
- [ ] Validation errors muncul dengan benar
- [ ] Unauthorized error muncul tanpa token
