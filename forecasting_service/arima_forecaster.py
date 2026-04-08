#!/usr/bin/env python3
"""
ARIMA-based Inventory Forecasting Service
Analyzes historical sales data to predict future inventory needs
"""

import json
import sys
import pandas as pd
import numpy as np
from datetime import datetime, timedelta
from statsmodels.tsa.arima.model import ARIMA
from statsmodels.tools.sm_exceptions import ConvergenceWarning
import warnings
warnings.filterwarnings('ignore')

class ARIMAForecaster:
    """ARIMA-based forecasting for inventory management"""
    
    def __init__(self):
        self.min_data_points = 10  # Minimum data points for ARIMA
        self.max_p = 3  # Maximum autoregressive order
        self.max_d = 2  # Maximum differencing order
        self.max_q = 3  # Maximum moving average order
    
    def prepare_time_series(self, sales_data):
        """
        Convert sales data to daily time series
        
        Args:
            sales_data: List of dictionaries with 'date' and 'quantity' keys
            
        Returns:
            pandas.Series with datetime index
        """
        df = pd.DataFrame(sales_data)
        
        # Convert date column to datetime
        df['date'] = pd.to_datetime(df['date'])
        df = df.sort_values('date')
        
        # Group by date and sum quantities
        daily_sales = df.groupby('date')['quantity'].sum().reset_index()
        daily_sales.set_index('date', inplace=True)
        
        # Fill missing dates with 0
        date_range = pd.date_range(
            start=daily_sales.index.min(),
            end=daily_sales.index.max(),
            freq='D'
        )
        daily_sales = daily_sales.reindex(date_range, fill_value=0)
        
        return daily_sales['quantity']
    
    def find_best_arima_parameters(self, time_series):
        """
        Find optimal ARIMA parameters using grid search
        
        Args:
            time_series: pandas.Series with daily sales data
            
        Returns:
            Tuple of (p, d, q) parameters
        """
        best_aic = np.inf
        best_params = (1, 1, 1)
        
        # Grid search for best parameters
        for p in range(0, self.max_p + 1):
            for d in range(0, self.max_d + 1):
                for q in range(0, self.max_q + 1):
                    try:
                        model = ARIMA(time_series, order=(p, d, q))
                        fitted_model = model.fit()
                        
                        if fitted_model.aic < best_aic:
                            best_aic = fitted_model.aic
                            best_params = (p, d, q)
                    except:
                        continue
        
        return best_params
    
    def forecast(self, sales_data, forecast_days=30):
        """
        Generate ARIMA forecast for given sales data
        
        Args:
            sales_data: List of dictionaries with 'date' and 'quantity' keys
            forecast_days: Number of days to forecast ahead
            
        Returns:
            Dictionary with forecast results and statistics
        """
        try:
            # Check if we have enough data
            if len(sales_data) < self.min_data_points:
                return {
                    'success': False,
                    'error': f'Insufficient data points. Need at least {self.min_data_points}, got {len(sales_data)}',
                    'forecast': [],
                    'confidence': 0
                }
            
            # Prepare time series
            time_series = self.prepare_time_series(sales_data)
            
            # Find best ARIMA parameters
            p, d, q = self.find_best_arima_parameters(time_series)
            
            # Fit ARIMA model
            model = ARIMA(time_series, order=(p, d, q))
            fitted_model = model.fit()
            
            # Generate forecast
            forecast_result = fitted_model.forecast(steps=forecast_days)
            forecast_conf_int = fitted_model.get_forecast(steps=forecast_days).conf_int()
            
            # Calculate confidence level (based on forecast variance)
            forecast_mean = forecast_result.values
            forecast_std = np.sqrt(np.diag(fitted_model.get_forecast(steps=forecast_days).cov()))
            confidence = min(95, max(50, 100 - (forecast_std.mean() / forecast_mean.mean() * 100)))
            
            # Generate future dates
            last_date = time_series.index[-1]
            future_dates = pd.date_range(
                start=last_date + timedelta(days=1),
                periods=forecast_days,
                freq='D'
            )
            
            # Prepare forecast results
            forecast_data = []
            for i, date in enumerate(future_dates):
                forecast_data.append({
                    'date': date.strftime('%Y-%m-%d'),
                    'forecasted_quantity': round(float(forecast_mean[i]), 2),
                    'upper_bound': round(float(forecast_conf_int.iloc[i]['upper quantity']), 2),
                    'lower_bound': round(float(forecast_conf_int.iloc[i]['lower quantity']), 2)
                })
            
            # Calculate statistics
            historical_mean = float(time_series.mean())
            forecast_mean_total = float(forecast_mean.mean())
            trend = 'increasing' if forecast_mean_total > historical_mean else 'decreasing'
            
            return {
                'success': True,
                'forecast': forecast_data,
                'parameters': {'p': p, 'd': d, 'q': q},
                'confidence': round(confidence, 2),
                'historical_mean': round(historical_mean, 2),
                'forecast_mean': round(forecast_mean_total, 2),
                'trend': trend,
                'forecast_period_days': forecast_days,
                'data_points_used': len(time_series)
            }
            
        except Exception as e:
            return {
                'success': False,
                'error': str(e),
                'forecast': [],
                'confidence': 0
            }
    
    def calculate_reorder_recommendations(self, forecast_data, current_stock, minimum_stock=0):
        """
        Calculate reorder recommendations based on forecast
        
        Args:
            forecast_data: Forecast result from forecast method
            current_stock: Current stock level
            minimum_stock: Minimum stock threshold
            
        Returns:
            Dictionary with reorder recommendations
        """
        if not forecast_data['success']:
            return {
                'should_reorder': False,
                'recommended_quantity': 0,
                'reason': forecast_data.get('error', 'Forecast failed')
            }
        
        # Calculate total forecasted demand
        total_forecasted = sum(item['forecasted_quantity'] for item in forecast_data['forecast'])
        
        # Calculate reorder quantity with safety buffer
        safety_buffer = total_forecasted * 0.2  # 20% safety buffer
        recommended_stock = total_forecasted + safety_buffer + minimum_stock
        reorder_quantity = max(0, recommended_stock - current_stock)
        
        # Determine urgency
        days_until_empty = 0
        running_total = 0
        for item in forecast_data['forecast']:
            running_total += item['forecasted_quantity']
            if running_total >= current_stock:
                days_until_empty = days_until_empty + 1
                break
            days_until_empty += 1
        
        urgency = 'high' if days_until_empty <= 7 else 'medium' if days_until_empty <= 14 else 'low'
        
        return {
            'should_reorder': reorder_quantity > 0,
            'recommended_quantity': round(reorder_quantity, 0),
            'total_forecasted_demand': round(total_forecasted, 2),
            'current_stock': current_stock,
            'estimated_days_until_empty': days_until_empty if days_until_empty <= forecast_data['forecast_period_days'] else None,
            'urgency': urgency,
            'forecast_confidence': forecast_data['confidence']
        }

