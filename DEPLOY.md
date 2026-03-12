# Smart Trader — Production Deployment Guide

## Server Requirements
- Ubuntu 22.04/24.04 LTS
- PHP 8.2+ with extensions: mbstring, xml, curl, zip, gd, pdo_mysql
- MySQL 8.0+
- Nginx
- Composer 2
- Node.js 18+ & npm
- SSL certificate (Let's Encrypt)

## 1. Server Setup
```bash
sudo apt update && sudo apt upgrade -y
sudo apt install nginx mysql-server php8.2-fpm php8.2-mbstring \
  php8.2-xml php8.2-curl php8.2-zip php8.2-gd php8.2-mysql \
  php8.2-bcmath php8.2-intl unzip git certbot python3-certbot-nginx -y
```

## 2. Clone & Install
```bash
cd /var/www
git clone https://github.com/youruser/smart-trader.git
cd smart-trader
composer install --no-dev --optimize-autoloader
npm install && npm run build
cp .env.example .env
php artisan key:generate
```

## 3. .env Production Settings
```
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

# Update DB credentials
# Update ANTHROPIC_API_KEY with real key
# Update MPESA_ENV=production with real Daraja keys
# Update PAYPAL_MODE=live with real PayPal credentials
# Update callback/return URLs to https://yourdomain.com/...
```

## 4. Database & Storage
```bash
php artisan migrate --force
php artisan db:seed --force
php artisan storage:link
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache
```

## 5. Nginx Config
```nginx
server {
    listen 80;
    server_name yourdomain.com www.yourdomain.com;
    root /var/www/smart-trader/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.ht { deny all; }
}
```
```bash
sudo certbot --nginx -d yourdomain.com -d www.yourdomain.com
```

## 6. Optimize
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
```

## 7. Queue Worker (for background jobs)
```bash
# /etc/supervisor/conf.d/smart-trader.conf
[program:smart-trader-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/smart-trader/artisan queue:work --sleep=3 --tries=3
autostart=true
autorestart=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/var/www/smart-trader/storage/logs/worker.log
```

## 8. M-Pesa Callback (important!)
Your callback URL must be HTTPS for Safaricom production.
Use ngrok for local testing: `ngrok http 8000`
Then set: MPESA_CALLBACK_URL=https://xxxx.ngrok.io/payments/mpesa/callback
