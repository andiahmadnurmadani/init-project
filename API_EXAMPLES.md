# 📱 API Examples - Contoh Request & Response

## 1. Authentication

### Register User Baru

**Request:**
```http
POST /api/auth/register HTTP/1.1
Host: localhost:8000
Content-Type: application/json

{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "password_confirmation": "password123"
}
```

**Response (201 Created):**
```json
{
  "message": "User registered successfully",
  "user": {
    "id": 3,
    "name": "John Doe",
    "email": "john@example.com",
    "created_at": "2026-06-24T00:21:45.000000Z",
    "updated_at": "2026-06-24T00:21:45.000000Z"
  },
  "token": "3|abcdef1234567890abcdef1234567890",
  "token_type": "Bearer"
}
```

### Login

**Request:**
```http
POST /api/auth/login HTTP/1.1
Host: localhost:8000
Content-Type: application/json

{
  "email": "admin@pos.com",
  "password": "password"
}
```

**Response (200 OK):**
```json
{
  "message": "Login successful",
  "user": {
    "id": 1,
    "name": "Admin User",
    "email": "admin@pos.com",
    "email_verified_at": null,
    "created_at": "2026-06-24T00:21:34.000000Z",
    "updated_at": "2026-06-24T00:21:34.000000Z"
  },
  "token": "1|xyz789xyz789xyz789xyz789xyz789xyz",
  "token_type": "Bearer"
}
```

### Get Current User

**Request:**
```http
GET /api/auth/me HTTP/1.1
Host: localhost:8000
Authorization: Bearer 1|xyz789xyz789xyz789xyz789xyz789xyz
```

**Response (200 OK):**
```json
{
  "user": {
    "id": 1,
    "name": "Admin User",
    "email": "admin@pos.com",
    "email_verified_at": null,
    "created_at": "2026-06-24T00:21:34.000000Z",
    "updated_at": "2026-06-24T00:21:34.000000Z"
  }
}
```

## 2. Categories

### Get All Categories

**Request:**
```http
GET /api/categories HTTP/1.1
Host: localhost:8000
Authorization: Bearer {token}
```

**Response (200 OK):**
```json
{
  "categories": [
    {
      "id": 1,
      "name": "Electronics",
      "description": "Electronic devices and accessories",
      "is_active": true,
      "created_at": "2026-06-24T00:21:35.000000Z",
      "updated_at": "2026-06-24T00:21:35.000000Z",
      "products_count": 8
    },
    {
      "id": 2,
      "name": "Food & Beverages",
      "description": "Food and drink products",
      "is_active": true,
      "created_at": "2026-06-24T00:21:36.000000Z",
      "updated_at": "2026-06-24T00:21:36.000000Z",
      "products_count": 6
    }
  ]
}
```

### Create Category

**Request:**
```http
POST /api/categories HTTP/1.1
Host: localhost:8000
Authorization: Bearer {token}
Content-Type: application/json

{
  "name": "Toys",
  "description": "Toys and games for kids",
  "is_active": true
}
```

**Response (201 Created):**
```json
{
  "message": "Category created successfully",
  "category": {
    "id": 6,
    "name": "Toys",
    "description": "Toys and games for kids",
    "is_active": true,
    "created_at": "2026-06-24T00:25:10.000000Z",
    "updated_at": "2026-06-24T00:25:10.000000Z"
  }
}
```

## 3. Products

### Get All Products (Paginated)

**Request:**
```http
GET /api/products?per_page=5&page=1 HTTP/1.1
Host: localhost:8000
Authorization: Bearer {token}
```