def main():
    """Main entry point for the forecasting service"""
    try:
        # Read input from stdin
        input_data = json.load(sys.stdin)
        
        # Initialize forecaster
        forecaster = ARIMAForecaster()
        
        # Determine operation
        operation = input_data.get('operation', 'forecast')
        
        if operation == 'forecast':
            sales_data = input_data.get('sales_data', [])
            forecast_days = input_data.get('forecast_days', 30)
            
            # Generate forecast
            forecast_result = forecaster.forecast(sales_data, forecast_days)
            
            # If reorder recommendations requested
            if 'current_stock' in input_data:
                current_stock = input_data.get('current_stock', 0)
                minimum_stock = input_data.get('minimum_stock', 0)
                
                reorder_recommendations = forecaster.calculate_reorder_recommendations(
                    forecast_result,
                    current_stock,
                    minimum_stock
                )
                
                forecast_result['reorder_recommendations'] = reorder_recommendations
            
            # Output result
            print(json.dumps(forecast_result, indent=2))
            
        else:
            print(json.dumps({
                'success': False,
                'error': f'Unknown operation: {operation}'
            }))
    
    except json.JSONDecodeError:
        print(json.dumps({
            'success': False,
            'error': 'Invalid JSON input'
        }))
    except Exception as e:
        print(json.dumps({
            'success': False,
            'error': str(e)
        }))

if __name__ == '__main__':
    main()

