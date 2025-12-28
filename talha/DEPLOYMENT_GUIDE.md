# Deployment Guide - webdesignanddevelopment.blog

## Pre-Deployment Checklist

### 1. Environment Configuration

Update your `.env` file with production settings:

```env
APP_NAME="Web Design & Development"
APP_ENV=production
APP_KEY=base64:YOUR_APP_KEY_HERE
APP_DEBUG=false
APP_URL=https://webdesignanddevelopment.blog

LOG_CHANNEL=stack
LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_database_user
DB_PASSWORD=your_database_password

MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="noreply@webdesignanddevelopment.blog"
MAIL_FROM_NAME="${APP_NAME}"
```

### 2. Server Requirements

- PHP >= 8.2
- Composer
- MySQL/MariaDB
- Apache/Nginx with mod_rewrite
- SSL Certificate (Let's Encrypt recommended)

### 3. Deployment Steps

#### Step 1: Upload Files to Server

```bash
# Using FTP/SFTP or Git
# Upload all files except:
# - .env (create new on server)
# - node_modules/
# - vendor/ (install on server)
# - storage/logs/
# - .git/
```

#### Step 2: Install Dependencies

```bash
# SSH into your server
cd /path/to/your/website

# Install Composer dependencies
composer install --optimize-autoloader --no-dev

# Install NPM dependencies (if needed)
npm install
npm run build
```

#### Step 3: Environment Setup

```bash
# Copy .env.example to .env
cp .env.example .env

# Generate application key
php artisan key:generate

# Edit .env file with your production settings
nano .env
```

#### Step 4: Database Setup

```bash
# Run migrations
php artisan migrate --force

# (Optional) Seed database if needed
# php artisan db:seed --force
```

#### Step 5: File Permissions

```bash
# Set proper permissions
chmod -R 755 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

# If using Apache
sudo chown -R www-data:www-data storage bootstrap/cache
```

#### Step 6: Optimize Application

```bash
# Cache configuration
php artisan config:cache

# Cache routes
php artisan route:cache

# Cache views
php artisan view:cache

# Optimize autoloader
composer install --optimize-autoloader --no-dev
```

#### Step 7: Setup Web Server

##### For Apache (.htaccess should be in public folder)

Create/Update `.htaccess` in `public` folder:

```apache
<IfModule mod_rewrite.c>
    <IfModule mod_negotiation.c>
        Options -MultiViews -Indexes
    </IfModule>

    RewriteEngine On

    # Handle Authorization Header
    RewriteCond %{HTTP:Authorization} .
    RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]

    # Redirect Trailing Slashes If Not A Folder...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_URI} (.+)/$
    RewriteRule ^ %1 [L,R=301]

    # Send Requests To Front Controller...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^ index.php [L]
</IfModule>
```

##### For Nginx

```nginx
server {
    listen 80;
    listen [::]:80;
    server_name webdesignanddevelopment.blog www.webdesignanddevelopment.blog;
    root /path/to/your/website/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

#### Step 8: SSL Certificate (Let's Encrypt)

```bash
# Install Certbot
sudo apt-get update
sudo apt-get install certbot python3-certbot-apache

# For Apache
sudo certbot --apache -d webdesignanddevelopment.blog -d www.webdesignanddevelopment.blog

# For Nginx
sudo certbot --nginx -d webdesignanddevelopment.blog -d www.webdesignanddevelopment.blog
```

### 4. Domain Configuration

#### DNS Settings

Point your domain to your server IP:

```
A Record: @ -> Your Server IP
A Record: www -> Your Server IP
```

### 5. Post-Deployment

#### Clear All Caches

```bash
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan cache:clear
```

#### Test Your Website

- Visit: https://webdesignanddevelopment.blog
- Check all pages load correctly
- Test contact form
- Verify SSL certificate
- Check sitemap: https://webdesignanddevelopment.blog/sitemap.xml
- Check robots.txt: https://webdesignanddevelopment.blog/robots.txt

### 6. Security Checklist

- [ ] APP_DEBUG=false in .env
- [ ] Strong database passwords
- [ ] SSL certificate installed
- [ ] File permissions set correctly
- [ ] .env file not accessible publicly
- [ ] Regular backups configured

### 7. Performance Optimization

```bash
# Enable OPcache in php.ini
opcache.enable=1
opcache.memory_consumption=128
opcache.max_accelerated_files=10000

# Enable Gzip compression in Apache
# Add to .htaccess or Apache config
```

### 8. Backup Strategy

```bash
# Database backup
mysqldump -u username -p database_name > backup.sql

# Files backup
tar -czf website_backup.tar.gz /path/to/website
```

## Troubleshooting

### Common Issues

1. **500 Error**: Check file permissions and .env configuration
2. **404 Error**: Check .htaccess and mod_rewrite enabled
3. **Database Connection**: Verify DB credentials in .env
4. **Permission Denied**: Check storage and cache folder permissions

### Useful Commands

```bash
# Check Laravel logs
tail -f storage/logs/laravel.log

# Check PHP errors
tail -f /var/log/apache2/error.log

# Test database connection
php artisan tinker
>>> DB::connection()->getPdo();
```

## Support

For issues, check:
- Laravel Documentation: https://laravel.com/docs
- Server logs: `/var/log/apache2/` or `/var/log/nginx/`
- Laravel logs: `storage/logs/laravel.log`

