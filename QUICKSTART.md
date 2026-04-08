# Quick Start Guide

Get your Inventory Management System with ARIMA Forecasting up and running in minutes!

## Prerequisites Checklist

- ✅ PHP 8.1+ installed
- ✅ Composer installed
- ✅ Python 3.8+ installed
- ✅ Node.js & npm installed
- ✅ MySQL/SQLite database available

## Step-by-Step Setup

### Step 1: Install Laravel Dependencies
```bash
composer install
```

### Step 2: Configure Environment
```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Configure database in .env file
# Update DB_CONNECTION, DB_DATABASE, etc.
```

### Step 3: Run Database Migrations
```bash
php artisan migrate
php artisan db:seed
```

This creates all tables and adds sample data.

### Step 4: Setup Python Forecasting Service

**On Linux/Mac:**
```bash
chmod +x setup_forecasting.sh
./setup_forecasting.sh
```

**On Windows:**
```bash
setup_forecasting.bat
```

**Manual Setup:**
```bash
cd forecasting_service
python3 -m venv venv
source venv/bin/activate  # Windows: venv\Scripts\activate
pip install -r requirements.txt
```

### Step 5: Compile Assets
```bash
npm install
npm run dev
```

### Step 6: Start the Server
```bash
php artisan serve
```

Visit: http://localhost:8000

## Default Login Credentials

**Admin User:**
```
Email: admin@example.com
Password: password
Role: Admin
```

**Cashier User:**
```
Email: cashier@example.com
Password: password
Role: Cashier
```

## Quick Test

### Test Inventory Management
1. Login as Admin
2. Go to Dashboard
3. Open Inventory popup
4. Add new item with barcode

### Test Barcode Scanner
1. Login as Cashier
2. Navigate to Cashier Scanner
3. Enter any barcode
4. Process test transaction

### Test ARIMA Forecasting
1. Login as Admin
2. Go to Reports
3. Click "Generate Forecast"
4. View forecast results

## API Quick Tests

```bash
# Test forecast
curl http://localhost:8000/api/reports/forecast/1

# Test expiring items
curl http://localhost:8000/api/reports/expiring-items

# Test reorder recommendations
curl http://localhost:8000/api/reports/reorder-recommendations
```

## Troubleshooting

### "Cannot connect to database"
→ Check `.env` database credentials

### "Python not found"
→ Install Python 3.8+ and add to PATH

### "Dependencies missing"
→ Run `composer install` and `pip install -r requirements.txt`

### "Forecast not working"
→ Verify Python service is running: `cd forecasting_service && python arima_forecaster.py`

## Next Steps

1. 📚 Read `FORECASTING_IMPLEMENTATION.md` for detailed guide
2. 📝 Review `IMPLEMENTATION_SUMMARY.md` for complete overview
3. 🔍 Explore `forecasting_service/README.md` for Python service docs
4. 🎯 Test all features in the Reports section

## Support

Check logs: `tail -f storage/logs/laravel.log`

Happy forecasting! 🚀

