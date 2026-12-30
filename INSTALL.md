# Installation Guide — CSC Management System ERP

## System Requirements
- PHP **8.3+** with extensions: `bcmath`, `curl`, `dom`, `fileinfo`, `gd`, `intl`, `mbstring`, `openssl`, `pdo_mysql`, `xml`, `zip`
- **MySQL 8.0+** or **MariaDB 10.6+**
- **Composer 2.x**
- **Node.js 20+** and **npm**

## Step-by-Step Local Setup

1. **Clone / enter the project directory**
   ```bash
   cd /home/antigravity/csc-erp
   ```

2. **Install PHP & Frontend Dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Configure Environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Edit `.env` and set your MySQL credentials (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).

4. **Create MySQL Database**
   ```sql
   CREATE DATABASE csc_erp CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   CREATE DATABASE csc_erp_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   CREATE USER 'csc_user'@'localhost' IDENTIFIED BY 'STRONG_PASSWORD';
   GRANT ALL PRIVILEGES ON csc_erp.* TO 'csc_user'@'localhost';
   GRANT ALL PRIVILEGES ON csc_erp_test.* TO 'csc_user'@'localhost';
   FLUSH PRIVILEGES;
   ```

5. **Run Migrations & Seeders**
   ```bash
   php artisan migrate --seed
   ```
   *Production note:* For a clean production install with no demo customers/transactions, run only the required base seeders:
   ```bash
   php artisan migrate --force
   php artisan db:seed --class=RolePermissionSeeder --force
   php artisan db:seed --class=ChartOfAccountsSeeder --force
   php artisan db:seed --class=MasterDataSeeder --force
   ```

6. **Build Frontend Assets**
   ```bash
   npm run build
   ```

7. **Create Storage Directories & Verify Permissions**
   ```bash
   mkdir -p storage/app/backups storage/app/customer_docs storage/app/ie_bills
   chmod -R 775 storage bootstrap/cache
   ```

8. **Run the Application**
   ```bash
   php artisan serve --host=127.0.0.1 --port=8000
   ```
   Open `http://127.0.0.1:8000` in your browser.
