# Security Checklist - POS API

## ✅ Fitur Keamanan yang Sudah Diimplementasikan

### 1. Authentication & Authorization
- [x] Laravel Sanctum untuk API authentication
- [x] Token-based authentication (Bearer token)
- [x] **Password hashing dengan Argon2id** (enterprise-grade)
- [x] Argon2id configuration: 64 MB memory, 4 threads, 4 iterations
- [x] Password confirmation pada registration
- [x] Multiple tokens per user (untuk multiple devices)
- [x] Token revocation (logout single & all devices)

### 2. Rate Limiting
- [x] Auth endpoints: 5 requests/minute per IP
- [x] Transaction endpoints: 30 requests/minute per user
- [x] General API: 60 requests/minute per user
- [x] Rate limit berdasarkan user ID atau IP address

### 3. Input Validation
- [x] Email validation
- [x] Password minimum 8 characters
- [x] Unique constraints (email, SKU, barcode)
- [x] Foreign key constraints
- [x] Numeric validation untuk harga dan stock
- [x] Enum validation untuk payment_method dan status

### 4. Database Security
- [x] Foreign key constraints dengan cascade delete
- [x] Database transactions untuk operasi kompleks
- [x] SQL injection protection (Eloquent ORM)
- [x] Prepared statements

### 5. Data Integrity
- [x] Stock management dengan database transactions
- [x] Transaction rollback on error
- [x] Soft deletes untuk audit trail (bisa ditambahkan)
- [x] Automatic transaction number generation

### 6. API Security
- [x] CORS configuration ready
- [x] CSRF protection
- [x] XSS protection (Laravel default)
- [x] JSON response format
- [x] Proper HTTP status codes

## 🔒 Production Security Checklist

### Environment (.env)
- [ ] `APP_ENV=production`
- [ ] `APP_DEBUG=false`
- [ ] Strong `APP_KEY` (re-generate for production)
- [ ] Strong database password
- [ ] `SESSION_SECURE_COOKIE=true`
- [ ] `SESSION_HTTP_ONLY=true`

### HTTPS/SSL
- [ ] Enable HTTPS
- [ ] Force HTTPS redirect
- [ ] HSTS header enabled
- [ ] Valid SSL certificate

### Database
- [ ] Database user dengan privilege minimal
- [ ] Remote access terbatas
- [ ] SSL/TLS connection untuk database
- [ ] Regular backup schedule
- [ ] Backup verification

### Laravel Configuration
- [ ] Update `config/sanctum.php`:
```php
'expiration' => 60 * 24, // Token expires in 24 hours
'token_prefix' => env('SANCTUM_TOKEN_PREFIX', ''),
```

- [ ] Update `config/cors.php`:
```php
'allowed_origins' => [env('FRONTEND_URL', 'http://localhost:3000')],
'supports_credentials' => true,
```

### Security Headers
Tambahkan di `bootstrap/app.php`:
```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->api(prepend: [
        \App\Http\Middleware\SecurityHeaders::class,
    ]);
})
```

Buat middleware:
```bash
php artisan make:middleware SecurityHeaders
```

```php
public function handle($request, Closure $next)
{
    $response = $next($request);
    
    return $response
        ->header('X-Content-Type-Options', 'nosniff')
        ->header('X-Frame-Options', 'DENY')
        ->header('X-XSS-Protection', '1; mode=block')
        ->header('Referrer-Policy', 'strict-origin-when-cross-origin')
        ->header('Permissions-Policy', 'geolocation=(), microphone=(), camera=()')
        ->header('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
}
```

### Rate Limiting Adjustments
Edit `app/Providers/AppServiceProvider.php` untuk production:
```php
RateLimiter::for('api', function (Request $request) {
    return Limit::perMinute(100)->by($request->user()?->id ?: $request->ip())
        ->response(function (Request $request, array $headers) {
            return response()->json([
                'message' => 'Too many requests. Please slow down.',
            ], 429, $headers);
        });
});
```

### Logging & Monitoring
- [ ] Configure log channel untuk production
- [ ] Setup log rotation
- [ ] Monitor failed login attempts
- [ ] Track API usage patterns
- [ ] Setup error tracking (Sentry, Bugsnag)
- [ ] Monitor rate limit hits

### API Token Security
- [ ] Implement token expiration
- [ ] Token refresh mechanism
- [ ] Ability-based tokens (scopes)
- [ ] IP whitelisting untuk sensitive operations
- [ ] Log token creation/revocation

### Additional Security Measures

#### 1. API Key untuk External Access (Optional)
```php
// Create middleware
php artisan make:middleware ValidateApiKey

public function handle($request, Closure $next)
{
    $apiKey = $request->header('X-API-Key');
    
    if (!$apiKey || $apiKey !== config('app.api_key')) {
        return response()->json(['message' => 'Invalid API key'], 401);
    }
    
    return $next($request);
}
```

#### 2. Request Signature Verification (untuk high-security)
```php
public function handle($request, Closure $next)
{
    $signature = $request->header('X-Signature');
    $payload = $request->getContent();
    $secret = config('app.webhook_secret');
    
    $expectedSignature = hash_hmac('sha256', $payload, $secret);
    
    if (!hash_equals($expectedSignature, $signature)) {
        return response()->json(['message' => 'Invalid signature'], 401);
    }
    
    return $next($request);
}
```

