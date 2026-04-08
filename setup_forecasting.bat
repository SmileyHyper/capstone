@echo off
REM Setup script for ARIMA Forecasting Service (Windows)
REM This script sets up the Python environment for the forecasting service

echo ==================================================
echo ARIMA Forecasting Service Setup
echo ==================================================
echo.

REM Check if Python is installed
python --version >nul 2>&1
if errorlevel 1 (
    echo [ERROR] Python is not installed. Please install Python 3.8 or higher.
    pause
    exit /b 1
)

echo [OK] Python found:
python --version
echo.

REM Navigate to forecasting service directory
cd /d "%~dp0\forecasting_service"

REM Create virtual environment
echo Creating virtual environment...
python -m venv venv

if errorlevel 1 (
    echo [ERROR] Failed to create virtual environment
    pause
    exit /b 1
)

echo [OK] Virtual environment created
echo.

REM Activate virtual environment
echo Activating virtual environment...
call venv\Scripts\activate.bat

if errorlevel 1 (
    echo [ERROR] Failed to activate virtual environment
    pause
    exit /b 1
)

echo [OK] Virtual environment activated
echo.

REM Upgrade pip
echo Upgrading pip...
python -m pip install --upgrade pip

REM Install dependencies
echo Installing dependencies...
pip install -r requirements.txt

if errorlevel 1 (
    echo [ERROR] Failed to install dependencies
    pause
    exit /b 1
)

echo [OK] Dependencies installed successfully
echo.

REM Test the service
echo Testing forecasting service...
echo { "operation": "forecast", "sales_data": [{"date": "2024-12-01", "quantity": 10}, {"date": "2024-12-02", "quantity": 12}, {"date": "2024-12-03", "quantity": 15}, {"date": "2024-12-04", "quantity": 14}, {"date": "2024-12-05", "quantity": 16}, {"date": "2024-12-06", "quantity": 13}, {"date": "2024-12-07", "quantity": 18}, {"date": "2024-12-08", "quantity": 15}, {"date": "2024-12-09", "quantity": 17}, {"date": "2024-12-10", "quantity": 16}, {"date": "2024-12-11", "quantity": 19}, {"date": "2024-12-12", "quantity": 15}], "forecast_days": 7, "current_stock": 100 } | python arima_forecaster.py > forecast_test.json 2>&1

findstr /C:"success.*true" forecast_test.json >nul 2>&1
if not errorlevel 1 (
    echo [OK] Forecasting service test successful!
    echo.
) else (
    echo [WARNING] Test returned errors. Check forecast_test.json for details.
    echo.
)

del /Q forecast_test.json >nul 2>&1

echo ==================================================
echo Setup Complete!
echo ==================================================
echo.
echo Next Steps:
echo   1. The forecasting service is ready to use
echo   2. Test the Laravel API: http://localhost:8000/api/reports/forecast/1
echo   3. View forecasts in Reports page: /reports
echo.
echo Documentation:
echo   - See forecasting_service\README.md for details
echo   - See FORECASTING_IMPLEMENTATION.md for full guide
echo.

pause

