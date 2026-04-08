# ARIMA Inventory Forecasting Service

This service provides ARIMA (Autoregressive Integrated Moving Average) time series forecasting for inventory management.

## Features

- **ARIMA Forecasting**: Uses advanced time series analysis to predict future inventory needs
- **Automatic Parameter Optimization**: Grid search to find optimal ARIMA (p, d, q) parameters
- **Reorder Recommendations**: Intelligent suggestions based on forecasted demand
- **Confidence Intervals**: Upper and lower bounds for forecast reliability
- **Trend Analysis**: Identifies increasing or decreasing demand patterns

## Installation

### Prerequisites

- Python 3.8 or higher
- pip (Python package manager)

### Install Dependencies

```bash
cd forecasting_service
pip install -r requirements.txt
```

Or using virtual environment (recommended):

```bash
cd forecasting_service
python3 -m venv venv
source venv/bin/activate  # On Windows: venv\Scripts\activate
pip install -r requirements.txt
```

## Usage

### Command Line

The service reads JSON from stdin and outputs JSON to stdout:

```bash
echo '{
  "operation": "forecast",
  "sales_data": [
    {"date": "2025-01-01", "quantity": 10},
    {"date": "2025-01-02", "quantity": 12},
    {"date": "2025-01-03", "quantity": 15}
  ],
  "forecast_days": 30,
  "current_stock": 100,
  "minimum_stock": 20
}' | python3 arima_forecaster.py
```

### Response Format

```json
{
  "success": true,
  "forecast": [
    {
      "date": "2025-02-01",
      "forecasted_quantity": 15.5,
      "upper_bound": 20.0,
      "lower_bound": 11.0
    }
  ],
  "parameters": {"p": 1, "d": 1, "q": 1},
  "confidence": 87.5,
  "historical_mean": 12.3,
  "forecast_mean": 14.8,
  "trend": "increasing",
  "forecast_period_days": 30,
  "data_points_used": 90,
  "reorder_recommendations": {
    "should_reorder": true,
    "recommended_quantity": 150,
    "total_forecasted_demand": 450,
    "estimated_days_until_empty": 25,
    "urgency": "medium"
  }
}
```

## API Integration

The service is integrated with Laravel and accessible via REST API:

- `GET /api/reports/forecast/{inventoryId}` - Forecast for specific item
- `GET /api/reports/forecast-batch` - Batch forecast for all items
- `GET /api/reports/forecast-summary` - Summary statistics
- `GET /api/reports/forecasting-report` - Comprehensive report

### Example API Request

```bash
curl http://localhost:8000/api/reports/forecast/1?forecast_days=30
```

## Configuration

### Minimum Data Points

The service requires at least 10 historical data points for reliable forecasting. Modify in `arima_forecaster.py`:

```python
self.min_data_points = 10  # Adjust as needed
```

### ARIMA Parameter Limits

Adjust the grid search bounds:

```python
self.max_p = 3  # Maximum autoregressive order
self.max_d = 2  # Maximum differencing order
self.max_q = 3  # Maximum moving average order
```

### Forecast Period

Default is 30 days. Maximum recommended: 90 days for reliable results.

## Performance Considerations

- **Grid Search**: Finding optimal parameters can take time for large datasets
- **Timeout**: Laravel service has 5-minute timeout per forecast
- **Batch Processing**: Consider running batch forecasts asynchronously via queue
- **Caching**: Forecast results can be cached to reduce computation

## Troubleshooting

### Python Not Found

Ensure Python is installed and in PATH:

```bash
python3 --version
```

Or specify path in `ForecastingService.php`:

```php
$pythonCommand = '/usr/bin/python3'; // Adjust path
```

### Dependencies Missing

Reinstall requirements:

```bash
pip install -r requirements.txt --upgrade
```

### Convergence Warnings

Normal for some parameter combinations. The service handles these gracefully.

### Insufficient Data

For items with less than 10 sales records, use simple average-based forecasting instead.

## Algorithm Details

### ARIMA Model

ARIMA (AutoRegressive Integrated Moving Average) is defined by three parameters:
- **p**: Autoregressive order (AR)
- **d**: Differencing order (integration)
- **q**: Moving average order (MA)

### Grid Search

The service tests all combinations of (p, d, q) up to max values and selects the model with lowest AIC (Akaike Information Criterion).

### Forecast Generation

Uses `statsmodels.tsa.arima.model.ARIMA` for:
1. Fitting the model to historical data
2. Generating point forecasts
3. Calculating confidence intervals

## References

- Statsmodels ARIMA: https://www.statsmodels.org/dev/generated/statsmodels.tsa.arima.model.ARIMA.html
- ARIMA Methodology: https://otexts.com/fpp3/arima.html

