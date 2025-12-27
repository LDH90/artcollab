# 🚀 Seawear Studio - Deployment Guide

Complete guide for deploying your Seawear Studio application to production.

---

## Pre-Deployment Checklist

### 1. Code & Assets
```bash
# Build production assets
npm run build

# Clear all caches
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
```

### 2. Environment Configuration
Create a production `.env` file with:

```env
APP_NAME="Seawear Studio"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://seawear.studio

DB_CONNECTION=mysql
DB_HOST=your.db.host
DB_PORT=3306
DB_DATABASE=seawear_prod
DB_USERNAME=seawear_user
DB_PASSWORD=secure_password_here

MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=465
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=hello@seawear.studio
MAIL_FROM_NAME="Seawear Studio"

QUEUE_CONNECTION=database

SESSION_DRIVER=database
CACHE_STORE=database
```

### 3. Database Setup
```bash
# Run migrations on production
php artisan migrate --force

# Seed initial data
php artisan db:seed --force
```

### 4. Caching (Production)
```bash
# Cache configuration
php artisan config:cache

# Cache routes
php artisan route:cache

# Cache views
php artisan view:cache
```

---

## Deployment Platforms

### Option 1: Laravel Forge (Recommended)

1. **Create Server**
   - Choose your server specs
   - Select PHP 8.2+
   - Enable MySQL

2. **Create Site**
   - Connect your GitHub repository
   - Set root directory to `public/`
   - Enable free SSL certificate

3. **Environment Variables**
   - Add production `.env` values in Forge dashboard
   - Set APP_KEY

4. **Deploy**
   - Push to main branch on GitHub
   - Forge auto-deploys
   - Run migrations via Forge SSH

### Option 2: DigitalOcean App Platform

1. **Create App**
   - Connect GitHub repository
   - Select PHP runtime
   - Set build command: `composer install`
   - Set run command: `php artisan serve`

2. **Database**
   - Add MySQL database component
   - Note connection details

3. **Environment**
   - Add environment variables
   - Set database credentials

4. **Deploy**
   - Trigger deployment
   - Monitor logs

### Option 3: Heroku

1. **Prepare for Heroku**
```bash
# Create Procfile
echo "web: vendor/bin/heroku-php-apache2 public/" > Procfile

# Create database
heroku addons:create cleardb:ignite
```

2. **Configure**
```bash
# Set APP_KEY
heroku config:set APP_KEY=your_app_key

# Set other variables
heroku config:set APP_ENV=production
heroku config:set APP_DEBUG=false
```

3. **Deploy**
```bash
git push heroku main
heroku run php artisan migrate
```

### Option 4: Traditional VPS (DigitalOcean, Linode, AWS)

1. **Server Setup**
```bash
# SSH into server
ssh root@your.server.ip

# Update system
apt update && apt upgrade -y

# Install dependencies
apt install -y php8.2-fpm php8.2-mysql mysql-server nginx git composer nodejs npm

# Create web directory
mkdir -p /var/www/seawear
cd /var/www/seawear
```

2. **Deploy Code**
```bash
# Clone or upload code
git clone your-repo .
# OR upload via FTP/SFTP

# Install dependencies
composer install --no-dev --optimize-autoloader
npm install
npm run build

# Set permissions
chown -R www-data:www-data /var/www/seawear
chmod -R 755 /var/www/seawear
chmod -R 775 /var/www/seawear/storage
```

3. **Configure Nginx**
Create `/etc/nginx/sites-available/seawear`:

```nginx
server {
    listen 80;
    server_name seawear.studio www.seawear.studio;
    root /var/www/seawear/public;
    index index.php index.html index.htm;

    # Redirect HTTP to HTTPS
    return 301 https://$server_name$request_uri;
}

server {
    listen 443 ssl http2;
    server_name seawear.studio www.seawear.studio;
    root /var/www/seawear/public;
    index index.php index.html index.htm;

    # SSL Certificates (use Let's Encrypt)
    ssl_certificate /etc/letsencrypt/live/seawear.studio/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/seawear.studio/privkey.pem;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.ht {
        deny all;
    }
}
```

Enable the site:
```bash
ln -s /etc/nginx/sites-available/seawear /etc/nginx/sites-enabled/
nginx -t
systemctl restart nginx
```

