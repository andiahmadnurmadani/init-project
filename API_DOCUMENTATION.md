# API Documentation - Aplikasi POS

## Overview
API ini menggunakan Laravel Sanctum untuk autentikasi berbasis token. Semua endpoint yang memerlukan autentikasi harus menyertakan header `Authorization: Bearer {token}`.

## Base URL
```
http://localhost/api
```

## Security Features
1. **Token Authentication**: Menggunakan Laravel Sanctum untuk API tokens
2. **Rate Limiting**: 
   - Auth endpoints: 5 requests/minute per IP
   - POS Transaction endpoints: 30 requests/minute per user
   - Other API endpoints: 60 requests/minute per user
3. **Password Hashing**: Menggunakan bcrypt untuk keamanan password
4. **HTTPS Ready**: Siap untuk deployment dengan HTTPS
5. **Input Validation**: Semua input divalidasi untuk mencegah serangan

## Authentication Endpoints

### Register User
```http
POST /api/auth/register
```

**Request Body:**
```json
{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "password_confirmation": "password123"
}
```

**Response (201):**
```json
{
  "message": "User registered successfully",
  "user": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "created_at": "2026-06-24T00:00:00.000000Z",
    "updated_at": "2026-06-24T00:00:00.000000Z"
  },
  "token": "1|laravel_sanctum_token_here",
  "token_type": "Bearer"
}
```

### Login
```http
POST /api/auth/login
```

**Request Body:**
```json
{
  "email": "john@example.com",
  "password": "password123"
}
```

**Response (200):**
```json
{
  "message": "Login successful",
  "user": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com"
  },
  "token": "2|laravel_sanctum_token_here",
  "token_type": "Bearer"
}
```

### Get Current User
```http
GET /api/auth/me
Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "user": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com"
  }
}
```

### Logout
```http
POST /api/auth/logout
Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "message": "Logged out successfully"
}
```

### Logout from All Devices
```http
POST /api/auth/logout-all
Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "message": "Logged out from all devices successfully"
}
```

### Get All Active Tokens
```http
GET /api/auth/tokens
Authorization: Bearer {token}
```

### Revoke Specific Token
```http
DELETE /api/auth/tokens/{tokenId}
Authorization: Bearer {token}
```

## Category Endpoints

### Get All Categories
```http
GET /api/categories
Authorization: Bearer {token}
```

**Query Parameters:**
- `is_active` (boolean, optional): Filter by active status

**Response (200):**
```json
{
  "categories": [
    {
      "id": 1,
      "name": "Electronics",
      "description": "Electronic devices",
      "is_active": true,
      "products_count": 5,
      "created_at": "2026-06-24T00:00:00.000000Z",
      "updated_at": "2026-06-24T00:00:00.000000Z"
    }
  ]
}
```

### Create Category
```http
POST /api/categories
Authorization: Bearer {token}
```

**Request Body:**
```json
{
  "name": "Electronics",
  "description": "Electronic devices",
  "is_active": true
}
```

### Get Single Category
```http
GET /api/categories/{id}
Authorization: Bearer {token}
```

### Update Category
```http
PUT /api/categories/{id}
Authorization: Bearer {token}
```

**Request Body:**
```json
{
  "name": "Updated Electronics",
  "description": "Updated description",
  "is_active": true
}
```

### Delete Category
```http
DELETE /api/categories/{id}
Authorization: Bearer {token}
```

## Product Endpoints

### Get All Products
```http
GET /api/products
Authorization: Bearer {token}
```

**Query Parameters:**
- `search` (string, optional): Search by name, SKU, or barcode
- `category_id` (integer, optional): Filter by category
- `is_active` (boolean, optional): Filter by active status
- `per_page` (integer, optional): Items per page (default: 15)

**Response (200):**
```json
{
  "data": [
    {
      "id": 1,
      "category_id": 1,
      "name": "Laptop Dell XPS 13",
      "sku": "DELL-XPS13-001",
      "description": "13-inch laptop",
      "price": "15000000.00",
      "cost": "12000000.00",
      "stock": 10,
      "minimum_stock": 2,
      "barcode": "1234567890123",
      "image": null,
      "is_active": true,
      "category": {
        "id": 1,
        "name": "Electronics"
      }
    }
  ],
  "links": {},
  "meta": {}
}
```

### Create Product
```http
POST /api/products
Authorization: Bearer {token}
```

**Request Body:**
```json
{
  "category_id": 1,
  "name": "Laptop Dell XPS 13",
  "sku": "DELL-XPS13-001",
  "description": "13-inch laptop",
  "price": 15000000,
  "cost": 12000000,
  "stock": 10,
  "minimum_stock": 2,
  "barcode": "1234567890123",
  "is_active": true
}
```

### Get Single Product
```http
GET /api/products/{id}
Authorization: Bearer {token}
```

