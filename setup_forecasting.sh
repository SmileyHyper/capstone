#!/bin/bash

# Setup script for ARIMA Forecasting Service
# This script sets up the Python environment for the forecasting service

echo "=================================================="
echo "ARIMA Forecasting Service Setup"
echo "=================================================="
echo ""

# Check if Python is installed
if ! command -v python3 &> /dev/null; then
    echo "❌ Python 3 is not installed. Please install Python 3.8 or higher."
    exit 1
fi

echo "✅ Python found: $(python3 --version)"
echo ""

# Navigate to forecasting service directory
cd "$(dirname "$0")/forecasting_service"

# Create virtual environment
echo "Creating virtual environment..."
python3 -m venv venv

if [ $? -ne 0 ]; then
    echo "❌ Failed to create virtual environment"
    exit 1
fi

echo "✅ Virtual environment created"
echo ""

# Activate virtual environment
echo "Activating virtual environment..."
source venv/bin/activate

if [ $? -ne 0 ]; then
    echo "❌ Failed to activate virtual environment"
    exit 1
fi

echo "✅ Virtual environment activated"
echo ""

# Upgrade pip
echo "Upgrading pip..."
pip install --upgrade pip

# Install dependencies
echo "Installing dependencies..."
pip install -r requirements.txt

if [ $? -ne 0 ]; then
    echo "❌ Failed to install dependencies"
    exit 1
fi

echo "✅ Dependencies installed successfully"
echo ""

# Test the service
echo "Testing forecasting service..."
echo '{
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
}' | python arima_forecaster.py > /tmp/forecast_test.json 2>&1

if grep -q "success.*true" /tmp/forecast_test.json; then
    echo "✅ Forecasting service test successful!"
    echo ""
    echo "Sample output:"
    cat /tmp/forecast_test.json | python -m json.tool 2>/dev/null | head -n 20
    echo ""
else
    echo "⚠️  Test returned errors:"
    cat /tmp/forecast_test.json
    echo ""
    echo "The service may still work, but there might be dependency issues."
fi

echo ""
echo "=================================================="
echo "Setup Complete!"
echo "=================================================="
echo ""
echo "📝 Next Steps:"
echo "   1. The forecasting service is ready to use"
echo "   2. Test the Laravel API: curl http://localhost:8000/api/reports/forecast/1"
echo "   3. View forecasts in Reports page: /reports"
echo ""
echo "📚 Documentation:"
echo "   - See forecasting_service/README.md for details"
echo "   - See FORECASTING_IMPLEMENTATION.md for full guide"
echo ""

