# ⚡ Quick Start - POS API

## 🚀 Setup (5 menit)

```bash
# 1. Install dependencies
composer install

# 2. Setup environment
copy .env.example .env
php artisan key:generate

# 3. Configure database di .env
# DB_DATABASE=laravel_telin
# DB_USERNAME=root
# DB_PASSWORD=

# 4. Migrate & seed
php artisan migrate:fresh --seed

# 5. Start server
php artisan serve
```

## 🔑 Demo Login

```bash
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@pos.com","password":"password"}'
```

**Simpan token dari response!**

## 📝 Test Endpoints

### 🌐 Swagger UI (Easy Way)
```
http://localhost:8000/api/documentation
```
- Interactive documentation
- Test endpoints directly
- No terminal needed
- See [SWAGGER_GUIDE.md](SWAGGER_GUIDE.md) for details

### 💻 cURL (Command Line)

#### Get Products
```bash
curl http://localhost:8000/api/products \
  -H "Authorization: Bearer YOUR_TOKEN"
```

### Create Transaction
```bash
curl -X POST http://localhost:8000/api/transactions \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "customer_name": "Jane Doe",
    "items": [{"product_id": 1, "quantity": 2}],
    "payment_method": "cash",
    "paid_amount": 100000
  }'
```

## 📚 Full Documentation

- **[README.md](README.md)** - Overview & features
- **[API_SUMMARY.md](API_SUMMARY.md)** - Complete summary
- **[API_DOCUMENTATION.md](API_DOCUMENTATION.md)** - API reference
- **[API_EXAMPLES.md](API_EXAMPLES.md)** - Request/response examples
- **[TESTING_GUIDE.md](TESTING_GUIDE.md)** - Testing commands
- **[SECURITY_CHECKLIST.md](SECURITY_CHECKLIST.md)** - Security guide

## 🎯 Key Features

✅ Authentication (Register, Login, Logout)
✅ Products (CRUD, Search, Barcode)
✅ Categories (CRUD)
✅ Transactions (Create, Cancel, Report)
✅ Stock Management
✅ Rate Limiting
✅ Security

## 📊 Demo Data

- **Users**: admin@pos.com, cashier@pos.com (password: password)
- **Categories**: 5 categories
- **Products**: 37 products

## 🔐 Security Features

- Token authentication (Laravel Sanctum)
- **Argon2id password hashing** (enterprise-grade)
- Rate limiting (5-60 req/min)
- Password hashing
- Input validation
- SQL injection protection

## 🛠️ Commands

```bash
# View routes
php artisan route:list --path=api

# Check database
php artisan db:show

# Run tinker
php artisan tinker --execute "App\Models\Product::count()"

# Format code
vendor/bin/pint
```

## 📱 25 Endpoints

- **Auth** (7): register, login, logout, me, tokens
- **Products** (7): CRUD, low-stock, search-barcode
- **Categories** (5): CRUD
- **Transactions** (5): CRUD (limited), cancel, report
- **User** (1): current user info

## ⚡ Quick Tips

1. Always include `Authorization: Bearer {token}` header
2. Token expires based on config (default: no expiration)
3. Use `?per_page=10` for pagination
4. Search: `?search=keyword`
5. Filter: `?category_id=1&is_active=true`

## 🎓 Next Steps

1. ✅ Test all endpoints (see TESTING_GUIDE.md)
2. ✅ Integrate with frontend
3. ✅ Add automated tests
4. ✅ Deploy to production (see SECURITY_CHECKLIST.md)

---

**Ready in 5 minutes! 🚀**
