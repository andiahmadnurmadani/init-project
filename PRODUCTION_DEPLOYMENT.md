# 🚀 Production Deployment Guide - telin.kii.lat

## 📋 Overview

Panduan deployment POS API ke server production di **telin.kii.lat**

---

## 🌐 Production URLs

```
Main Site:          https://telin.kii.lat/
API Base URL:       https://telin.kii.lat/api
Swagger Docs:       https://telin.kii.lat/api/documentation
OpenAPI Spec:       https://telin.kii.lat/docs/api-docs.yaml
```

---

## ✅ Pre-Deployment Checklist

### 1. Environment Configuration
```bash
# Update .env for production
APP_NAME="POS API"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://telin.kii.lat

# Database Configuration
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_production_db
DB_USERNAME=your_production_user
DB_PASSWORD=your_strong_password

# Hashing Configuration (Already set)
HASH_DRIVER=argon2id
HASH_VERIFY=true
ARGON2ID_MEMORY=65536
ARGON2ID_THREADS=4
ARGON2ID_TIME=4

# Laravel Sanctum
SANCTUM_STATEFUL_DOMAINS=telin.kii.lat
SESSION_DOMAIN=telin.kii.lat

# Cache & Session
CACHE_STORE=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis

# Redis Configuration (if available)
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

# Swagger Configuration
L5_SWAGGER_USE_ABSOLUTE_PATH=true
L5_FORMAT_TO_USE_FOR_DOCS=yaml
```

### 2. Security Settings
```env
# Disable debug mode
APP_DEBUG=false

# Use production environment
APP_ENV=production

# Strong APP_KEY
php artisan key:generate --force

# HTTPS enforcement
FORCE_HTTPS=true
```

---

## 🔧 Deployment Steps

### 1. Server Requirements
```bash
# Check PHP version
php -v  # Should be 8.4+

# Check required extensions
php -m | grep -E "pdo_mysql|mbstring|tokenizer|xml|ctype|json|bcmath|openssl|argon2"

# Check Argon2id support
php -i | grep argon2id
```

### 2. Upload Files
```bash
# Via Git (Recommended)
cd /var/www/telin.kii.lat
git clone <repository-url> .

# Or via FTP/SFTP
# Upload all files except:
# - .env (create manually)
# - storage/* (preserve)
# - vendor/* (will install)
# - node_modules/* (will install)
```

### 3. Set Permissions
```bash
# Set ownership
sudo chown -R www-data:www-data /var/www/telin.kii.lat

# Set directory permissions
sudo find /var/www/telin.kii.lat -type d -exec chmod 755 {} \;

# Set file permissions
sudo find /var/www/telin.kii.lat -type f -exec chmod 644 {} \;

# Storage & cache writable
sudo chmod -R 775 storage bootstrap/cache
sudo chown -R www-data:www-data storage bootstrap/cache
```

### 4. Install Dependencies
```bash
# Install Composer dependencies
composer install --no-dev --optimize-autoloader

# Install NPM dependencies (if needed)
npm install --production
npm run build
```

### 5. Configure Application
```bash
# Copy environment file
cp .env.example .env
nano .env  # Edit with production settings

# Generate application key
php artisan key:generate --force

# Clear and cache config
php artisan config:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### 6. Database Setup
```bash
# Run migrations
php artisan migrate --force

# Seed initial data
php artisan db:seed --force

# Or fresh install (WARNING: drops all tables)
# php artisan migrate:fresh --seed --force
```

### 7. Generate Swagger Documentation
```bash
# Generate API docs
php artisan l5-swagger:generate
```

### 8. Optimize Application
```bash
# Optimize autoloader
composer dump-autoload --optimize

# Cache routes
php artisan route:cache

# Cache config
php artisan config:cache

# Cache views
php artisan view:cache

# Optimize clear (alternative)
php artisan optimize:clear
php artisan optimize
```

---

## 🌐 Web Server Configuration

### Nginx Configuration
```nginx
server {
    listen 80;
    listen [::]:80;
    server_name telin.kii.lat;
    return 301 https://$server_name$request_uri;
}

