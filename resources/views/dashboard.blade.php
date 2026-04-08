@php($title = "Dashboard - Jeanel's Store")
@php($page = 'Dashboard')
@extends('layouts.app')

@push('head')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <style>
        /* Notification clickable styles */
        .notification-item-clickable {
            cursor: pointer;
            position: relative;
        }
        .notification-item-clickable:hover {
            transform: translateX(2px);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .notification-item-clickable::after {
            content: '';
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            width: 0;
            height: 0;
            border-left: 5px solid #3b82f6;
            border-top: 5px solid transparent;
            border-bottom: 5px solid transparent;
            opacity: 0;
            transition: opacity 0.2s;
        }
        .notification-item-clickable:hover::after {
            opacity: 1;
        }
    </style>
@endpush

@section('content')
    <!-- Top Navigation Bar -->
    <header class="bg-white border-b border-gray-200 px-6 py-4">
        <div class="flex items-center justify-between">
            <!-- Search Bar -->
            <div class="flex-1 max-w-md">
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input type="text" placeholder="Search inventory..." class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>

            <!-- Right Side Actions -->
            <div class="flex items-center space-x-4 ml-4">
                <!-- Notifications -->
                <div class="relative">
                    <button id="notificationBtn" class="relative p-2 text-gray-600 hover:text-gray-900 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        <span id="notificationBadge" class="absolute top-0 right-0 block h-4 w-4 rounded-full bg-red-500 text-white text-xs flex items-center justify-center hidden">0</span>
                    </button>
                    
                    <!-- Notifications Dropdown -->
                    <div id="notificationDropdown" class="hidden absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-xl border border-gray-200 z-50 max-h-96 flex flex-col overflow-hidden">
                        <div class="p-4 border-b border-gray-200 flex-shrink-0">
                            <div class="flex items-center justify-between mb-3">
                                <h3 class="text-lg font-semibold text-gray-900">Notifications</h3>
                                <button id="closeNotifications" class="text-gray-500 hover:text-gray-700">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>
                            </div>
                            <div class="flex gap-2">
                                <button id="filterOutOfStock" class="px-3 py-1 text-xs font-medium rounded-md bg-gray-100 text-gray-700 hover:bg-gray-200 transition-colors filter-btn">
                                    Out of Stock
                                </button>
                                <button id="filterLowStock" class="px-3 py-1 text-xs font-medium rounded-md bg-gray-100 text-gray-700 hover:bg-gray-200 transition-colors filter-btn">
                                    Low Stock
                                </button>
                                <button id="filterExpiringSoon" class="px-3 py-1 text-xs font-medium rounded-md bg-gray-100 text-gray-700 hover:bg-gray-200 transition-colors filter-btn">
                                    Expiring Soon
                                </button>
                            </div>
                        </div>
                        <div id="notificationsList" class="overflow-y-auto flex-1 min-h-0">
                            <div class="p-8 text-center">
                                <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600 mx-auto mb-2"></div>
                                <p class="text-gray-500 text-sm">Loading notifications...</p>
                            </div>
                        </div>
                        <div id="noNotifications" class="hidden p-8 text-center flex-1 min-h-0 overflow-y-auto">
                            <svg class="w-12 h-12 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                            </svg>
                            <p class="text-gray-500">No new notifications</p>
                        </div>
                    </div>
                </div>

                <!-- User Profile -->
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold">
                        {{ Auth::user()->name ? substr(Auth::user()->name, 0, 1) : 'A' }}
                    </div>
                    <div class="text-left">
                        <div class="text-sm font-semibold text-gray-800">{{ Auth::user()->name ?? 'Admin User' }}</div>
                        <div class="text-xs text-gray-500">{{ Auth::user()->role ?? 'System Administrator' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 overflow-y-auto bg-gray-50 p-6">
        <div class="max-w-7xl mx-auto">
            <!-- Page Title -->
            <h1 class="text-3xl font-bold text-gray-900 mb-6">Dashboard Overview</h1>

            <!-- Welcome Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-8">
                <p class="text-lg text-gray-700">Welcome back, {{ Auth::user()->name ?? 'Admin' }}! Manage your inventory with precision and ease</p>
            </div>

            <!-- Key Metric Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Total Items Card -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Total Items</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $totalItems ?? 0 }}</p>
                            <p class="text-xs text-gray-500 mt-1">{{ $totalItems > 0 ? 'Items in inventory' : 'No items in inventory' }}</p>
                        </div>
                        <div class="w-14 h-14 bg-blue-50 rounded-xl flex items-center justify-center">
                            <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Revenue Card -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Total Sales Revenue</p>
                            <p class="text-2xl font-bold text-gray-900">₱{{ number_format($totalRevenue ?? 0, 2) }}</p>
                            <p class="text-xs text-gray-500 mt-1">{{ ($totalRevenue ?? 0) > 0 ? 'From all completed sales' : 'No sales recorded yet' }}</p>
                        </div>
                        <div class="w-14 h-14 bg-green-50 rounded-xl flex items-center justify-center">
                            <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Active Users Card -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Active Users</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $activeUsers ?? 0 }}</p>
                            <p class="text-xs text-gray-500 mt-1">{{ ($activeUsers ?? 0) > 0 ? 'Users active' : 'No active sessions' }}</p>
                        </div>
                        <div class="w-14 h-14 bg-orange-50 rounded-xl flex items-center justify-center">
                            <svg class="w-8 h-8 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Low Stock Card -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Low Stock</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $lowStockCount ?? 0 }}</p>
                            <p class="text-xs text-gray-500 mt-1">{{ ($lowStockCount ?? 0) > 0 ? 'Items need restocking' : 'All items well stocked' }}</p>
                        </div>
                        <div class="w-14 h-14 bg-red-50 rounded-xl flex items-center justify-center">
                            <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Analytics Overview - Full Width -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold text-gray-900">Analytics Overview</h2>
                    <select id="analytics-period" class="px-3 py-1.5 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="7">Last 7 Days</option>
                        <option value="30" selected>Last 30 Days</option>
                        <option value="90">Last 90 Days</option>
                    </select>
                </div>
                
                <!-- Loading State -->
                <div id="analytics-loading" class="flex flex-col items-center justify-center py-12">
                    <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600 mb-2"></div>
                    <p class="text-gray-500 text-sm">Loading analytics...</p>
                </div>
                
                <!-- Charts Container - Grid Layout for Better Space Usage -->
                <div id="analytics-charts" class="hidden space-y-6">
                    <!-- Top Row: Sales Revenue Chart with Period Selector -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-gray-900">Sales Revenue</h3>
                            <select id="revenue-period" class="px-3 py-1.5 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="daily">Daily</option>
                                <option value="weekly" selected>Weekly</option>
                                <option value="monthly">Monthly</option>
                            </select>
                        </div>
                        <div class="h-80">
                            <canvas id="revenueChart"></canvas>
                        </div>
                    </div>
                    
                    <!-- Middle Row: Inventory Status and Top Selling Items Side by Side -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Inventory Status Pie Chart -->
                        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Inventory Status</h3>
                            <div class="h-80">
                                <canvas id="inventoryStatusChart"></canvas>
                            </div>
                        </div>
                        
                        <!-- Top Selling Items -->
                        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Top Selling Items (Last 30 Days)</h3>
                            <div class="h-80">
                                <canvas id="topItemsChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- No Data State -->
                <div id="analytics-no-data" class="hidden flex flex-col items-center justify-center py-12">
                    <svg class="w-16 h-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                    <p class="text-gray-500">No Analytics Data Available</p>
                </div>
            </div>
        </div>
    </main>

    @include('inventory-popup')
    @include('users-popup')
    @include('reports-popup')
    @include('logs-popup')
    @include('stocks-popup')
    @include('items-logs-popup')

    <script>
        let revenueChart, inventoryStatusChart, topItemsChart;
        
        // Load analytics on page load
        document.addEventListener('DOMContentLoaded', function() {
            loadAnalytics();
            
            // Period selector change handler
            document.getElementById('analytics-period').addEventListener('change', function() {
                loadAnalytics();
            });
            
            // Revenue period selector change handler
            const revenuePeriodSelect = document.getElementById('revenue-period');
            if (revenuePeriodSelect) {
                revenuePeriodSelect.addEventListener('change', function() {
                    loadAnalytics();
                });
            }
            
            // Notification button handlers
            const notificationBtn = document.getElementById('notificationBtn');
            const notificationDropdown = document.getElementById('notificationDropdown');
            const closeNotifications = document.getElementById('closeNotifications');
            
            if (notificationBtn && notificationDropdown) {
                notificationBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    notificationDropdown.classList.toggle('hidden');
                    if (!notificationDropdown.classList.contains('hidden')) {
                        loadNotifications();
                    }
                });
                
                if (closeNotifications) {
                    closeNotifications.addEventListener('click', function() {
                        notificationDropdown.classList.add('hidden');
                    });
                }
                
                // Close dropdown when clicking outside
                document.addEventListener('click', function(e) {
                    if (!notificationBtn.contains(e.target) && !notificationDropdown.contains(e.target)) {
                        notificationDropdown.classList.add('hidden');
                    }
                });
            }
            
            // Load notifications count on page load
            loadNotifications();
            
            // Setup filter buttons
            setupFilterButtons();
            
            // Refresh notifications every 5 minutes
            setInterval(loadNotifications, 5 * 60 * 1000);
        });
        
        async function loadAnalytics() {
            const period = document.getElementById('analytics-period').value;
            const revenuePeriod = document.getElementById('revenue-period')?.value || 'weekly';
            const loadingEl = document.getElementById('analytics-loading');
            const chartsEl = document.getElementById('analytics-charts');
            const noDataEl = document.getElementById('analytics-no-data');
            
            loadingEl.classList.remove('hidden');
            chartsEl.classList.add('hidden');
            noDataEl.classList.add('hidden');
            
            try {
                const response = await fetch(`/api/dashboard/analytics?period=${period}&revenue_period=${revenuePeriod}`);
                const data = await response.json();
                
                if (data.success) {
                    renderCharts(data, revenuePeriod);
                    loadingEl.classList.add('hidden');
                    chartsEl.classList.remove('hidden');
                } else {
                    loadingEl.classList.add('hidden');
                    noDataEl.classList.remove('hidden');
                }
            } catch (error) {
                console.error('Error loading analytics:', error);
                loadingEl.classList.add('hidden');
                noDataEl.classList.remove('hidden');
            }
        }
        
        function renderCharts(data, revenuePeriod = 'weekly') {
            // Process revenue data based on period
            let revenueLabels = [];
            let revenueData = [];
            
            if (revenuePeriod === 'daily') {
                // Daily view - show last 30 days
                revenueLabels = data.sales_chart.map(d => {
                    const date = new Date(d.date);
                    return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
                });
                revenueData = data.sales_chart.map(d => d.revenue);
            } else if (revenuePeriod === 'weekly') {
                // Weekly view - group by week
                const weeklyData = {};
                data.sales_chart.forEach(d => {
                    const date = new Date(d.date);
                    const weekStart = new Date(date);
                    weekStart.setDate(date.getDate() - date.getDay()); // Start of week (Sunday)
                    const weekKey = weekStart.toISOString().split('T')[0];
                    
                    if (!weeklyData[weekKey]) {
                        weeklyData[weekKey] = { revenue: 0, label: `Week of ${weekStart.toLocaleDateString('en-US', { month: 'short', day: 'numeric' })}` };
                    }
                    weeklyData[weekKey].revenue += d.revenue;
                });
                
                revenueLabels = Object.values(weeklyData).map(w => w.label);
                revenueData = Object.values(weeklyData).map(w => w.revenue);
            } else if (revenuePeriod === 'monthly') {
                // Monthly view - group by month
                const monthlyData = {};
                data.sales_chart.forEach(d => {
                    const date = new Date(d.date);
                    const monthKey = date.toLocaleDateString('en-US', { year: 'numeric', month: 'short' });
                    
                    if (!monthlyData[monthKey]) {
                        monthlyData[monthKey] = 0;
                    }
                    monthlyData[monthKey] += d.revenue;
                });
                
                revenueLabels = Object.keys(monthlyData);
                revenueData = Object.values(monthlyData);
            }
            
            // Revenue Chart (Line Chart)
            const revenueCtx = document.getElementById('revenueChart').getContext('2d');
            if (revenueChart) revenueChart.destroy();
            revenueChart = new Chart(revenueCtx, {
                type: 'line',
                data: {
                    labels: revenueLabels,
                    datasets: [{
                        label: 'Revenue (₱)',
                        data: revenueData,
                        borderColor: 'rgb(59, 130, 246)',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        tension: 0.4,
                        fill: true,
                        pointRadius: 4,
                        pointHoverRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    aspectRatio: 2.5,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return 'Revenue: ₱' + context.parsed.y.toFixed(2);
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return '₱' + value.toFixed(2);
                                }
                            }
                        }
                    }
                }
            });
            
            // Inventory Status Pie Chart with clickable links
            const inventoryCtx = document.getElementById('inventoryStatusChart').getContext('2d');
            if (inventoryStatusChart) inventoryStatusChart.destroy();
            
            const inventoryData = [
                data.inventory_status.in_stock,
                data.inventory_status.low_stock,
                data.inventory_status.out_of_stock
            ];
            
            inventoryStatusChart = new Chart(inventoryCtx, {
                type: 'doughnut',
                data: {
                    labels: ['In Stock', 'Low Stock', 'Out of Stock'],
                    datasets: [{
                        data: inventoryData,
                        backgroundColor: [
                            'rgba(34, 197, 94, 0.8)',
                            'rgba(251, 191, 36, 0.8)',
                            'rgba(239, 68, 68, 0.8)'
                        ],
                        borderWidth: 2,
                        borderColor: '#fff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    aspectRatio: 1,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const label = context.label || '';
                                    const value = context.parsed || 0;
                                    const total = inventoryData.reduce((a, b) => a + b, 0);
                                    const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                                    return `${label}: ${value} items (${percentage}%)`;
                                },
                                afterLabel: function(context) {
                                    const label = context.label || '';
                                    if (label === 'Low Stock' && context.parsed > 0) {
                                        return 'Click to view low stock items';
                                    } else if (label === 'Out of Stock' && context.parsed > 0) {
                                        return 'Click to view out of stock items';
                                    }
                                    return '';
                                }
                            }
                        }
                    },
                    onClick: function(event, elements) {
                        if (elements.length > 0) {
                            const element = elements[0];
                            const label = this.data.labels[element.index];
                            
                            if (label === 'Low Stock' && inventoryData[element.index] > 0) {
                                window.location.href = '/inventory/search?stock_filter=low_stock';
                            } else if (label === 'Out of Stock' && inventoryData[element.index] > 0) {
                                window.location.href = '/inventory/search?stock_filter=out_of_stock';
                            }
                        }
                    },
                    onHover: function(event, elements) {
                        event.native.target.style.cursor = elements.length > 0 ? 'pointer' : 'default';
                    }
                }
            });
            
            // Top Selling Items Chart (Enhanced Vertical Bar Chart with Clickable Links)
            const topItemsCtx = document.getElementById('topItemsChart').getContext('2d');
            if (topItemsChart) topItemsChart.destroy();
            
            const topItems = data.top_selling_items || [];
            const colors = [
                'rgba(59, 130, 246, 0.8)',
                'rgba(16, 185, 129, 0.8)',
                'rgba(251, 191, 36, 0.8)',
                'rgba(239, 68, 68, 0.8)',
                'rgba(139, 92, 246, 0.8)'
            ];
            
            // Store item IDs for click navigation
            const itemIds = topItems.map(item => item.id || item.inventory_id);
            
            topItemsChart = new Chart(topItemsCtx, {
                type: 'bar',
                data: {
                    labels: topItems.map(item => {
                        const name = item.name || 'Unknown';
                        return name.length > 20 ? name.substring(0, 20) + '...' : name;
                    }),
                    datasets: [{
                        label: 'Units Sold',
                        data: topItems.map(item => item.total_sold),
                        backgroundColor: topItems.map((item, index) => colors[index % colors.length]),
                        borderColor: topItems.map((item, index) => colors[index % colors.length].replace('0.8', '1')),
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    aspectRatio: 1.2,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top'
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const item = topItems[context.dataIndex];
                                    return [
                                        `Units Sold: ${context.parsed.y}`,
                                        `Revenue: ₱${(item.total_revenue || 0).toFixed(2)}`,
                                        'Click to view details'
                                    ];
                                }
                            }
                        }
                    },
                    onClick: function(event, elements) {
                        if (elements.length > 0) {
                            const element = elements[0];
                            const itemId = itemIds[element.index];
                            if (itemId) {
                                window.location.href = `/inventory/${itemId}`;
                            }
                        }
                    },
                    onHover: function(event, elements) {
                        event.native.target.style.cursor = elements.length > 0 ? 'pointer' : 'default';
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1,
                                precision: 0
                            },
                            title: {
                                display: true,
                                text: 'Units Sold',
                                font: {
                                    size: 12,
                                    weight: 'bold'
                                }
                            }
                        },
                        x: {
                            ticks: {
                                maxRotation: 45,
                                minRotation: 45
                            },
                            title: {
                                display: true,
                                text: 'Products',
                                font: {
                                    size: 12,
                                    weight: 'bold'
                                }
                            }
                        }
                    }
                }
            });
        }
        
        // Store original notifications data
        let allNotifications = [];
        let currentFilter = 'low_stock'; // Default to low_stock instead of 'all'
        
        // Render notifications based on current filter
        function renderNotifications(notifications) {
            const notificationsList = document.getElementById('notificationsList');
            const noNotifications = document.getElementById('noNotifications');
            const badge = document.getElementById('notificationBadge');
            
            // Filter notifications based on current filter
            let filteredNotifications = notifications;
            if (currentFilter === 'out_of_stock') {
                filteredNotifications = notifications.filter(notif => notif.type === 'out_of_stock');
            } else if (currentFilter === 'low_stock') {
                filteredNotifications = notifications.filter(notif => notif.type === 'low_stock');
            } else if (currentFilter === 'expiring_soon') {
                filteredNotifications = notifications.filter(notif => notif.type === 'expiring_soon');
            }
            
            if (filteredNotifications.length > 0) {
                badge.textContent = notifications.length > 99 ? '99+' : notifications.length;
                badge.classList.remove('hidden');
                
                notificationsList.innerHTML = filteredNotifications.map(notif => {
                    const priorityColors = {
                        high: 'bg-red-50 border-red-200',
                        medium: 'bg-yellow-50 border-yellow-200',
                        low: 'bg-blue-50 border-blue-200'
                    };
                    
                    // Make notification clickable if it has an item_id
                    const isClickable = notif.item_id ? 'notification-item-clickable' : '';
                    const clickHandler = notif.item_id ? `onclick="viewNotificationItem(${notif.item_id})"` : '';
                    
                    return `
                        <div ${clickHandler} class="p-4 border-b border-gray-100 hover:bg-gray-100 transition-all duration-200 ${priorityColors[notif.priority] || 'bg-white'} border-l-4 ${notif.priority === 'high' ? 'border-l-red-500' : notif.priority === 'medium' ? 'border-l-yellow-500' : 'border-l-blue-500'} ${isClickable}" title="${notif.item_id ? 'Click to view item details' : ''}">
                            <div class="flex items-start space-x-3">
                                <div class="text-2xl">${notif.icon}</div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between mb-1">
                                        <p class="text-sm font-semibold text-gray-900">${notif.title}</p>
                                        <span class="text-xs text-gray-500">${new Date(notif.timestamp).toLocaleTimeString()}</span>
                                    </div>
                                    <p class="text-sm text-gray-700 mb-2">${notif.message}</p>
                                    ${notif.type === 'on_demand' && notif.recommended_quantity ? `
                                        <p class="text-xs text-blue-600 font-medium">Recommended Order: ${notif.recommended_quantity} units</p>
                                    ` : ''}
                                    ${notif.type === 'on_demand' && notif.days_until_empty ? `
                                        <p class="text-xs text-orange-600">Days until empty: ${notif.days_until_empty}</p>
                                    ` : ''}
                                    ${notif.item_id ? `
                                        <p class="text-xs text-blue-600 font-medium mt-1 flex items-center">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                            </svg>
                                            Click to view details
                                        </p>
                                    ` : ''}
                                </div>
                            </div>
                        </div>
                    `;
                }).join('');
                
                notificationsList.classList.remove('hidden');
                noNotifications.classList.add('hidden');
            } else {
                badge.textContent = notifications.length > 99 ? '99+' : notifications.length;
                badge.classList.remove('hidden');
                notificationsList.classList.add('hidden');
                noNotifications.classList.remove('hidden');
                noNotifications.innerHTML = `
                    <svg class="w-12 h-12 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    <p class="text-gray-500">No ${currentFilter === 'out_of_stock' ? 'out of stock' : currentFilter === 'low_stock' ? 'low stock' : 'expiring soon'} notifications</p>
                `;
            }
        }
        
        // Load notifications
        async function loadNotifications() {
            const notificationsList = document.getElementById('notificationsList');
            const noNotifications = document.getElementById('noNotifications');
            const badge = document.getElementById('notificationBadge');
            
            // Show loading state
            if (notificationsList) {
                notificationsList.innerHTML = '<div class="p-8 text-center"><div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600 mx-auto mb-2"></div><p class="text-gray-500 text-sm">Loading notifications...</p></div>';
                notificationsList.classList.remove('hidden');
                noNotifications.classList.add('hidden');
            }
            
            try {
                // Set timeout to prevent hanging
                const controller = new AbortController();
                const timeoutId = setTimeout(() => controller.abort(), 15000); // 15 second timeout
                
                const response = await fetch('/api/dashboard/notifications', {
                    signal: controller.signal
                });
                
                clearTimeout(timeoutId);
                
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                const data = await response.json();
                
                if (data.success) {
                    allNotifications = data.notifications || [];
                    
                    if (allNotifications.length > 0) {
                        renderNotifications(allNotifications);
                    } else {
                        badge.classList.add('hidden');
                        notificationsList.classList.add('hidden');
                        noNotifications.classList.remove('hidden');
                        noNotifications.innerHTML = `
                            <svg class="w-12 h-12 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                            </svg>
                            <p class="text-gray-500">No new notifications</p>
                        `;
                    }
                } else {
                    throw new Error(data.error || 'Failed to load notifications');
                }
            } catch (error) {
                console.error('Error loading notifications:', error);
                
                // Show error message
                if (notificationsList) {
                    notificationsList.innerHTML = `
                        <div class="p-8 text-center">
                            <svg class="w-12 h-12 text-red-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <p class="text-red-600 text-sm font-medium">Failed to load notifications</p>
                            <p class="text-gray-500 text-xs mt-1">${error.name === 'AbortError' ? 'Request timed out' : 'Please try again later'}</p>
                        </div>
                    `;
                    notificationsList.classList.remove('hidden');
                    noNotifications.classList.add('hidden');
                }
            }
        }
        
        // Function to view item details from notification
        function viewNotificationItem(itemId) {
            if (!itemId) {
                console.error('No item ID provided');
                if (window.Swal) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Item ID not found',
                        timer: 2000,
                        showConfirmButton: false
                    });
                }
                return;
            }
            
            // Close notifications dropdown first
            const notificationDropdown = document.getElementById('notificationDropdown');
            if (notificationDropdown) {
                notificationDropdown.classList.add('hidden');
            }
            
            // Check if loadItemForView function exists (from inventory-popup)
            if (typeof loadItemForView === 'function') {
                try {
                    // Load item and show modal
                    loadItemForView(itemId);
                    
                    // Wait a bit for the modal to be ready, then show it
                    setTimeout(() => {
                        const viewModal = document.getElementById('viewItemModal');
                        if (viewModal) {
                            viewModal.classList.remove('hidden');
                            viewModal.classList.add('popup-enter');
                            
                            // Add click outside to close functionality
                            viewModal.addEventListener('click', function(e) {
                                if (e.target === viewModal) {
                                    viewModal.classList.add('hidden');
                                    viewModal.classList.remove('popup-enter');
                                }
                            });
                        } else {
                            // Fallback if modal doesn't exist
                            console.warn('View modal not found, using fallback navigation');
                            window.location.href = `/inventory`;
                        }
                    }, 100);
                } catch (error) {
                    console.error('Error loading item details:', error);
                    // Fallback: navigate to inventory page
                    window.location.href = `/inventory`;
                }
            } else {
                // Fallback: navigate to inventory page if modal function doesn't exist
                console.warn('loadItemForView function not found, using fallback navigation');
                window.location.href = `/inventory`;
            }
        }
        
        // Make viewNotificationItem globally available
        window.viewNotificationItem = viewNotificationItem;
        
        // Filter button handlers
        function setupFilterButtons() {
            const filterOutOfStock = document.getElementById('filterOutOfStock');
            const filterLowStock = document.getElementById('filterLowStock');
            const filterExpiringSoon = document.getElementById('filterExpiringSoon');
            const filterButtons = document.querySelectorAll('.filter-btn');
            
            // Set default active filter (low_stock)
            if (filterLowStock) {
                filterLowStock.classList.add('active', 'bg-blue-100', 'text-blue-700');
                filterLowStock.classList.remove('bg-gray-100', 'text-gray-700');
            }
            
            if (filterOutOfStock) {
                filterOutOfStock.addEventListener('click', function() {
                    currentFilter = 'out_of_stock';
                    filterButtons.forEach(btn => {
                        btn.classList.remove('active', 'bg-blue-100', 'text-blue-700');
                        btn.classList.add('bg-gray-100', 'text-gray-700');
                    });
                    filterOutOfStock.classList.add('active', 'bg-blue-100', 'text-blue-700');
                    filterOutOfStock.classList.remove('bg-gray-100', 'text-gray-700');
                    if (allNotifications.length > 0) {
                        renderNotifications(allNotifications);
                    }
                });
            }
            
            if (filterLowStock) {
                filterLowStock.addEventListener('click', function() {
                    currentFilter = 'low_stock';
                    filterButtons.forEach(btn => {
                        btn.classList.remove('active', 'bg-blue-100', 'text-blue-700');
                        btn.classList.add('bg-gray-100', 'text-gray-700');
                    });
                    filterLowStock.classList.add('active', 'bg-blue-100', 'text-blue-700');
                    filterLowStock.classList.remove('bg-gray-100', 'text-gray-700');
                    if (allNotifications.length > 0) {
                        renderNotifications(allNotifications);
                    }
                });
            }
            
            if (filterExpiringSoon) {
                filterExpiringSoon.addEventListener('click', function() {
                    currentFilter = 'expiring_soon';
                    filterButtons.forEach(btn => {
                        btn.classList.remove('active', 'bg-blue-100', 'text-blue-700');
                        btn.classList.add('bg-gray-100', 'text-gray-700');
                    });
                    filterExpiringSoon.classList.add('active', 'bg-blue-100', 'text-blue-700');
                    filterExpiringSoon.classList.remove('bg-gray-100', 'text-gray-700');
                    if (allNotifications.length > 0) {
                        renderNotifications(allNotifications);
                    }
                });
            }
        }
        

    </script>
@endsection


