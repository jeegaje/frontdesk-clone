# Deployment Guide: Laravel 12 + Reverb (Linux/No Docker)

This guide outlines the steps to upgrade and deploy the application from Laravel 10 to Laravel 12 on a Linux server without using Docker.

## 1. Prerequisites (Server Requirements)

Ensure your server meets the following requirements for Laravel 12 and Reverb:

- **PHP**: Version **8.4** (Required for the latest features).
    - Extensions: `bcmath`, `ctype`, `fileinfo`, `json`, `mbstring`, `openssl`, `pdo`, `tokenizer`, `xml`.
- **Composer**: Latest version.
- **Node.js & NPM**: Latest LTS version (for building assets).
- **Supervisor**: To keep the Reverb WebSocket server running.
- **Web Server**: Nginx (recommended) or Apache.
- **Database**: MySQL/MariaDB (existing).

---

## 2. Preparation

Before applying any changes, **BACKUP** your existing application and database.

```bash
# Example backup commands (adjust paths as needed)
cd /var/www/html/frontdesk
cp .env .env.backup
mysqldump -u <user> -p <database_name> > backup.sql
tar -czvf project_backup.tar.gz .
```

---

## 3. Upgrade & Deployment Steps

Navigate to your project directory and follow these steps:

### Step 1: Update PHP Version

Ensure the server is running **PHP 8.4**.

```bash
# Ubuntu example
sudo apt update
sudo apt install php8.4 php8.4-fpm php8.4-mysql php8.4-xml php8.4-mbstring php8.4-curl php8.4-zip php8.4-bcmath
sudo update-alternatives --set php /usr/bin/php8.4
```

### Step 2: Pull & Merge Updates

Fetch all branches and merge the required feature/fix branches into your current branch (usually main).

```bash
git fetch --all
git checkout main
git pull origin main

# Merge the specific implementation branches
git merge origin/update-laravel-version
git merge origin/features/websocket-laravel
git merge origin/hotfix/admin-service
```

### Step 3: Update Backend Dependencies

Since we are upgrading major versions, ensure dependencies are clean.

```bash
rm -rf vendor composer.lock
composer install --no-dev --optimize-autoloader
```

### Step 4: Update Frontend Dependencies & Build

```bash
rm -rf node_modules package-lock.json
npm install
npm run build
```

### Step 5: Run Migrations

```bash
php artisan migrate --force
```

### Step 6: Clear & Cache Configs

```bash
php artisan optimize:clear
php artisan config:cache
php artisan event:cache
php artisan route:cache
php artisan view:cache
```

### Step 7: Update Environment Variables (.env)

You need to configure the Reverb variables in your `.env` file.

```ini
BROADCAST_DRIVER=reverb

# Reverb Configuration
REVERB_APP_ID=my-app-id
REVERB_APP_KEY=my-app-key
REVERB_APP_SECRET=my-app-secret
REVERB_HOST="127.0.0.1"
REVERB_PORT=8080
REVERB_SCHEME=http

# Vite Configuration (for frontend connection)
VITE_REVERB_APP_KEY="${REVERB_APP_KEY}"
VITE_REVERB_HOST="${REVERB_HOST}"
VITE_REVERB_PORT="${REVERB_PORT}"
VITE_REVERB_SCHEME="${REVERB_SCHEME}"
```

- **Note**: On the server, `REVERB_HOST` should usually be `127.0.0.1` so it listens locally, and Nginx will proxy public traffic to it.

---

## 4. Setup Laravel Reverb (WebSocket Server)

Since Reverb is a long-running process, you need **Supervisor** to ensure it stays alive.

### Step 1: Install Supervisor

```bash
sudo apt install supervisor
```

### Step 2: Create Reverb Configuration

Create a new configuration file: `/etc/supervisor/conf.d/reverb.conf`

```ini
[program:reverb]
process_name=%(program_name)s
command=php /path/to/your/project/artisan reverb:start
autostart=true
autorestart=true
user=www-data
redirect_stderr=true
stdout_logfile=/path/to/your/project/storage/logs/reverb.log
stopwaitsecs=3600
```

- Replace `/path/to/your/project` with the actual path (e.g., `/var/www/html/frontdesk`).
- Ensure `user` matches your web server user (usually `www-data`).

### Step 3: Start Supervisor

```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start reverb
```

---

## 5. Web Server Configuration (Nginx Reverse Proxy)

You need to expose the WebSocket server (running on port 8080) to the outside world safely.

Edit your Nginx site configuration (e.g., `/etc/nginx/sites-available/default`):

```nginx
server {
    listen 80;
    server_name your-domain.com;
    root /var/www/html/frontdesk/public;

    index index.php index.html index.htm;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    # ... PHP handling ...

    # Reverb WebSocket Reverse Proxy
    location /app {
        proxy_pass             http://127.0.0.1:8080;
        proxy_read_timeout     60;
        proxy_connect_timeout  60;
        proxy_redirect         off;

        # WebSocket support
        proxy_http_version 1.1;
        proxy_set_header Upgrade $http_upgrade;
        proxy_set_header Connection 'upgrade';
        proxy_set_header Host $host;
        proxy_cache_bypass $http_upgrade;
    }
}
```

**Restart Nginx:**

```bash
sudo systemctl restart nginx
```

---

## 6. Final Permissions Check

Ensure the web server user has ownership of the files.

```bash
sudo chown -R www-data:www-data /path/to/your/project
sudo chmod -R 775 /path/to/your/project/storage
sudo chmod -R 775 /path/to/your/project/bootstrap/cache
```

## Troubleshooting

- **502 Bad Gateway (WebSocket)**: Check if Reverb is running (`sudo supervisorctl status`) and if port 8080 is open locally.
- **Connection Refused**: Ensure `.env` has `REVERB_HOST="127.0.0.1"` and not `localhost` if dealing with IPv4/IPv6 mismatches.
- **Class Not Found**: Did you run `composer install`?
- **Vite Manifest Not Found**: Did you run `npm run build`?
