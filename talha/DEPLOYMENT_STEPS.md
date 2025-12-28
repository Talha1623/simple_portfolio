# Quick Deployment Steps for webdesignanddevelopment.blog

## 🚀 Quick Start

### 1. Server Setup (First Time Only)

```bash
# Connect to your server via SSH
ssh user@your-server-ip

# Navigate to web root (usually /var/www/html or /home/user/public_html)
cd /var/www/html
# OR
cd /home/your-username/public_html
```

### 2. Upload Your Files

**Option A: Using FTP/SFTP (FileZilla, WinSCP)**
- Connect to your server
- Upload all files from `talha` folder
- Make sure to upload to correct directory

**Option B: Using Git**
```bash
# On your server
git clone your-repository-url
cd your-project-name
```

### 3. Install Dependencies

```bash
# Install Composer dependencies
composer install --optimize-autoloader --no-dev

# If you have NPM dependencies
npm install
npm run build
```

### 4. Configure Environment

```bash
# Copy .env.example to .env
cp .env.example .env

# Edit .env file
nano .env
```

**Update these in .env:**
```env
APP_NAME="Web Design & Development"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://webdesignanddevelopment.blog

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_DATABASE=your_database
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 5. Generate Key & Setup

```bash
# Generate application key
php artisan key:generate

# Run migrations
php artisan migrate --force

# Set permissions
chmod -R 755 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

### 6. Optimize for Production

```bash
# Cache everything
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### 7. Configure Web Server

**For Apache:**
- Point DocumentRoot to `/path/to/your/project/public`
- Enable mod_rewrite
- .htaccess already exists in public folder

**For Nginx:**
- Update server block to point to `/path/to/your/project/public`
- See DEPLOYMENT_GUIDE.md for Nginx config

### 8. SSL Certificate

```bash
# Install SSL (Let's Encrypt)
sudo certbot --apache -d webdesignanddevelopment.blog -d www.webdesignanddevelopment.blog
```

### 9. Test Your Site

Visit: https://webdesignanddevelopment.blog

Check:
- ✅ Home page loads
- ✅ All navigation links work
- ✅ Contact form works
- ✅ Sitemap: https://webdesignanddevelopment.blog/sitemap.xml
- ✅ Robots.txt: https://webdesignanddevelopment.blog/robots.txt

## 📝 Important Notes

1. **Always backup before deployment**
2. **Keep APP_DEBUG=false in production**
3. **Use strong database passwords**
4. **Enable SSL certificate**
5. **Set up regular backups**

## 🔧 Troubleshooting

**500 Error?**
```bash
# Check logs
tail -f storage/logs/laravel.log

# Clear cache
php artisan config:clear
php artisan cache:clear
```

**404 Error?**
- Check .htaccess exists in public folder
- Verify mod_rewrite is enabled
- Check DocumentRoot points to /public folder

**Database Error?**
- Verify DB credentials in .env
- Check database exists
- Run: php artisan migrate

## 📞 Need Help?

Check:
- Laravel logs: `storage/logs/laravel.log`
- Server logs: `/var/log/apache2/error.log` or `/var/log/nginx/error.log`

