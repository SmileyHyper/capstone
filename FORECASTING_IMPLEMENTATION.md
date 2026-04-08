# Forecasting Implementation Guide

This guide explains how to implement the ARIMA-based forecasting system in your inventory management application.

## Overview

The forecasting system integrates Python's ARIMA model with Laravel to provide intelligent inventory predictions and reorder recommendations.

## Objectives Implemented

### 1. ✅ Web-Based Inventory Management System
- Real-time tracking and monitoring of stock levels
- Completed: Full inventory management with barcode scanning

### 2. ✅ Barcode-Based Expiration Tracking  
- Alert notifications for expiring items
- Completed: Expiration tracking with 72-hour alerts

### 3. ✅ Forecasting Module with ARIMA
- Algorithm-based prediction for future inventory needs
- Completed: ARIMA model with automatic parameter optimization

### 4. ✅ Sales Information Database
- Transaction data recording and sales reports
- Completed: Full sales tracking with detailed analytics

### 5. ✅ Secure Access and Reporting
- Multiple user roles and reporting tools
- Completed: Admin/Cashier roles with comprehensive reports

## System Architecture

```
┌─────────────────────────────────────────────────────────────┐
│                      Laravel Application                    │
│                                                             │
│  ┌────────────────┐         ┌──────────────────────┐      │
│  │  Controllers   │────────▶│  ForecastingService  │      │
│  │  (Reports API) │         │   (PHP Service)      │      │
│  └────────────────┘         └──────────┬───────────┘      │
│                                          │                  │
│                                          │ JSON + Process   │
└──────────────────────────────────────────┼──────────────────┘
                                           │
                                           ▼
┌─────────────────────────────────────────────────────────────┐
│                    Python Service                           │
│  ┌──────────────────────────────────────────────────────┐  │
│  │         ARIMA Forecaster (Python)                    │  │
│  │  - Time Series Analysis                              │  │
│  │  - Parameter Optimization                            │  │
│  │  - Forecast Generation                               │  │
│  │  - Reorder Recommendations                           │  │
│  └──────────────────────────────────────────────────────┘  │
└─────────────────────────────────────────────────────────────┘
```

## Setup Instructions

### Step 1: Install Python Dependencies

```bash
# Navigate to forecasting service directory
cd forecasting_service

# Create virtual environment (recommended)
python3 -m venv venv

# Activate virtual environment
# On Linux/Mac:
source venv/bin/activate
# On Windows:
venv\Scripts\activate

# Install dependencies
pip install -r requirements.txt
```

### Step 2: Configure Python Path (Optional)

If Python is not in your system PATH, edit `app/Services/ForecastingService.php`:

```php
private function findPythonCommand(): string
{
    // Add custom paths
    $customPaths = [
        'C:\\Python39\\python.exe',  // Windows example
        '/usr/local/bin/python3',     // Mac/Linux example
        'python3',
        'python'
    ];
    
    foreach ($customPaths as $cmd) {
        if (is_executable($cmd)) {
            return $cmd;
        }
    }
    
    throw new \Exception('Python not found');
}
```

### Step 3: Make Python Script Executable

```bash
chmod +x forecasting_service/arima_forecaster.py
```

### Step 4: Run Migration (if not done already)

```bash
php artisan migrate
```

## API Endpoints

### 1. Single Item Forecast

**Endpoint:** `GET /api/reports/forecast/{inventoryId}`

**Parameters:**
- `forecast_days` (optional): Number of days to forecast (7-90, default: 30)

**Example:**
```bash
curl "http://localhost:8000/api/reports/forecast/1?forecast_days=30"
```

**Response:**
```json
{
  "success": true,
  "forecast": [...],
  "parameters": {"p": 1, "d": 1, "q": 1},
  "confidence": 87.5,
  "inventory": {...},
  "reorder_recommendations": {...}
}
```

### 2. Batch Forecast

**Endpoint:** `GET /api/reports/forecast-batch`

**Parameters:**
- `forecast_days` (optional): Number of days to forecast

**Example:**
```bash
curl "http://localhost:8000/api/reports/forecast-batch?forecast_days=30"
```

Returns forecasts for all items that need reordering, sorted by urgency.

### 3. Forecast Summary

**Endpoint:** `GET /api/reports/forecast-summary`

**Parameters:**
- `lookback_days` (optional): Days of historical data to analyze (default: 90)

**Example:**
```bash
curl "http://localhost:8000/api/reports/forecast-summary?lookback_days=90"
```

### 4. Comprehensive Report

**Endpoint:** `GET /api/reports/forecasting-report`

**Parameters:**
- `forecast_days` (optional): Number of days to forecast

**Example:**
```bash
curl "http://localhost:8000/api/reports/forecasting-report?forecast_days=30"
```

Combines low stock alerts with ARIMA forecasts.

## Integration with Frontend

### JavaScript Example