server {
    listen 443 ssl http2;
    listen [::]:443 ssl http2;
    server_name telin.kii.lat;

    root /var/www/telin.kii.lat/public;
    index index.php index.html;

    # SSL Configuration
    ssl_certificate /etc/ssl/certs/telin.kii.lat.crt;
    ssl_certificate_key /etc/ssl/private/telin.kii.lat.key;
    ssl_protocols TLSv1.2 TLSv1.3;
    ssl_ciphers HIGH:!aNULL:!MD5;

    # Security Headers
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header X-XSS-Protection "1; mode=block" always;
    add_header Referrer-Policy "strict-origin-when-cross-origin" always;
    add_header Strict-Transport-Security "max-age=31536000; includeSubDomains" always;

    # Charset
    charset utf-8;

    # Logs
    access_log /var/log/nginx/telin.kii.lat-access.log;
    error_log /var/log/nginx/telin.kii.lat-error.log;

    # Root location
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    # PHP Processing
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.4-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
        fastcgi_hide_header X-Powered-By;
    }

    # Deny access to hidden files
    location ~ /\.(?!well-known).* {
        deny all;
    }

    # Rate limiting
    limit_req_zone $binary_remote_addr zone=api:10m rate=60r/m;
    limit_req zone=api burst=20 nodelay;
}
```

### Apache Configuration (.htaccess)
Laravel includes `.htaccess` but ensure these are set:
```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    
    # Force HTTPS
    RewriteCond %{HTTPS} off
    RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
    
    # Laravel routing
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteRule ^ index.php [L]
</IfModule>
```

---

## 🔒 SSL/TLS Configuration

### Let's Encrypt (Free SSL)
```bash
# Install Certbot
sudo apt install certbot python3-certbot-nginx

# Get certificate
sudo certbot --nginx -d telin.kii.lat

# Auto-renewal (already configured)
sudo certbot renew --dry-run
```

### Manual SSL Certificate
```bash
# Place certificates
sudo cp your-cert.crt /etc/ssl/certs/telin.kii.lat.crt
sudo cp your-key.key /etc/ssl/private/telin.kii.lat.key

# Set permissions
sudo chmod 644 /etc/ssl/certs/telin.kii.lat.crt
sudo chmod 600 /etc/ssl/private/telin.kii.lat.key
```

---

## 📊 Post-Deployment Verification

### 1. Check Application
```bash
# Check Laravel version
php artisan --version

# Check configuration
php artisan config:show app
php artisan config:show database
php artisan config:show hashing

# List routes
php artisan route:list
```

### 2. Test URLs
```bash
# Homepage
curl -I https://telin.kii.lat/

# API health check
curl https://telin.kii.lat/api/

# Swagger UI
curl -I https://telin.kii.lat/api/documentation

# OpenAPI Spec
curl https://telin.kii.lat/docs/api-docs.yaml
```

### 3. Test Authentication
```bash
# Login endpoint
curl -X POST https://telin.kii.lat/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@pos.com","password":"password"}'

# Should return token
```

### 4. Test Protected Endpoint
```bash
# Get products (with token)
curl -X GET https://telin.kii.lat/api/products \
  -H "Authorization: Bearer YOUR_TOKEN"

# Should return products list
```

### 5. Check Swagger UI
Open browser:
```
https://telin.kii.lat/api/documentation
```

Should show interactive API documentation.

---

## 🔧 Maintenance

### Regular Tasks
```bash
# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Recache
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Check logs
tail -f storage/logs/laravel.log
```

### Database Backup
```bash
# Backup database
mysqldump -u username -p database_name > backup-$(date +%Y%m%d).sql

# Restore database
mysql -u username -p database_name < backup-20260624.sql
```

### Application Updates
```bash
# Pull latest code
git pull origin main

# Update dependencies
composer install --no-dev --optimize-autoloader

# Run migrations
php artisan migrate --force

# Clear & cache
php artisan optimize:clear
php artisan optimize
```

---

## 🚨 Troubleshooting

### Issue: 500 Internal Server Error
```bash
# Check logs
tail -f storage/logs/laravel.log
tail -f /var/log/nginx/telin.kii.lat-error.log

# Check permissions
ls -la storage/
ls -la bootstrap/cache/

