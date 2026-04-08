@php($title = 'Reports & Forecasting - Jeanel\'s Store')
@php($page = 'Reports')
@extends('layouts.app')

@push('head')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
@endpush

@section('content')
    <!-- Top Navigation Bar -->
    <header class="bg-white border-b border-gray-200 px-6 py-4">
        <div class="flex items-center justify-between">
            <h2 class="text-2xl font-bold text-gray-800">Reports & Forecasting</h2>
            <div class="flex items-center space-x-4">
                <a href="{{ route('inventory.create') }}" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors flex items-center space-x-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    <span class="font-medium">Add New Product</span>
                </a>
                <button onclick="window.location.reload()" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                    Refresh All
                </button>
            </div>
        </div>
    </header>

    <!-- Reports Dashboard -->
    <div class="p-6 space-y-6 overflow-y-auto">
        <!-- Report Tabs -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
            <div class="border-b border-gray-200">
                <nav class="flex space-x-8 px-6" aria-label="Tabs">
                    <button onclick="showSection('forecasting')" class="border-blue-500 text-blue-600 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                        Forecasting
                    </button>
                    <button onclick="showSection('expiring')" class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                        Expiring Items
                    </button>
                    <button onclick="showSection('reorder')" class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                        Reorder Recommendations
                    </button>
                </nav>
            </div>
        </div>

        <!-- Forecasting Section -->
        <div id="forecasting-section" class="section">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h3 class="text-xl font-bold text-gray-800">ARIMA Inventory Forecasting</h3>
                        <p class="text-sm text-gray-600">Predict future inventory needs using time series analysis</p>
                    </div>
                    <div class="flex items-center space-x-3">
                        <select id="forecastDays" class="px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="7">7 Days</option>
                            <option value="14">14 Days</option>
                            <option value="30" selected>30 Days</option>
                            <option value="60">60 Days</option>
                            <option value="90">90 Days</option>
                        </select>
                        <button onclick="loadForecastReport()" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                            Generate Forecast
                        </button>
                    </div>
                </div>

                <!-- Loading State -->
                <div id="forecasting-loading" class="hidden flex items-center justify-center py-12">
                    <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
                    <span class="ml-2 text-gray-600">Generating forecasts...</span>
                </div>

                <!-- Forecast Results -->
                <div id="forecasting-results" class="hidden space-y-6">
                    <!-- Summary Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm text-blue-600 font-medium">Items Needing Reorder</p>
                                    <p id="reorder-count" class="text-2xl font-bold text-blue-800 mt-1">0</p>
                                </div>
                                <svg class="w-8 h-8 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2"></path>
                                </svg>
                            </div>
                        </div>

                        <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm text-green-600 font-medium">Forecast Accuracy</p>
                                    <p id="forecast-accuracy" class="text-2xl font-bold text-green-800 mt-1">0%</p>
                                </div>
                                <svg class="w-8 h-8 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                </svg>
                            </div>
                        </div>

                        <div class="bg-purple-50 border border-purple-200 rounded-lg p-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm text-purple-600 font-medium">Data Points Used</p>
                                    <p id="data-points" class="text-2xl font-bold text-purple-800 mt-1">0</p>
                                </div>
                                <svg class="w-8 h-8 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Forecast Table -->
                    <div class="overflow-hidden">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Item</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Current Stock</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Forecasted Demand</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Recommended Order</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Days Until Empty</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Urgency</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Confidence</th>
                                </tr>
                            </thead>
                            <tbody id="forecast-table-body" class="bg-white divide-y divide-gray-200">
                                <!-- Forecast items will be populated here -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Expiring Items Section -->
        <div id="expiring-section" class="section hidden">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h3 class="text-xl font-bold text-gray-800">Expiring Items</h3>
                        <p class="text-sm text-gray-600">Items expiring within the next 72 hours</p>
                    </div>
                    <button onclick="loadExpiringItems()" class="bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700 transition-colors">
                        Refresh
                    </button>
                </div>
                <div id="expiring-items-container">
                    <p class="text-center text-gray-500 py-8">Loading expiring items...</p>
                </div>
            </div>
        </div>

        <!-- Reorder Recommendations Section -->
        <div id="reorder-section" class="section hidden">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h3 class="text-xl font-bold text-gray-800">Reorder Recommendations</h3>
                        <p class="text-sm text-gray-600">What to order, when, and how much (simple average)</p>
                    </div>
                    <button onclick="loadReorderRecommendations()" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                        Refresh
                    </button>
                </div>
                <div id="reorder-recommendations-container">
                    <p class="text-center text-gray-500 py-8">Loading recommendations...</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Load initial data
        loadExpiringItems();
        loadReorderRecommendations();

        function showSection(section) {
            // Hide all sections
            document.querySelectorAll('.section').forEach(s => s.classList.add('hidden'));
            document.querySelectorAll('.section').forEach(s => s.classList.remove('flex', 'block'));
            
            // Show selected section
            const selectedSection = document.getElementById(section + '-section');
            if (selectedSection) {
                selectedSection.classList.remove('hidden');
                selectedSection.classList.add('block');
            }
        }

        async function loadForecastReport() {
            const forecastDays = document.getElementById('forecastDays').value;
            const loading = document.getElementById('forecasting-loading');
            const results = document.getElementById('forecasting-results');
            
            loading.classList.remove('hidden');
            results.classList.add('hidden');
            
            try {
                const response = await fetch(`/api/reports/forecasting-report?forecast_days=${forecastDays}`);
                const data = await response.json();
                
                if (data.success) {
                    // Update summary cards
                    document.getElementById('reorder-count').textContent = data.items_needing_reorder || 0;
                    document.getElementById('data-points').textContent = data.summary?.items_with_enough_data || 0;
                    
                    // Render forecast table
                    renderForecastTable(data.low_stock_forecasts || []);
                    
                    loading.classList.add('hidden');
                    results.classList.remove('hidden');
                } else {
                    alert('Failed to load forecast: ' + (data.error || 'Unknown error'));
                    loading.classList.add('hidden');
                }
            } catch (error) {
                console.error('Forecast error:', error);
                alert('Error loading forecast');
                loading.classList.add('hidden');
            }
        }

        function renderForecastTable(forecasts) {
            const tbody = document.getElementById('forecast-table-body');
            
            if (forecasts.length === 0) {
                tbody.innerHTML = '<tr><td colspan="7" class="px-6 py-8 text-center text-gray-500">No items need reordering based on forecasts</td></tr>';
                return;
            }
            
            tbody.innerHTML = forecasts.map(item => {
                const forecast = item.forecast;
                const reorder = forecast.reorder_recommendations || {};
                const urgency = reorder.urgency || 'low';
                const urgencyColors = {
                    high: 'bg-red-100 text-red-800',
                    medium: 'bg-yellow-100 text-yellow-800',
                    low: 'bg-green-100 text-green-800'
                };
                
                return `
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="font-medium text-gray-900">${item.inventory.name}</div>
                            <div class="text-sm text-gray-500">${item.inventory.barcode}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            ${item.inventory.current_stock}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            ${reorder.total_forecasted_demand || 'N/A'}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-blue-900">
                            ${reorder.recommended_quantity || 0}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            ${reorder.estimated_days_until_empty || 'N/A'}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full ${urgencyColors[urgency]}">
                                ${urgency.toUpperCase()}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            ${forecast.confidence || 0}%
                        </td>
                    </tr>
                `;
            }).join('');
        }

        async function loadExpiringItems() {
            const container = document.getElementById('expiring-items-container');
            container.innerHTML = '<p class="text-center text-gray-500 py-8">Loading...</p>';
            
            try {
                const response = await fetch('/api/reports/expiring-items');
                const data = await response.json();
                
                if (data.success && data.count > 0) {
                    container.innerHTML = `
                        <div class="space-y-3">
                            ${data.data.map(item => `
                                <div class="flex items-center justify-between p-4 bg-red-50 border border-red-200 rounded-lg">
                                    <div>
                                        <div class="font-medium text-gray-900">${item.name}</div>
                                        <div class="text-sm text-gray-600">Expires in ${item.days_until_expiry} days | ${item.current_stock} units left</div>
                                    </div>
                                    <span class="text-red-800 font-medium">
                                        ${item.hours_until_expiry <= 24 ? 'URGENT' : 'SOON'}
                                    </span>
                                </div>
                            `).join('')}
                        </div>
                    `;
                } else {
                    container.innerHTML = '<p class="text-center text-gray-500 py-8">No items expiring soon</p>';
                }
            } catch (error) {
                container.innerHTML = '<p class="text-center text-red-500 py-8">Error loading expiring items</p>';
            }
        }

        async function loadReorderRecommendations() {
            const container = document.getElementById('reorder-recommendations-container');
            container.innerHTML = '<p class="text-center text-gray-500 py-8">Loading...</p>';
            
            try {
                const response = await fetch('/api/reports/reorder-recommendations');
                const data = await response.json();
                
                if (data.success && data.count > 0) {
                    container.innerHTML = `
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Item</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Current Stock</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Recommended Order</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Avg Daily Demand</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    ${data.data.map(item => `
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="font-medium text-gray-900">${item.name}</div>
                                                <div class="text-sm text-gray-500">${item.barcode}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${item.current_stock}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-blue-900">${item.order_quantity}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${item.avg_daily_demand}</td>
                                        </tr>
                                    `).join('')}
                                </tbody>
                            </table>
                        </div>
                    `;
                } else {
                    container.innerHTML = '<p class="text-center text-gray-500 py-8">No items need reordering</p>';
                }
            } catch (error) {
                container.innerHTML = '<p class="text-center text-red-500 py-8">Error loading recommendations</p>';
            }
        }

        // Function to open inventory popup and then open add new item modal
    </script>

    @include('inventory-popup')
@endsection


