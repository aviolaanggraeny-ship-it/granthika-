# ⚡ QUICK COMMANDS REFERENCE

Daftar command yang sering digunakan untuk Granthika project.

---

## 🚀 Setup & Development

### Initial Setup
```bash
# 1. Navigate ke project
cd c:\xampp\htdocs\granthika

# 2. Install dependencies (jika belum)
composer install
npm install

# 3. Fresh database setup
php artisan migrate:fresh --seed

# 4. Clear cache
php artisan cache:clear
php artisan config:clear

# 5. Start development server
php artisan serve --host=127.0.0.1 --port=8000
```

### Quick Reset
```bash
# Quando melakukan development dan perlu reset database
php artisan migrate:fresh --seed
php artisan cache:clear
```

### Clear Cache Only
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
php artisan route:clear
```

---

## 🔐 Access URLs

### Development Server
```
Base: http://127.0.0.1:8000
```

### Login Pages
```
Admin:   http://127.0.0.1:8000/admin/login
Petugas: http://127.0.0.1:8000/petugas/login
User:    http://127.0.0.1:8000/login
Landing: http://127.0.0.1:8000/
```

### Dashboards
```
Admin:   http://127.0.0.1:8000/admin-dashboard
Petugas: http://127.0.0.1:8000/petugas-dashboard
User:    http://127.0.0.1:8000/dashboard
```

---

## 🔑 Login Credentials

### Admin
```
Email:    admin@granthika.com
Password: password123
```

### Petugas
```
Email:    petugas@granthika.com
Password: password123
```

### User
```
Email:    admin@gmail.com
Password: password
```

---

## 🛠️ Artisan Commands

### Database Commands
```bash
# Run migrations
php artisan migrate

# Rollback last migration batch
php artisan migrate:rollback

# Reset all migrations
php artisan migrate:refresh

# Fresh database
php artisan migrate:fresh

# Seed database
php artisan db:seed

# Fresh + Seed
php artisan migrate:fresh --seed
```

### Cache Commands
```bash
# Clear all cache
php artisan cache:clear

# Clear config cache
php artisan config:clear

# Cache config
php artisan config:cache

# Clear views cache
php artisan view:clear

# Clear routes cache
php artisan route:clear
```

### Development Commands
```bash
# Serve application
php artisan serve --host=127.0.0.1 --port=8000

# Interactive shell (Tinker)
php artisan tinker

# List all routes
php artisan route:list

# Show database status
php artisan migrate:status

# Generate storage link
php artisan storage:link
```

### Generate Commands
```bash
# Make controller
php artisan make:controller ControllerName

# Make model
php artisan make:model ModelName

# Make migration
php artisan make:migration create_table_name

# Make seeder
php artisan make:seeder SeederName

# Make middleware
php artisan make:middleware MiddlewareName
```

---

## 📁 Important Files

### Configuration
```
config/auth.php           - Authentication guards & providers
config/database.php       - Database connection settings
config/app.php            - Application settings
bootstrap/app.php         - App bootstrapping & middleware
```

### Routes
```
routes/web.php            - Web routes (all routes defined here)
routes/api.php            - API routes (if applicable)
```

### Models
```
app/Models/User.php       - User model
app/Models/Admin.php      - Admin model
app/Models/Petugas.php    - Petugas model
app/Models/Peminjaman.php - Peminjaman model
```

### Controllers
```
app/Http/Controllers/AdminAuthController.php
app/Http/Controllers/AdminDashboardController.php
app/Http/Controllers/PetugasAuthController.php
app/Http/Controllers/PetugasDashboardController.php
app/Http/Controllers/AuthController.php
```

### Migrations
```
database/migrations/   - All migration files
database/seeders/      - All seeder files
```

### Views
```
resources/views/admin/
resources/views/petugas/
resources/views/auth/
resources/views/layouts/
```

---

## 🔍 Useful Artisan Tinker Commands

```bash
# Enter Tinker
php artisan tinker

# Check admin exists
>>> App\Models\Admin::all();

# Check specific admin
>>> App\Models\Admin::find(1);