# Fix permissions
sudo chmod -R 775 storage bootstrap/cache
```

### Issue: Database Connection Failed
```bash
# Test database connection
php artisan tinker
>>> DB::connection()->getPdo();

# Check credentials in .env
nano .env

# Test MySQL connection
mysql -u username -p database_name
```

### Issue: Swagger UI Not Loading
```bash
# Regenerate docs
php artisan l5-swagger:generate

# Check file exists
ls -la storage/api-docs/api-docs.yaml

# Clear cache
php artisan config:clear
php artisan route:clear
```

### Issue: HTTPS Not Working
```bash
# Check SSL certificate
sudo certbot certificates

# Test SSL
curl -I https://telin.kii.lat/

# Renew if needed
sudo certbot renew
```

---

## 📈 Performance Optimization

### 1. Enable OPcache
```ini
; php.ini
opcache.enable=1
opcache.memory_consumption=256
opcache.interned_strings_buffer=16
opcache.max_accelerated_files=10000
opcache.revalidate_freq=2
```

### 2. Use Redis Cache
```env
CACHE_STORE=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis
```

### 3. Queue Workers
```bash
# Start queue worker
php artisan queue:work --daemon

# Or use Supervisor
sudo nano /etc/supervisor/conf.d/laravel-worker.conf
```

### 4. CDN for Static Assets
Consider using CDN for:
- Swagger UI assets
- API documentation
- Static files

---

## 🔐 Security Best Practices

### 1. Environment File
```bash
# Never commit .env
echo ".env" >> .gitignore

# Secure permissions
chmod 600 .env
chown www-data:www-data .env
```

### 2. Database Security
```bash
# Use strong password
# Restrict database user privileges
# Enable SSL for database connections
```

### 3. Firewall Configuration
```bash
# Allow only necessary ports
sudo ufw allow 80/tcp
sudo ufw allow 443/tcp
sudo ufw allow 22/tcp
sudo ufw enable
```

### 4. Rate Limiting
Already configured in application:
- Auth: 5 req/min
- Transactions: 30 req/min
- API: 60 req/min

### 5. Monitor Failed Logins
```bash
# Check Laravel logs
grep "failed" storage/logs/laravel.log

# Check access logs
grep "POST /api/auth/login" /var/log/nginx/telin.kii.lat-access.log
```

---

## 📞 Support & Monitoring

### Health Checks
```bash
# Application health
curl https://telin.kii.lat/

# API health
curl https://telin.kii.lat/api/

# Database health
php artisan tinker --execute "DB::connection()->getPdo();"
```

### Monitoring Tools
Consider implementing:
- Laravel Telescope (development)
- Laravel Horizon (queue monitoring)
- New Relic / Datadog (APM)
- Sentry (error tracking)
- Uptime monitoring

---

## 🎯 Quick Deployment Commands

```bash
# Full deployment script
git pull origin main
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan l5-swagger:generate
sudo systemctl restart php8.4-fpm
sudo systemctl reload nginx
```

---

## ✅ Production Checklist

- [ ] Environment file configured (.env)
- [ ] APP_DEBUG=false
- [ ] APP_ENV=production
- [ ] Database migrated
- [ ] SSL certificate installed
- [ ] HTTPS enforced
- [ ] Permissions set correctly
- [ ] Cache configured
- [ ] Queue workers running
- [ ] Logs monitoring setup
- [ ] Backup strategy in place
- [ ] Swagger documentation accessible
- [ ] All endpoints tested
- [ ] Demo users created
- [ ] Security headers configured
- [ ] Rate limiting active

---

## 📚 Documentation Links

- [SWAGGER_GUIDE.md](SWAGGER_GUIDE.md) - How to use Swagger
- [SECURITY_CHECKLIST.md](SECURITY_CHECKLIST.md) - Security best practices
- [API_DOCUMENTATION.md](API_DOCUMENTATION.md) - API reference
- [FINAL_SUMMARY.md](FINAL_SUMMARY.md) - Complete summary

---

**Production URL**: https://telin.kii.lat  
**Swagger Docs**: https://telin.kii.lat/api/documentation  
**Status**: Ready for Deployment  

**Good luck with your deployment! 🚀**
