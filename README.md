# Icy's Simplicitea - POS & Inventory Management System

A comprehensive Point of Sale and Inventory Management System built with Laravel 11, Vue 3, and TailwindCSS for Icy's Simplicitea tea shop business.

## 🚀 Features

### 💳 Point of Sale System
- **Intuitive Interface**: Modern, responsive POS interface with product catalog
- **Cart Management**: Add/remove items, adjust quantities, real-time calculations
- **Payment Processing**: Support for cash, card, and digital wallet payments
- **Receipt Generation**: Professional receipts with print functionality
- **Real-time Inventory**: Automatic stock updates with each transaction

### 👥 User Management & Security
- **Role-based Access Control**: Owner, Supervisor, and Cashier roles
- **Authentication**: Laravel Breeze with session-based authentication
- **Permissions**: 30+ granular permissions using Spatie Permission package
- **Multi-branch Support**: Staff assigned to specific branch locations

### 📊 Business Intelligence
- **Dashboard Analytics**: Role-specific dashboards with business statistics
- **Transaction Logging**: Complete audit trail for all sales activities
- **Inventory Tracking**: Real-time stock monitoring with low-stock alerts
- **Multi-branch Reporting**: Centralized management across multiple locations

### 🏪 Multi-branch Operations
- **3 Locations**: Oslob Main, Bohol Branch, Dumaguete Branch
- **Branch-specific Inventory**: Independent stock management per location
- **Centralized User Management**: Owner oversight across all branches

## 🛠️ Technology Stack

- **Backend**: Laravel 11 (PHP 8.2+)
- **Frontend**: Vue 3 + Inertia.js + TailwindCSS
- **Database**: PostgreSQL (Supabase Cloud)
- **Authentication**: Laravel Breeze + Spatie Permission
- **Development**: Vite for asset compilation
- **Additional**: Chart.js, QR codes, PDF generation

## 📋 Requirements

- PHP 8.2 or higher
- Composer
- Node.js 18+ and npm
- PostgreSQL database
- Git

## ⚡ Quick Start

### 1. Clone the Repository
```bash
git clone https://github.com/your-username/icys-simplicitea-pos.git
cd icys-simplicitea-pos
```

### 2. Install Dependencies
```bash
# Install PHP dependencies
composer install

# Install Node.js dependencies
npm install
```

### 3. Environment Setup
```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 4. Database Configuration
Update your `.env` file with your database credentials:
```env
DB_CONNECTION=pgsql
DB_HOST=your-database-host
DB_PORT=5432
DB_DATABASE=your-database-name
DB_USERNAME=your-database-user
DB_PASSWORD=your-database-password
```

### 5. Database Setup
```bash
# Run migrations
php artisan migrate

# Seed with sample data
php artisan db:seed
```

### 6. Build Assets
```bash
# Development
npm run dev

# Production
npm run build
```

### 7. Start Development Server
```bash
php artisan serve
```

Visit `http://localhost:8000` to access the application.

## 🧪 Test Credentials

### Owner Access
- **Email**: `owner@icysimplicitea.com`
- **Password**: `password123`
- **Permissions**: Full system access and user management

### Supervisor Access  
- **Email**: `maria.santos@icysimplicitea.com`
- **Password**: `supervisor123` 
- **Permissions**: Inventory and reporting access

### Cashier Access
- **Email**: `john.doe@icysimplicitea.com`
- **Password**: `cashier123`
- **Permissions**: POS transaction access

## 📊 Sample Data

The system comes pre-loaded with:
- **3 Branches**: Complete with realistic business information
- **8 Product Categories**: Iced Tea, Hot Tea, Milk Tea, Fruit Tea, Coffee, Smoothies, Snacks, Add-ons
- **17+ Menu Items**: Full tea shop catalog with variations and pricing
- **10 Users**: Distributed across roles and branches
- **30+ Permissions**: Granular access control system

## 🗂️ Project Structure

```
icys-simplicitea-pos/
├── app/
│   ├── Http/Controllers/
│   │   └── POS/
│   │       └── SaleController.php
│   ├── Models/
│   │   ├── Branch.php
│   │   ├── Category.php
│   │   ├── Product.php
│   │   ├── Sale.php
│   │   ├── SaleItem.php
│   │   ├── InventoryLog.php
│   │   └── User.php
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   ├── js/
│   │   └── Pages/
│   │       ├── Dashboard.vue
│   │       └── POS/
│   │           ├── Index.vue
│   │           └── Receipt.vue
│   └── views/
└── routes/
    └── web.php
```

## 🚀 Development Workflow

### Running the Application
```bash
# Start Laravel server
php artisan serve

# Start Vite development server (separate terminal)
npm run dev
```

### Available Artisan Commands
```bash
# Clear all caches
php artisan optimize:clear

# Fresh database with sample data
php artisan migrate:fresh --seed

# Check routes
php artisan route:list
```

## 🔧 API Endpoints

### POS Operations
- `POST /api/pos/sales` - Process new sale transaction
- `GET /api/pos/sales/{sale}/receipt` - Generate receipt

### Test Endpoints
- `GET /test-data` - View sample data (JSON)
- `GET /status` - System status and diagnostics

## 🏢 Business Logic

### Sales Flow
1. **Product Selection**: Browse categories or search products
2. **Cart Management**: Add items with quantity adjustments
3. **Payment Processing**: Select payment method and amount
4. **Inventory Update**: Automatic stock reduction
5. **Receipt Generation**: Print or view transaction receipt
6. **Audit Logging**: Complete transaction history

### Role Permissions
- **Owner**: Complete system access, user management, all reporting
- **Supervisor**: Inventory management, branch reporting, staff oversight  
- **Cashier**: POS operations, basic transaction access

## 🔒 Security Features

- **CSRF Protection**: Laravel's built-in CSRF token validation
- **Session Management**: Database-driven session storage
- **Password Hashing**: bcrypt password encryption
- **Role Validation**: Middleware-protected routes
- **Input Sanitization**: Laravel's request validation

## 📈 Future Enhancements

- [ ] Advanced Analytics Dashboard
- [ ] Customer Management System
- [ ] Loyalty Program Integration
- [ ] Mobile App (React Native)
- [ ] Advanced Inventory Features
- [ ] Third-party Payment Gateways
- [ ] Barcode Scanning
- [ ] Multi-currency Support

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## 📄 License

This project is proprietary software developed for Icy's Simplicitea business operations.

## 📞 Support

For support, email: jadelangni@example.com

## 🙏 Acknowledgments

- Laravel Framework
- Vue.js Community  
- TailwindCSS Team
- Supabase for database hosting
- All open-source contributors

---

**Built with ❤️ for Icy's Simplicitea** | *Refreshing the way business operates*

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
