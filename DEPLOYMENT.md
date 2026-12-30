# Production Deployment Guide — CSC Management System ERP

## 1. Server Hardening & Environment
- Set in `.env`:
  ```env
  APP_ENV=production
  APP_DEBUG=false
  APP_URL=https://erp.yourdomain.com
  SESSION_ENCRYPT=true
  SESSION_SECURE_COOKIE=true
  CSC_DEMO_CREDENTIALS_VISIBLE=false
  ```
- Serve **only** the `public/` directory as the web root (`storage/app/backups/` and `.env` remain completely unreachable via HTTP).
- Enforce HTTPS via Let's Encrypt / Certbot TLS certificate.
- Enable firewall (`ufw allow 80,443,22/tcp`) and restrict MySQL port `3306` to `127.0.0.1` only.

## 2. Production Optimization Commands
```bash
composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
```

## 3. Sample Nginx Configuration
```nginx
server {
    listen 80;
    server_name erp.yourdomain.com;
    return 301 https://$host$request_uri;
}

server {
    listen 443 ssl http2;
    server_name erp.yourdomain.com;
    root /var/www/csc-erp/public;
    index index.php;

    ssl_certificate /etc/letsencrypt/live/erp.yourdomain.com/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/erp.yourdomain.com/privkey.pem;

    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header Referrer-Policy "strict-origin-when-cross-origin" always;

    client_max_body_size 10M;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

## 4. Scheduler & Queue Worker
Add to cron (`crontab -e -u www-data`):
```cron
* * * * * cd /var/www/csc-erp && php artisan schedule:run >> /dev/null 2>&1
```
Run queue worker via Supervisor if switching `QUEUE_CONNECTION=database` for async notifications/emails.

## 5. Automated Offsite Backups
- Use the ERP **Backups** panel (Super Admin only) for on-demand SHA-256 verified SQL dumps.
- Schedule nightly automated dumps and sync `storage/app/backups/` to encrypted offsite object storage (e.g., S3/GCS/B2) with 30-day retention.
- Periodically test restoring a backup into a staging database.

## 6. MySQL 8.0 Recommended Tuning
- Enable `innodb_flush_log_at_trx_commit = 1` (strict ACID durability for accounting).
- Set `sql_mode = 'STRICT_TRANS_TABLES,NO_ENGINE_SUBSTITUTION'`.
- Use dedicated least-privilege DB user (never `root`).

## 7. Security & Compliance Checklist
- [ ] All demo accounts removed or passwords rotated.
- [ ] `APP_DEBUG=false` and `CSC_DEMO_CREDENTIALS_VISIBLE=false`.
- [ ] SSL/HTTPS enforced with `SESSION_SECURE_COOKIE=true`.
- [ ] Regular review of immutable **Audit Logs**.
- [ ] Verify staff NEVER store Aadhaar biometrics, fingerprints, PINs, or OTPs outside/inside the system.