```javascript
// Fetch forecast for item
async function getForecast(inventoryId) {
    const response = await fetch(`/api/reports/forecast/${inventoryId}`);
    const data = await response.json();
    
    if (data.success) {
        console.log('Forecast:', data.forecast);
        console.log('Reorder:', data.reorder_recommendations);
    }
}

// Batch forecast
async function getBatchForecast() {
    const response = await fetch('/api/reports/forecast-batch');
    const data = await response.json();
    
    data.data.forEach(item => {
        console.log(`${item.name}: ${item.reorder_recommendations.urgency}`);
    });
}
```

## How It Works

### 1. Data Collection

The service retrieves historical sales data from the `sale_items` table:
- Groups by date
- Fills missing dates with 0
- Creates time series for analysis

### 2. Model Selection

ARIMA parameters are selected via grid search:
- Tests combinations of (p, d, q)
- Selects model with lowest AIC
- Handles non-stationary data automatically

### 3. Forecast Generation

Generates:
- Point forecasts for each day
- Confidence intervals (upper/lower bounds)
- Trend identification (increasing/decreasing)

### 4. Reorder Recommendations

Calculates:
- Total forecasted demand
- Safety buffer (20% of forecast)
- Days until stockout
- Urgency level (high/medium/low)

### 5. Risk Assessment

Factors:
- Forecast confidence
- Historical variance
- Current stock level
- Minimum stock threshold

## Performance Optimization

### Caching

Cache forecast results to reduce computation:

```php
// In ForecastingService.php
use Illuminate\Support\Facades\Cache;

public function forecast($inventoryId, $forecastDays, ...)
{
    $cacheKey = "forecast_{$inventoryId}_{$forecastDays}";
    
    return Cache::remember($cacheKey, now()->addHours(12), function() use ($inventoryId, $forecastDays) {
        // Run forecast
    });
}
```

### Queue Processing

For batch forecasts, use queues:

```php
dispatch(new GenerateForecastJob($inventoryIds));
```

### Database Indexing

Ensure indexes on sale_items:

```php
Schema::table('sale_items', function (Blueprint $table) {
    $table->index(['inventory_id', 'created_at']);
});
```

## Testing

### Test Python Service Directly

```bash
cd forecasting_service

python3 arima_forecaster.py << 'EOF'
{
  "operation": "forecast",
  "sales_data": [
    {"date": "2024-12-01", "quantity": 10},
    {"date": "2024-12-02", "quantity": 12},
    {"date": "2024-12-03", "quantity": 15},
    {"date": "2024-12-04", "quantity": 14},
    {"date": "2024-12-05", "quantity": 16},
    {"date": "2024-12-06", "quantity": 13},
    {"date": "2024-12-07", "quantity": 18},
    {"date": "2024-12-08", "quantity": 15},
    {"date": "2024-12-09", "quantity": 17},
    {"date": "2024-12-10", "quantity": 16},
    {"date": "2024-12-11", "quantity": 19},
    {"date": "2024-12-12", "quantity": 15}
  ],
  "forecast_days": 7,
  "current_stock": 100
}
EOF
```

### Test Laravel API

```bash
# Get sample inventory ID
php artisan tinker
>>> $inv = App\Models\Inventory::first();
>>> $inv->id;

# Test forecast
curl "http://localhost:8000/api/reports/forecast/1"
```

## Monitoring

### Logs

Check Laravel logs for errors:

```bash
tail -f storage/logs/laravel.log
```

### Performance Metrics

Track:
- Average forecast generation time
- Cache hit rate
- API response times
- Forecast accuracy (actual vs predicted)

## Troubleshooting

### "Python not found"

1. Check Python installation: `python3 --version`
2. Update PATH environment variable
3. Specify custom path in `ForecastingService.php`

### "Statsmodels import error"

```bash
pip install statsmodels --upgrade
```

### "Convergence warnings"

Normal for some data. The service continues with best available model.

### "Insufficient data"

Items with <10 sales: Use simple averaging in `reorderRecommendations` endpoint.

### "Timeout errors"

- Reduce forecast period
- Cache results
- Run asynchronously via queue

## Future Enhancements

1. **Multiple Models**: Support Prophet, Exponential Smoothing
2. **Seasonality Detection**: Identify seasonal patterns
3. **Exogenous Variables**: Include promotions, holidays
4. **Machine Learning**: Deep learning models for complex patterns
5. **Real-time Updates**: WebSocket for live forecasts
6. **Dashboard**: Visual forecast charts and trends

## Security Considerations

1. **Input Validation**: All API inputs validated
2. **Timeout Limits**: 5-minute max per forecast
3. **Error Handling**: Graceful degradation
4. **Logging**: Comprehensive error logging
5. **Rate Limiting**: Prevent abuse

## Support

For issues or questions:
1. Check logs in `storage/logs/laravel.log`
2. Review Python service README
3. Test Python service independently
4. Verify database connectivity
5. Check Python dependencies

## License

This implementation uses:
- **Laravel** (MIT License)
- **Statsmodels** (BSD License)
- **Pandas** (BSD License)
- **NumPy** (BSD License)

