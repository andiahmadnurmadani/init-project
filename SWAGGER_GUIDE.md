# 📚 Swagger API Documentation Guide

## 🚀 Quick Access

Swagger UI dokumentasi API sudah aktif dan dapat diakses di:

### 🌐 Production URLs:
```
Main Documentation: https://telin.kii.lat/api/documentation
Alternative URL:    https://telin.kii.lat/docs
Homepage Redirect:  https://telin.kii.lat/ (auto redirect to docs)
```

### 💻 Development URLs:
```
Main Documentation: http://localhost:8000/api/documentation
Alternative URL:    http://localhost:8000/docs
Homepage Redirect:  http://localhost:8000/ (auto redirect to docs)
```

## 🎯 Fitur Swagger UI

### ✨ Interactive Features:
1. **Try It Out** - Test API endpoints langsung dari browser
2. **Authorization** - Input Bearer token untuk endpoint yang memerlukan auth
3. **Request/Response** - Lihat contoh request dan response
4. **Schema** - Lihat data models dan structure
5. **Download** - Download OpenAPI spec (JSON/YAML)

## 🔐 How to Use

### Step 1: Access Swagger UI
```
http://localhost:8000/api/documentation
```

### Step 2: Authenticate
1. Klik endpoint **POST /api/auth/login**
2. Klik "Try it out"
3. Masukkan credentials:
   ```json
   {
     "email": "admin@pos.com",
     "password": "password"
   }
   ```
4. Klik "Execute"
5. Copy token dari response

### Step 3: Authorize
1. Scroll ke atas, klik tombol **"Authorize"** (🔒)
2. Masukkan token dalam format: `Bearer YOUR_TOKEN`
   - Contoh: `Bearer 1|abcdef1234567890`
3. Klik "Authorize"
4. Klik "Close"

### Step 4: Test Endpoints
Sekarang semua protected endpoints bisa ditest:
1. Pilih endpoint yang ingin ditest
2. Klik "Try it out"
3. Isi parameters/request body
4. Klik "Execute"
5. Lihat response di bawah

## 📖 Documentation Structure

### Tags (Grouped Endpoints):
1. **Authentication** - 7 endpoints
   - Register, Login, Logout, Token Management

2. **Categories** - 5 endpoints
   - CRUD operations untuk categories

3. **Products** - 7 endpoints
   - CRUD, low-stock, barcode search

4. **Transactions** - 5 endpoints
   - Create, view, cancel, reporting

## 🎓 Examples

### Test Login
```
POST /api/auth/login
Body:
{
  "email": "admin@pos.com",
  "password": "password"
}
```

### Test Get Products
```
GET /api/products
Headers:
Authorization: Bearer {your_token}

Query Parameters:
- search: laptop
- per_page: 10
```

### Test Create Transaction
```
POST /api/transactions
Headers:
Authorization: Bearer {your_token}

Body:
{
  "customer_name": "Jane Doe",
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

## 📥 Download OpenAPI Spec

### YAML Format:
```
http://localhost:8000/docs/api-docs.yaml
```

### JSON Format:
```
http://localhost:8000/docs/api-docs.json
```

Direct file location:
```
storage/api-docs/api-docs.yaml
```

## 🔧 Configuration

### Config File:
```
config/l5-swagger.php
```

### Key Settings:
```php
'format_to_use_for_docs' => 'yaml',  // or 'json'
'routes' => [
    'api' => 'api/documentation',    // Swagger UI route
],
```

### Environment Variables:
```env
L5_SWAGGER_USE_ABSOLUTE_PATH=true
L5_FORMAT_TO_USE_FOR_DOCS=yaml
```

## 🛠️ Maintenance

### Regenerate Documentation
```bash
php artisan l5-swagger:generate
```

### Clear Route Cache
```bash
php artisan route:clear
php artisan cache:clear
```

### View Available Routes
```bash
php artisan route:list | findstr swagger
```

## 📱 Import to Other Tools

### Postman
1. Download OpenAPI spec: `http://localhost:8000/docs/api-docs.yaml`
2. Open Postman → Import → Upload file
3. Collection will be auto-generated

### Insomnia
1. Download OpenAPI spec
2. Open Insomnia → Import/Export → Import Data
3. Select OpenAPI spec file