4. **SSL Certificate (Let's Encrypt)**
```bash
apt install -y certbot python3-certbot-nginx
certbot certonly --webroot -w /var/www/seawear/public -d seawear.studio
```

5. **Database**
```bash
mysql -u root -p
CREATE DATABASE seawear_prod;
CREATE USER 'seawear_user'@'localhost' IDENTIFIED BY 'strong_password';
GRANT ALL PRIVILEGES ON seawear_prod.* TO 'seawear_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

6. **Laravel Setup**
```bash
cd /var/www/seawear

# Create .env file
cp .env.example .env
# Edit .env with production settings

# Generate key
php artisan key:generate

# Run migrations
php artisan migrate --force

# Seed initial data
php artisan db:seed --force

# Set permissions
chown -R www-data:www-data storage bootstrap/cache
```

7. **Queue Worker** (Optional, for background jobs)
```bash
# Using Supervisor
apt install supervisor

# Create /etc/supervisor/conf.d/seawear.conf
[program:seawear-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/seawear/artisan queue:work database --sleep=3 --tries=3
autostart=true
autorestart=true
numprocs=2
redirect_stderr=true
stdout_logfile=/var/www/seawear/storage/logs/queue.log

# Start supervisor
supervisorctl reread
supervisorctl update
supervisorctl start seawear-worker:*
```

---

## Post-Deployment

### 1. Verify Installation
- [ ] Visit https://seawear.studio - Check home page loads
- [ ] Visit https://seawear.studio/about - Check About page
- [ ] Visit https://seawear.studio/services - Check Services page
- [ ] Visit https://seawear.studio/contact - Check Contact form
- [ ] Submit test contact form
- [ ] Login to https://seawear.studio/admin
- [ ] View client requests in admin dashboard
- [ ] Check database for stored requests

### 2. Email Testing
- [ ] Submit contact form
- [ ] Check if client receives confirmation email
- [ ] Check if admin receives notification email
- [ ] Verify email content and formatting

### 3. Performance Optimization
```bash
# Cache configuration
php artisan config:cache

# Cache routes
php artisan route:cache

# Cache views
php artisan view:cache

# Optimize autoloader
composer dump-autoload --optimize
```

### 4. Monitoring Setup
- Set up error tracking (Sentry, Bugsnag)
- Set up uptime monitoring
- Set up log aggregation (CloudWatch, Papertrail)
- Set up performance monitoring (New Relic, Datadog)

### 5. Backup Strategy
```bash
# Automated daily backups
0 2 * * * /usr/bin/mysqldump -u seawear_user -p'password' seawear_prod > /backups/seawear_$(date +\%Y\%m\%d).sql

# Backup public uploads
0 3 * * * tar -czf /backups/seawear_storage_$(date +\%Y\%m\%d).tar.gz /var/www/seawear/storage/
```

---

## Domain Configuration

### DNS Records

```
Type    | Name        | Value
--------|-------------|---------------------------
A       | @           | Your.Server.IP.Address
CNAME   | www         | seawear.studio
MX      | @           | mail.seawear.studio (priority 10)
TXT     | @           | v=spf1 include:domain.com ~all
TXT     | dkim._domainkey | [Your DKIM key]
```

---

## Email Configuration (Production)

### Using Mailtrap (For Testing)
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=465
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
MAIL_ENCRYPTION=tls
```

### Using SendGrid (For Production)
```env
MAIL_MAILER=sendgrid
SENDGRID_API_KEY=your_api_key
MAIL_FROM_ADDRESS=hello@seawear.studio
```

### Using AWS SES
```env
MAIL_MAILER=ses
AWS_ACCESS_KEY_ID=your_key
AWS_SECRET_ACCESS_KEY=your_secret
AWS_DEFAULT_REGION=us-east-1
```

---

## Security Hardening

### 1. Update Application
```bash
# Keep dependencies updated
composer update
npm update

# Monitor for vulnerabilities
composer audit
npm audit
```

### 2. Database Security
```bash
# Remove test users
DELETE FROM users WHERE email LIKE '%test%';

# Create database backups
mysqldump -u seawear_user -p seawear_prod > backup.sql

# Restrict database access
mysql> GRANT ALL ON seawear_prod.* TO 'seawear_user'@'localhost';
# Don't use '%' - limit to application server IP only
```

### 3. File Permissions
```bash
# Secure sensitive directories
chmod 700 /var/www/seawear/.env
chmod 755 /var/www/seawear
chmod 755 /var/www/seawear/public
chmod 775 /var/www/seawear/storage
chmod 775 /var/www/seawear/bootstrap/cache
```

### 4. Firewall Rules
```bash
# Allow only necessary ports
ufw allow 22/tcp    # SSH
ufw allow 80/tcp    # HTTP
ufw allow 443/tcp   # HTTPS
ufw enable
```

### 5. Regular Updates
- Update OS regularly
- Update PHP patches
- Update Laravel and dependencies
- Monitor security advisories

---

## Troubleshooting Deployments

### Issue: 500 Error After Deploy
**Solution**:
- Check application logs: `tail -f storage/logs/laravel.log`
- Run migrations: `php artisan migrate`
- Clear caches: `php artisan cache:clear`
- Check file permissions

### Issue: Database Connection Error
**Solution**:
- Verify .env credentials
- Check database exists and is running
- Ensure user has proper permissions
- Test connection: `php artisan tinker`

### Issue: Assets Not Loading
**Solution**:
- Rebuild assets: `npm run build`
- Check public/build/ exists
- Clear caches
- Verify Nginx configuration

### Issue: Emails Not Sending
**Solution**:
- Check MAIL_* configuration in .env
- Test with `php artisan tinker`
- Check mail service is running
- Review provider logs

---

## Rollback Plan

If deployment has issues:

```bash
# Backup current version
cp -r /var/www/seawear /var/www/seawear.backup

# Restore previous version
git revert HEAD
# OR
git checkout previous-tag

# Restore database
mysql seawear_prod < backup.sql

# Clear caches
php artisan cache:clear
php artisan config:clear

# Redeploy
php artisan migrate
npm run build
```

---

## Final Checklist

- [ ] Production .env file created with secure credentials
- [ ] Database set up with production user
- [ ] SSL certificate installed
- [ ] All migrations run
- [ ] Assets compiled
- [ ] Admin user created
- [ ] Email service configured
- [ ] Backup strategy in place
- [ ] Monitoring set up
- [ ] Domain DNS configured
- [ ] Firewall rules configured
- [ ] File permissions set correctly
- [ ] Website accessible and functional
- [ ] Contact form working
- [ ] Admin dashboard accessible
- [ ] Emails sending correctly

---

## Support

For deployment issues, refer to:
- Laravel Deployment: https://laravel.com/docs/deployment
- Server-specific documentation
- Filament docs: https://filamentphp.com

---

**Your Seawear Studio is now ready for the world! 🌊⛵**