#### 3. IP Whitelisting untuk Admin Operations
```php
public function handle($request, Closure $next)
{
    $allowedIps = config('app.admin_ips', []);
    
    if (!in_array($request->ip(), $allowedIps)) {
        abort(403, 'Access denied from this IP address');
    }
    
    return $next($request);
}
```

### Failed Login Protection

Tambahkan di `AuthController`:
```php
use Illuminate\Support\Facades\RateLimiter;

public function login(Request $request)
{
    $key = 'login.' . $request->ip();
    
    if (RateLimiter::tooManyAttempts($key, 5)) {
        $seconds = RateLimiter::availableIn($key);
        throw ValidationException::withMessages([
            'email' => ["Too many login attempts. Please try again in {$seconds} seconds."],
        ]);
    }
    
    // ... existing login logic
    
    if (!$user || !Hash::check($request->password, $user->password)) {
        RateLimiter::hit($key, 60); // Lock for 60 seconds
        // ... throw error
    }
    
    RateLimiter::clear($key); // Clear on success
    // ... return token
}
```

### Audit Logging

Buat model untuk audit:
```bash
php artisan make:model AuditLog -m
```

Migration:
```php
Schema::create('audit_logs', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->nullable()->constrained();
    $table->string('action');
    $table->string('model_type')->nullable();
    $table->unsignedBigInteger('model_id')->nullable();
    $table->json('old_values')->nullable();
    $table->json('new_values')->nullable();
    $table->string('ip_address', 45);
    $table->string('user_agent')->nullable();
    $table->timestamps();
});
```

### API Documentation Security
- [ ] Jangan expose API documentation di production
- [ ] Password-protect documentation endpoint
- [ ] Whitelist IP untuk documentation access

### Deployment Security
- [ ] Disable directory listing
- [ ] Remove development files (.env.example, README.md)
- [ ] Restrict file permissions (755 for directories, 644 for files)
- [ ] Disable server signature
- [ ] Keep dependencies updated
- [ ] Regular security audits

### Testing Security
```bash
# Check for vulnerable dependencies
composer audit

# Scan for security issues
php artisan security:check
```

## 🔐 Password Policy Best Practices

Update validation di AuthController:
```php
'password' => [
    'required',
    'string',
    'min:8',
    'regex:/[a-z]/',      // lowercase
    'regex:/[A-Z]/',      // uppercase
    'regex:/[0-9]/',      // number
    'regex:/[@$!%*#?&]/', // special character
    'confirmed'
],
```

## 🛡️ Content Security Policy

Tambahkan CSP headers:
```php
'Content-Security-Policy' => "default-src 'self'; script-src 'self'; style-src 'self' 'unsafe-inline'; img-src 'self' data: https:; font-src 'self' data:;"
```

## 📊 Security Monitoring

### Metrics to Monitor:
- Failed login attempts per IP
- API request patterns
- Rate limit hits
- Token usage patterns
- Unusual transaction amounts
- Stock discrepancies
- Response time anomalies

### Alert Triggers:
- Multiple failed logins from same IP
- Large quantity orders
- High-value transactions
- Rapid API requests
- After-hours access
- Geographic anomalies

## 🔄 Regular Maintenance

### Daily:
- Review error logs
- Check failed login attempts
- Monitor API usage

### Weekly:
- Review user token list
- Check for outdated tokens
- Analyze rate limit patterns
- Review transaction anomalies

### Monthly:
- Update dependencies
- Security audit
- Review and update rate limits
- Backup verification
- Access review

### Quarterly:
- Penetration testing
- Security policy review
- Update security documentation
- Training for development team

## 🚨 Incident Response Plan

### In Case of Security Breach:

1. **Immediate Actions:**
   - Revoke all active tokens: `php artisan sanctum:prune-expired --hours=0`
   - Block suspicious IPs
   - Enable maintenance mode: `php artisan down`

2. **Investigation:**
   - Review logs
   - Identify compromised accounts
   - Determine attack vector
   - Document findings

3. **Recovery:**
   - Fix vulnerability
   - Force password reset for affected users
   - Restore from backup if needed
   - Notify affected users

4. **Prevention:**
   - Update security measures
   - Add additional monitoring
   - Document incident
   - Update response plan

## 📞 Security Contacts

- Security Team: security@yourcompany.com
- On-call Developer: +62-xxx-xxxx-xxxx
- Hosting Provider: support@hosting.com
- Database Admin: dba@yourcompany.com

## 🔗 Additional Resources

- [Laravel Security Best Practices](https://laravel.com/docs/security)
- [OWASP API Security Top 10](https://owasp.org/www-project-api-security/)
- [Laravel Sanctum Documentation](https://laravel.com/docs/sanctum)
- [PHP Security Checklist](https://www.php.net/manual/en/security.php)

---

**Last Updated:** 2026-06-24
**Next Review:** 2026-09-24
**Maintained by:** Development Team