# Check petugas exists
>>> App\Models\Petugas::all();

# Check users
>>> App\Models\User::all();

# Check peminjaman
>>> App\Models\Peminjaman::all();

# Check password
>>> use Illuminate\Support\Facades\Hash;
>>> Hash::check('password123', App\Models\Admin::first()->password);

# Create admin (if needed)
>>> App\Models\Admin::create(['name' => 'Test Admin', 'email' => 'test@admin.com', 'password' => Hash::make('test123')]);

# Exit Tinker
>>> exit
```

---

## 🧪 Testing Commands

### Database Seeding
```bash
# Seed database
php artisan db:seed

# Seed specific seeder
php artisan db:seed --class=DatabaseSeeder

# Seed with fresh
php artisan migrate:fresh --seed
```

### Route Verification
```bash
# List routes
php artisan route:list

# List admin routes
php artisan route:list | findstr admin

# List petugas routes
php artisan route:list | findstr petugas

# Show route details
php artisan route:show admin.login
```

### Cache & Config Verification
```bash
# Check config
php artisan config:show

# Check cache drivers
php artisan config:show cache

# Check auth config
php artisan config:show auth
```

---

## 🐛 Debugging

### Common Issues & Solutions

### Issue: Routes not found
```bash
# Solution
php artisan route:clear
php artisan cache:clear
php artisan config:clear
```

### Issue: Authentication not working
```bash
# Check config
php artisan config:show auth

# Check database
php artisan tinker
>>> App\Models\Admin::all();

# Reset auth
php artisan migrate:refresh
php artisan db:seed
```

### Issue: Views not found
```bash
# Solution
php artisan view:clear
php artisan cache:clear
```

### Issue: Database connection failed
```bash
# Check .env file
# Verify MySQL is running
# Check credentials in config/database.php
```

---

## 📊 Database Commands

### MySQL Connection
```bash
# Open MySQL via command line
mysql -u root -p

# Inside MySQL:
# Show databases
SHOW DATABASES;

# Use granthika database
USE granthika;

# Show tables
SHOW TABLES;

# Check admin table
SELECT * FROM admins;

# Check petugas table
SELECT * FROM petugas;

# Check peminjaman table
SELECT * FROM peminjamans;
```

---

## 💾 Backup Commands

### Database Backup
```bash
# Export database
mysqldump -u root -p granthika > backup_granthika.sql

# Import database
mysql -u root -p granthika < backup_granthika.sql
```

### Project Backup
```bash
# Backup entire project
xcopy c:\xampp\htdocs\granthika c:\xampp\htdocs\granthika_backup /E /I

# Or using tar (PowerShell)
tar -czf granthika_backup.tar.gz c:\xampp\htdocs\granthika\
```

---

## 📝 Git Commands (if using version control)

```bash
# Initialize git
git init

# Add all files
git add .

# Commit
git commit -m "Initial commit"

# Check status
git status

# View logs
git log

# Create branch
git branch feature/new-feature

# Switch branch
git checkout feature/new-feature

# Merge branch
git checkout main
git merge feature/new-feature
```

---

## 🔔 Important Notes

1. **Always clear cache after changes:**
   ```bash
   php artisan cache:clear
   php artisan config:clear
   ```

2. **Restart server after code changes:**
   ```bash
   # Stop server (Ctrl+C)
   # Run again: php artisan serve --host=127.0.0.1 --port=8000
   ```

3. **Database seeding:**
   - Always run after fresh migrate
   - Creates default admin, petugas, user accounts

4. **Migration order matters:**
   - Check database/migrations/ folder
   - Ensure relationships are created in correct order

5. **Environment variables:**
   - Copy .env.example to .env if not exists
   - Update database credentials
   - Update APP_KEY if missing

---

## 📞 Support

For issues or questions:
1. Check PERBAIKAN_LENGKAP.md for detailed docs
2. Check PANDUAN_TESTING.md for testing guide
3. Review error messages in logs/laravel.log
4. Use artisan tinker for debugging

---

**Last Updated:** 13 February 2026