**Response (200 OK):**
```json
{
  "data": [
    {
      "id": 1,
      "category_id": 1,
      "name": "et facilis dolorum",
      "sku": "LGJ-9258",
      "description": "Quos recusandae modi illum voluptas omnis ratione labore.",
      "price": "7865432.00",
      "cost": "2147493.00",
      "stock": 47,
      "minimum_stock": 5,
      "barcode": "1234567890128",
      "image": null,
      "is_active": true,
      "created_at": "2026-06-24T00:21:35.000000Z",
      "updated_at": "2026-06-24T00:21:35.000000Z",
      "category": {
        "id": 1,
        "name": "Electronics",
        "description": "Electronic devices and accessories",
        "is_active": true,
        "created_at": "2026-06-24T00:21:35.000000Z",
        "updated_at": "2026-06-24T00:21:35.000000Z"
      }
    }
  ],
  "links": {
    "first": "http://localhost:8000/api/products?page=1",
    "last": "http://localhost:8000/api/products?page=8",
    "prev": null,
    "next": "http://localhost:8000/api/products?page=2"
  },
  "meta": {
    "current_page": 1,
    "from": 1,
    "last_page": 8,
    "per_page": 5,
    "to": 5,
    "total": 37
  }
}
```

### Search Products

**Request:**
```http
GET /api/products?search=laptop HTTP/1.1
Host: localhost:8000
Authorization: Bearer {token}
```

**Response (200 OK):**
```json
{
  "data": [
    {
      "id": 5,
      "name": "Laptop Dell XPS 13",
      "sku": "DELL-XPS-001",
      "price": "15000000.00",
      "stock": 10,
      "category": {
        "id": 1,
        "name": "Electronics"
      }
    }
  ]
}
```

### Create Product

**Request:**
```http
POST /api/products HTTP/1.1
Host: localhost:8000
Authorization: Bearer {token}
Content-Type: application/json

{
  "category_id": 1,
  "name": "iPhone 15 Pro Max",
  "sku": "IPH-15PM-001",
  "description": "Latest iPhone with A17 Pro chip",
  "price": 20000000,
  "cost": 16000000,
  "stock": 15,
  "minimum_stock": 3,
  "barcode": "1234567890999",
  "is_active": true
}
```

**Response (201 Created):**
```json
{
  "message": "Product created successfully",
  "product": {
    "id": 38,
    "category_id": 1,
    "name": "iPhone 15 Pro Max",
    "sku": "IPH-15PM-001",
    "description": "Latest iPhone with A17 Pro chip",
    "price": "20000000.00",
    "cost": "16000000.00",
    "stock": 15,
    "minimum_stock": 3,
    "barcode": "1234567890999",
    "image": null,
    "is_active": true,
    "created_at": "2026-06-24T00:30:00.000000Z",
    "updated_at": "2026-06-24T00:30:00.000000Z",
    "category": {
      "id": 1,
      "name": "Electronics",
      "description": "Electronic devices and accessories",
      "is_active": true
    }
  }
}
```

### Search by Barcode

**Request:**
```http
POST /api/products/search-barcode HTTP/1.1
Host: localhost:8000
Authorization: Bearer {token}
Content-Type: application/json

{
  "barcode": "1234567890128"
}
```

**Response (200 OK):**
```json
{
  "product": {
    "id": 1,
    "category_id": 1,
    "name": "et facilis dolorum",
    "sku": "LGJ-9258",
    "price": "7865432.00",
    "stock": 47,
    "barcode": "1234567890128",
    "category": {
      "id": 1,
      "name": "Electronics"
    }
  }
}
```

### Get Low Stock Products

**Request:**
```http
GET /api/products/low-stock HTTP/1.1
Host: localhost:8000
Authorization: Bearer {token}
```

**Response (200 OK):**
```json
{
  "products": [
    {
      "id": 12,
      "name": "Product Low Stock",
      "sku": "LOW-001",
      "stock": 2,
      "minimum_stock": 5,
      "category": {
        "id": 2,
        "name": "Food & Beverages"
      }
    }
  ]
}
```

## 4. Transactions

### Create Transaction