### API Testing Tools
Compatible dengan:
- ✅ Postman
- ✅ Insomnia
- ✅ Thunder Client (VS Code)
- ✅ REST Client (VS Code)
- ✅ curl generator
- ✅ Any OpenAPI 3.0 compatible tool

## 🎨 Customization

### Update Documentation
Edit file: `storage/api-docs/api-docs.yaml`

After changes:
```bash
php artisan l5-swagger:generate
```

### Change UI Route
Edit `config/l5-swagger.php`:
```php
'routes' => [
    'api' => 'docs',  // Change to /docs instead of /api/documentation
],
```

### Add Security Definitions
Already configured in OpenAPI spec:
```yaml
components:
  securitySchemes:
    bearerAuth:
      type: http
      scheme: bearer
```

## 🔍 Troubleshooting

### Issue: Swagger UI not loading
```bash
# Clear cache
php artisan config:clear
php artisan route:clear
php artisan cache:clear

# Check routes
php artisan route:list | findstr swagger
```

### Issue: "No API definition provided"
```bash
# Check if file exists
dir storage\api-docs\api-docs.yaml

# Regenerate if needed
php artisan l5-swagger:generate
```

### Issue: Authorization not working
1. Make sure token format is: `Bearer {token}` (with space)
2. Click Authorize button first
3. Then test endpoints

## 📊 API Statistics

### Total Endpoints: 25
- **Public**: 2 (register, login)
- **Protected**: 23 (require authentication)

### By Category:
- Authentication: 7 endpoints
- Categories: 5 endpoints
- Products: 7 endpoints
- Transactions: 5 endpoints
- User info: 1 endpoint

### HTTP Methods:
- GET: 11 endpoints
- POST: 10 endpoints
- PUT: 2 endpoints
- DELETE: 2 endpoints

## 🎯 Best Practices

### For Development:
1. Always use Swagger UI untuk explore API
2. Test endpoints sebelum integrate ke frontend
3. Check response schemas untuk data structure
4. Use "Try it out" untuk quick testing

### For Production:
1. Consider protecting `/api/documentation` route
2. Add authentication middleware if needed
3. Update OpenAPI spec version saat ada changes
4. Keep documentation in sync dengan code

### For Team:
1. Share OpenAPI spec file dengan team
2. Use as contract between frontend & backend
3. Generate client SDKs from spec
4. Maintain up-to-date documentation

## 🔗 Additional Resources

### Official Documentation:
- [L5-Swagger GitHub](https://github.com/DarkaOnLine/L5-Swagger)
- [OpenAPI Specification](https://swagger.io/specification/)
- [Swagger UI](https://swagger.io/tools/swagger-ui/)

### Project Documentation:
- [API_DOCUMENTATION.md](API_DOCUMENTATION.md) - Detailed API docs
- [API_EXAMPLES.md](API_EXAMPLES.md) - Request/response examples
- [TESTING_GUIDE.md](TESTING_GUIDE.md) - Testing instructions

## 💡 Tips & Tricks

### Quick Test Flow:
1. Open Swagger UI
2. Test login → copy token
3. Click Authorize → paste token
4. Test any endpoint

### Generate Code Samples:
Swagger UI can generate code for:
- curl
- JavaScript (fetch, axios)
- Python (requests)
- PHP (Guzzle)
- And more...

### Export Collection:
Download OpenAPI spec and import to:
- Postman (auto-generate collection)
- Insomnia (full API structure)
- VS Code extensions

## 🎉 Quick Start Checklist

- [ ] Access: `http://localhost:8000/api/documentation`
- [ ] Login: POST /api/auth/login
- [ ] Copy token from response
- [ ] Click "Authorize" button
- [ ] Paste token: `Bearer YOUR_TOKEN`
- [ ] Test any endpoint
- [ ] Explore all available endpoints
- [ ] Download OpenAPI spec for your tools

---

## Summary

✅ **Swagger UI**: Active at `/api/documentation`  
✅ **Interactive**: Try endpoints directly  
✅ **Complete**: All 25 endpoints documented  
✅ **Schemas**: Full data models included  
✅ **Export**: OpenAPI 3.0 spec available  

**Happy API Testing! 🚀**

---

**Last Updated**: 2026-06-24  
**OpenAPI Version**: 3.0.3  
**Endpoints**: 25  
**Status**: ✅ Ready to Use