### Update Product
```http
PUT /api/products/{id}
Authorization: Bearer {token}
```

### Delete Product
```http
DELETE /api/products/{id}
Authorization: Bearer {token}
```

### Get Low Stock Products
```http
GET /api/products/low-stock
Authorization: Bearer {token}
```

### Search Product by Barcode
```http
POST /api/products/search-barcode
Authorization: Bearer {token}
```

**Request Body:**
```json
{
  "barcode": "1234567890123"
}
```

## Transaction Endpoints

### Get All Transactions
```http
GET /api/transactions
Authorization: Bearer {token}
```

**Query Parameters:**
- `status` (string, optional): pending, completed, cancelled
- `payment_method` (string, optional): cash, card, qris, transfer
- `date_from` (date, optional): Filter from date
- `date_to` (date, optional): Filter to date
- `per_page` (integer, optional): Items per page (default: 15)

**Response (200):**
```json
{
  "data": [
    {
      "id": 1,
      "transaction_number": "TRX202606240001",
      "user_id": 1,
      "customer_name": "Jane Smith",
      "subtotal": "15000000.00",
      "tax": "1500000.00",
      "discount": "500000.00",
      "total": "16000000.00",
      "payment_method": "cash",
      "paid_amount": "20000000.00",
      "change_amount": "4000000.00",
      "status": "completed",
      "notes": null,
      "user": {
        "id": 1,
        "name": "John Doe"
      },
      "items": [
        {
          "id": 1,
          "product_id": 1,
          "product_name": "Laptop Dell XPS 13",
          "price": "15000000.00",
          "quantity": 1,
          "discount": "0.00",
          "subtotal": "15000000.00",
          "product": {
            "id": 1,
            "name": "Laptop Dell XPS 13"
          }
        }
      ]
    }
  ]
}
```

### Create Transaction
```http
POST /api/transactions
Authorization: Bearer {token}
```

**Request Body:**
```json
{
  "customer_name": "Jane Smith",
  "items": [
    {
      "product_id": 1,
      "quantity": 2,
      "discount": 0
    },
    {
      "product_id": 2,
      "quantity": 1,
      "discount": 5000
    }
  ],
  "tax": 10000,
  "discount": 0,
  "payment_method": "cash",
  "paid_amount": 100000,
  "notes": "Customer request for gift wrap"
}
```

**Response (201):**
```json
{
  "message": "Transaction created successfully",
  "transaction": {
    "id": 1,
    "transaction_number": "TRX202606240001",
    "total": "95000.00",
    "change_amount": "5000.00"
  }
}
```

### Get Single Transaction
```http
GET /api/transactions/{id}
Authorization: Bearer {token}
```

### Cancel Transaction
```http
POST /api/transactions/{id}/cancel
Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "message": "Transaction cancelled successfully",
  "transaction": {
    "id": 1,
    "status": "cancelled"
  }
}
```

### Get Sales Report
```http
GET /api/transactions/report
Authorization: Bearer {token}
```

**Query Parameters:**
- `date_from` (date, required): Start date (YYYY-MM-DD)
- `date_to` (date, required): End date (YYYY-MM-DD)

**Response (200):**
```json
{
  "total_transactions": 150,
  "total_revenue": "50000000.00",
  "total_tax": "5000000.00",
  "total_discount": "1000000.00",
  "payment_methods": {
    "cash": {
      "count": 100,
      "total": "30000000.00"
    },
    "card": {
      "count": 30,
      "total": "15000000.00"
    },
    "qris": {
      "count": 20,
      "total": "5000000.00"
    }
  }
}
```

## Error Responses

### Validation Error (422)
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "email": ["The email field is required."]
  }
}
```

### Unauthorized (401)
```json
{
  "message": "Unauthenticated."
}
```

### Not Found (404)
```json
{
  "message": "Resource not found"
}
```

### Rate Limit Exceeded (429)
```json
{
  "message": "Too Many Attempts."
}
```

### Server Error (500)
```json
{
  "message": "Server Error"
}
```

## Rate Limits
- **Auth Endpoints**: 5 requests per minute per IP address
- **POS Transactions**: 30 requests per minute per authenticated user
- **General API**: 60 requests per minute per authenticated user

## Best Practices

1. **Always use HTTPS in production**
2. **Store tokens securely** - Never expose tokens in URLs or logs
3. **Implement token refresh** - Rotate tokens periodically
4. **Handle rate limits** - Implement exponential backoff
5. **Validate input** - Always validate data on client side too
6. **Error handling** - Implement proper error handling in your client
7. **Logging** - Log all transactions for audit purposes

## Testing dengan Postman

1. Import collection dari file `postman_collection.json`
2. Set environment variable `base_url` ke `http://localhost/api`
3. Jalankan request Register atau Login
4. Token akan otomatis tersimpan di environment variable `token`
5. Gunakan token untuk endpoint yang memerlukan autentikasi