**Request:**
```http
POST /api/transactions HTTP/1.1
Host: localhost:8000
Authorization: Bearer {token}
Content-Type: application/json

{
  "customer_name": "Jane Smith",
  "items": [
    {
      "product_id": 1,
      "quantity": 2,
      "discount": 0
    },
    {
      "product_id": 5,
      "quantity": 1,
      "discount": 50000
    }
  ],
  "tax": 100000,
  "discount": 25000,
  "payment_method": "cash",
  "paid_amount": 40000000,
  "notes": "Customer VIP, include gift wrap"
}
```

**Response (201 Created):**
```json
{
  "message": "Transaction created successfully",
  "transaction": {
    "id": 1,
    "transaction_number": "TRX202606240001",
    "user_id": 1,
    "customer_name": "Jane Smith",
    "subtotal": "30730864.00",
    "tax": "100000.00",
    "discount": "25000.00",
    "total": "30805864.00",
    "payment_method": "cash",
    "paid_amount": "40000000.00",
    "change_amount": "9194136.00",
    "status": "completed",
    "notes": "Customer VIP, include gift wrap",
    "created_at": "2026-06-24T00:35:22.000000Z",
    "updated_at": "2026-06-24T00:35:22.000000Z",
    "user": {
      "id": 1,
      "name": "Admin User",
      "email": "admin@pos.com"
    },
    "items": [
      {
        "id": 1,
        "transaction_id": 1,
        "product_id": 1,
        "product_name": "et facilis dolorum",
        "price": "7865432.00",
        "quantity": 2,
        "discount": "0.00",
        "subtotal": "15730864.00",
        "created_at": "2026-06-24T00:35:22.000000Z",
        "updated_at": "2026-06-24T00:35:22.000000Z",
        "product": {
          "id": 1,
          "name": "et facilis dolorum",
          "sku": "LGJ-9258"
        }
      },
      {
        "id": 2,
        "transaction_id": 1,
        "product_id": 5,
        "product_name": "Laptop Dell XPS 13",
        "price": "15000000.00",
        "quantity": 1,
        "discount": "50000.00",
        "subtotal": "14950000.00",
        "created_at": "2026-06-24T00:35:22.000000Z",
        "updated_at": "2026-06-24T00:35:22.000000Z",
        "product": {
          "id": 5,
          "name": "Laptop Dell XPS 13",
          "sku": "DELL-XPS-001"
        }
      }
    ]
  }
}
```

### Get Transaction Detail

**Request:**
```http
GET /api/transactions/1 HTTP/1.1
Host: localhost:8000
Authorization: Bearer {token}
```

**Response (200 OK):**
```json
{
  "transaction": {
    "id": 1,
    "transaction_number": "TRX202606240001",
    "user_id": 1,
    "customer_name": "Jane Smith",
    "subtotal": "30730864.00",
    "tax": "100000.00",
    "discount": "25000.00",
    "total": "30805864.00",
    "payment_method": "cash",
    "paid_amount": "40000000.00",
    "change_amount": "9194136.00",
    "status": "completed",
    "notes": "Customer VIP, include gift wrap",
    "created_at": "2026-06-24T00:35:22.000000Z",
    "updated_at": "2026-06-24T00:35:22.000000Z",
    "user": {
      "id": 1,
      "name": "Admin User",
      "email": "admin@pos.com"
    },
    "items": [...]
  }
}
```

### Cancel Transaction

**Request:**
```http
POST /api/transactions/1/cancel HTTP/1.1
Host: localhost:8000
Authorization: Bearer {token}
```

**Response (200 OK):**
```json
{
  "message": "Transaction cancelled successfully",
  "transaction": {
    "id": 1,
    "transaction_number": "TRX202606240001",
    "status": "cancelled",
    "user": {...},
    "items": [...]
  }
}
```

### Get Sales Report

**Request:**
```http
GET /api/transactions/report?date_from=2026-06-01&date_to=2026-06-30 HTTP/1.1
Host: localhost:8000
Authorization: Bearer {token}
```

