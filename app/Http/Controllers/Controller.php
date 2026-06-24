<?php

namespace App\Http\Controllers;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: '1.0.0',
    title: 'POS API Documentation',
    description: 'Complete API documentation for Point of Sale System with Laravel Sanctum authentication and Argon2id password hashing',
    contact: new OA\Contact(
        name: 'API Support',
        email: 'support@pos-api.com'
    )
)]
#[OA\Server(
    url: 'https://telin.kii.lat',
    description: 'Production Server'
)]
#[OA\Server(
    url: 'https://telin.kii.lat/api',
    description: 'Production API Base URL'
)]
#[OA\Server(
    url: 'http://localhost:8000',
    description: 'Local Development Server'
)]
#[OA\Server(
    url: 'http://localhost:8000/api',
    description: 'Local API Base URL'
)]
#[OA\SecurityScheme(
    securityScheme: 'bearerAuth',
    type: 'http',
    scheme: 'bearer',
    bearerFormat: 'JWT',
    description: 'Enter your Bearer token in the format: Bearer <token>'
)]
#[OA\Tag(
    name: 'Authentication',
    description: 'Authentication endpoints - Register, Login, Logout, Token Management'
)]
#[OA\Tag(
    name: 'Categories',
    description: 'Category management endpoints'
)]
#[OA\Tag(
    name: 'Products',
    description: 'Product management endpoints with barcode support'
)]
#[OA\Tag(
    name: 'Transactions',
    description: 'Transaction management and sales reporting'
)]
abstract class Controller
{
    //
}
