# 🏠 BoardingHub - Boarding House Management System

A complete boarding house management system built with **Laravel 12**, featuring separate dashboards for landlords and tenants with a professional, modern UI.

![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![TailwindCSS](https://img.shields.io/badge/Tailwind_CSS-4.0-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)

---

## ⚡ Quick Start

### Automated Installation

**Windows:**
```bash
install.bat
```

**Linux/Mac:**
```bash
chmod +x install.sh && ./install.sh
```

### Manual Installation

```bash
# 1. Install dependencies
composer install && npm install

# 2. Setup environment
cp .env.example .env
php artisan key:generate

# 3. Configure database in .env
DB_DATABASE=boardinghub
DB_USERNAME=root
DB_PASSWORD=

# 4. Run migrations
php artisan migrate --seed

# 5. Build assets
npm run build

# 6. Start server
php artisan serve
```

**Visit:** http://localhost:8000

### Demo Accounts
- **Landlord:** landlord@boardinghub.com / password123
- **Tenant:** tenant@boardinghub.com / password123

📖 **Full Setup Guide:** See [SETUP.md](SETUP.md)

---

## ✨ Key Features

### 🔐 Authentication
- User registration with role selection
- Login with remember me
- Forgot password & reset via email
- Role-based access control (Landlord/Tenant)

### 👨‍💼 Landlord Features
- **Dashboard** - Statistics & overview
- **Room Management** - CRUD with colored type cards (Solo, Duo, Squad)
- **Tenant Management** - Complete tenant tracking
- **Financial Reports** - Revenue analytics with charts
- **Maintenance** - Track and update request status
- **Announcements** - Create & broadcast to tenants
- **Settings** - Profile, security, notifications

### 👤 Tenant Features
- **Dashboard** - Personal overview
- **Payments** - Payment history & tracking
- **Maintenance** - Submit & track requests
- **Announcements** - View important notices
- **Settings** - Profile & password management

---

## 🎨 Design Highlights

- 🎨 **Dark Sidebar** - Professional gradient design
- 🎨 **Colored Room Cards** - Solo (Green), Duo (Blue), Squad (Purple)
- 🎨 **Status Badges** - Color-coded indicators
- 🎨 **Responsive** - Mobile, tablet, desktop
- 🎨 **Modern UI** - Clean cards, smooth transitions
- 🎨 **Interactive** - AlpineJS powered

---

## 🛠️ Technology Stack

- **Backend:** Laravel 12.x, PHP 8.2+, MySQL
- **Frontend:** TailwindCSS 4.0, AlpineJS, Vite
- **Icons:** Heroicons (SVG)
- **Authentication:** Laravel Built-in
- **Database:** Eloquent ORM

---

## 📁 Project Structure

```
├── app/Http/Controllers/      # AuthController, LandlordController, TenantController
├── app/Http/Middleware/       # LandlordMiddleware, TenantMiddleware
├── app/Models/                # All database models
├── database/migrations/       # 17 migration files
├── database/seeders/          # Database seeders
├── resources/views/auth/      # Login, Register, Password Reset
├── resources/views/landlord/  # 7 landlord dashboard pages
├── resources/views/tenant/    # 5 tenant dashboard pages
├── routes/web.php             # All application routes
└── public/                    # Public assets
```

---

## 📊 Database Schema

17 tables including:
- users, rooms, tenants, payments
- maintenance_requests, announcements
- contracts, utilities, expenses
- notifications, messages, visitors
- activity_logs, settings, and more

---

## 🔒 Security Features

- ✅ CSRF Protection
- ✅ Password Hashing (Bcrypt)
- ✅ SQL Injection Prevention (Eloquent)
- ✅ XSS Protection (Blade)
- ✅ Role-based Access Control
- ✅ Secure Session Management

---

## 🚀 Development

```bash
# Start development server
php artisan serve

# Watch for frontend changes
npm run dev

# Clear caches
php artisan optimize:clear

# Reset database
php artisan migrate:fresh --seed
```

---

## 📚 Documentation

- **[SETUP.md](SETUP.md)** - Complete installation guide
- **[QUICK_START.md](QUICK_START.md)** - 5-minute quick start
- **[AUTHENTICATION_GUIDE.md](AUTHENTICATION_GUIDE.md)** - Auth system details
- **[DEPLOYMENT_CHECKLIST.md](DEPLOYMENT_CHECKLIST.md)** - Production deployment
- **[INSTALLATION_GUIDE.md](INSTALLATION_GUIDE.md)** - Detailed installation

---

## 🔧 Troubleshooting

**Database connection error:**
```bash
php artisan config:clear
```

**CSRF token mismatch:**
```bash
php artisan cache:clear
```

**Class not found:**
```bash
composer dump-autoload
```

**Frontend not loading:**
```bash
npm run build
php artisan view:clear
```

See [SETUP.md](SETUP.md) for more troubleshooting.

---

## 🌐 Production Deployment

```bash
# 1. Update .env
APP_ENV=production
APP_DEBUG=false

# 2. Optimize
composer install --optimize-autoloader --no-dev
npm run build
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize

# 3. Set permissions
chmod -R 775 storage bootstrap/cache
```

See [DEPLOYMENT_CHECKLIST.md](DEPLOYMENT_CHECKLIST.md) for complete guide.

---

## 📝 License

MIT License

---

## 🙏 Credits

Built with:
- [Laravel Framework](https://laravel.com)
- [TailwindCSS](https://tailwindcss.com)
- [AlpineJS](https://alpinejs.dev)
- [Heroicons](https://heroicons.com)

---

## 📞 Support

For issues or questions:
1. Check documentation files
2. Review `storage/logs/laravel.log`
3. Visit [Laravel Documentation](https://laravel.com/docs)

---

**Built with ❤️ using Laravel 12 and TailwindCSS 4**

**Last Updated:** January 21, 2025 | **Version:** 1.0.0