**Response (200 OK):**
```json
{
  "total_transactions": 25,
  "total_revenue": "250000000.00",
  "total_tax": "25000000.00",
  "total_discount": "5000000.00",
  "payment_methods": {
    "cash": {
      "count": 15,
      "total": "150000000.00"
    },
    "card": {
      "count": 7,
      "total": "80000000.00"
    },
    "qris": {
      "count": 3,
      "total": "20000000.00"
    }
  }
}
```

## 5. Error Responses

### 401 Unauthorized (No Token)

**Request:**
```http
GET /api/products HTTP/1.1
Host: localhost:8000
```

**Response (401 Unauthorized):**
```json
{
  "message": "Unauthenticated."
}
```

### 422 Validation Error

**Request:**
```http
POST /api/products HTTP/1.1
Host: localhost:8000
Authorization: Bearer {token}
Content-Type: application/json

{
  "name": "Product without required fields"
}
```

**Response (422 Unprocessable Entity):**
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "category_id": [
      "The category id field is required."
    ],
    "sku": [
      "The sku field is required."
    ],
    "price": [
      "The price field is required."
    ],
    "stock": [
      "The stock field is required."
    ]
  }
}
```

### 404 Not Found

**Request:**
```http
GET /api/products/99999 HTTP/1.1
Host: localhost:8000
Authorization: Bearer {token}
```

**Response (404 Not Found):**
```json
{
  "message": "No query results for model [App\\Models\\Product] 99999"
}
```

### 429 Too Many Requests (Rate Limit)

**Request:**
```http
POST /api/auth/login HTTP/1.1
Host: localhost:8000
Content-Type: application/json

(Request ke-6 dalam 1 menit)
```

**Response (429 Too Many Requests):**
```json
{
  "message": "Too Many Attempts."
}
```

### 422 Business Logic Error (Insufficient Stock)

**Request:**
```http
POST /api/transactions HTTP/1.1
Host: localhost:8000
Authorization: Bearer {token}
Content-Type: application/json

{
  "items": [
    {
      "product_id": 1,
      "quantity": 99999
    }
  ],
  "payment_method": "cash",
  "paid_amount": 100000
}
```

**Response (422 Unprocessable Entity):**
```json
{
  "message": "Insufficient stock for product: et facilis dolorum"
}
```

## 6. List All Transactions (dengan filter)

**Request:**
```http
GET /api/transactions?status=completed&payment_method=cash&per_page=10 HTTP/1.1
Host: localhost:8000
Authorization: Bearer {token}
```

**Response (200 OK):**
```json
{
  "data": [
    {
      "id": 1,
      "transaction_number": "TRX202606240001",
      "customer_name": "Jane Smith",
      "total": "30805864.00",
      "payment_method": "cash",
      "status": "completed",
      "created_at": "2026-06-24T00:35:22.000000Z",
      "user": {
        "id": 1,
        "name": "Admin User"
      },
      "items": [...]
    }
  ],
  "links": {...},
  "meta": {
    "current_page": 1,
    "per_page": 10,
    "total": 1
  }
}
```

## Testing Tips

### 1. Save Token dari Login
Setelah login, simpan token di environment variable atau Postman:
```bash
# Linux/Mac
export TOKEN="1|xyz789xyz789xyz789xyz789xyz789xyz"

# Windows CMD
set TOKEN=1|xyz789xyz789xyz789xyz789xyz789xyz

# Windows PowerShell
$env:TOKEN="1|xyz789xyz789xyz789xyz789xyz789xyz"
```

### 2. Use Token in Requests
```bash
curl -H "Authorization: Bearer $TOKEN" http://localhost:8000/api/products
```

### 3. Postman Environment
Buat environment variable di Postman:
- Key: `token`
- Value: (paste token dari login)

Gunakan di header:
```
Authorization: Bearer {{token}}
```

### 4. Auto-Save Token di Postman
Tambahkan di **Tests** tab pada login request:
```javascript
pm.environment.set("token", pm.response.json().token);
```

---

**Note**: Semua contoh menggunakan data dummy. Ganti dengan data sesuai kebutuhan Anda.
