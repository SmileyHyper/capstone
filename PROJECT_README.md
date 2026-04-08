# 📦 Jeanel's Store - Web-Based Inventory Management System

A comprehensive inventory management system with **ARIMA forecasting**, barcode scanning, expiration tracking, and real-time reporting.

## ✨ Features

### 🎯 Core Objectives (All Implemented)

✅ **Web-Based Inventory Management** - Real-time tracking and monitoring  
✅ **Barcode-Based Expiration Tracking** - 72-hour alert notifications  
✅ **ARIMA Forecasting Module** - Python-powered time series predictions  
✅ **Sales Information Database** - Complete transaction tracking  
✅ **Secure Access & Reporting** - Role-based access with comprehensive reports  

### 🚀 Key Capabilities

- 📊 **ARIMA Forecasting** - Predict future inventory needs using Python
- 📱 **Barcode Scanning** - Handheld scanner optimized interface
- ⏰ **Expiration Alerts** - Automated 72-hour warnings
- 📈 **Smart Reordering** - AI-powered recommendations
- 💰 **Sales Analytics** - Transaction tracking and reporting
- 🔐 **User Management** - Admin and Cashier roles
- 📦 **Category Management** - Flexible categories and subcategories

## 🏗️ Technology Stack

**Backend:**
- Laravel 10+ (PHP 8.1+)
- MySQL/SQLite Database
- Eloquent ORM

**Forecasting Engine:**
- Python 3.8+ with ARIMA
- Statsmodels, Pandas, NumPy
- Time series analysis

**Frontend:**
- Blade Templates
- Tailwind CSS
- JavaScript (Vanilla)
- Chart.js

## 🚀 Quick Start

### 1. Install Dependencies

```bash
# PHP dependencies
composer install

# Node dependencies
npm install

# Python dependencies
chmod +x setup_forecasting.sh && ./setup_forecasting.sh  # Linux/Mac
# OR
setup_forecasting.bat  # Windows
```

### 2. Setup Database

```bash
# Configure .env file
cp .env.example .env
php artisan key:generate

# Run migrations
php artisan migrate
php artisan db:seed
```

### 3. Start Server

```bash
php artisan serve
npm run dev
```

### 4. Access System

```
URL: http://localhost:8000
Admin: admin@example.com / password
Cashier: cashier@example.com / password
```

## 📚 Documentation

- **[QUICKSTART.md](QUICKSTART.md)** - Get started in 5 minutes
- **[FORECASTING_IMPLEMENTATION.md](FORECASTING_IMPLEMENTATION.md)** - Forecasting guide
- **[IMPLEMENTATION_SUMMARY.md](IMPLEMENTATION_SUMMARY.md)** - Complete overview
- **[forecasting_service/README.md](forecasting_service/README.md)** - Python service
- **[BARCODE_SCANNER_IMPLEMENTATION.md](BARCODE_SCANNER_IMPLEMENTATION.md)** - Scanner guide

## 📊 API Endpoints

### Forecasting
```bash
GET /api/reports/forecast/{id}              # Single item forecast
GET /api/reports/forecast-batch             # Batch forecasts
GET /api/reports/forecast-summary           # Summary statistics
GET /api/reports/forecasting-report         # Comprehensive report
```

### Reports
```bash
GET /api/reports/expiring-items             # 72-hour expiring items
GET /api/reports/reorder-recommendations    # Reorder suggestions
```

## 🔬 ARIMA Forecasting

Advanced time series forecasting using **ARIMA (AutoRegressive Integrated Moving Average)**:

- **Automatic Optimization** - Grid search for best parameters
- **Confidence Intervals** - Upper/lower bounds
- **Reorder Recommendations** - Smart inventory suggestions
- **Trend Analysis** - Increasing/decreasing demand
- **Urgency Assessment** - High/medium/low priority

**Minimum Requirements:** 10 historical sales data points

## 🎯 Categories

Flexible category system with 6 main categories and subcategories:

- Cooking Essentials
- Canned Goods
- Milk & Baby Needs
- Frozen Goods
- Alcoholic Drinks
- Snacks & Light Meals (with subcategories)

## 🔒 Security

- Authentication required
- CSRF protection
- Input validation
- SQL injection prevention
- Role-based access control

## 📝 License

Built with Laravel (MIT License). Uses:
- **Statsmodels** (BSD)
- **Pandas** (BSD)
- **NumPy** (BSD)

## 🤝 Support

Check logs: `storage/logs/laravel.log`  
Documentation: See markdown files in project root

---

**Built with ❤️ using Laravel & Python**

