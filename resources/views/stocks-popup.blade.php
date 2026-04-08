<!-- Stocks (Reorder) Popup Modal -->
<div id="stocksPopup" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-lg shadow-xl max-w-6xl w-full max-h-[90vh] overflow-hidden">
            <!-- Header -->
            <div class="bg-gray-800 text-white px-6 py-4 flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-gray-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h18M3 7h18M3 11h18M3 15h18M3 19h18"></path>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold">Reorder Recommendations</h2>
                        <p class="text-gray-300 text-sm">What, when, and how much to order</p>
                    </div>
                </div>
                <button id="closeStocksPopup" class="text-gray-300 hover:text-white transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Content -->
            <div class="p-6 overflow-y-auto max-h-[calc(90vh-120px)]">
                <div class="mb-4 grid grid-cols-1 md:grid-cols-5 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Lookback Days</label>
                        <input id="lookbackDays" type="number" min="7" value="30" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Lead Time (days)</label>
                        <input id="leadTimeDays" type="number" min="0" value="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Review Period (days)</label>
                        <input id="reviewPeriodDays" type="number" min="0" value="7" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Forecast Days</label>
                        <input id="forecastDays" type="number" min="7" max="90" value="30" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div class="flex items-end">
                        <button id="refreshStocksBtn" class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Refresh</button>
                    </div>
                </div>
                
                <!-- ARIMA Info Banner -->
                <div id="arimaInfoBanner" class="mb-4 bg-blue-50 border border-blue-200 rounded-lg p-3 hidden">
                    <div class="flex items-center space-x-2">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <p class="text-sm text-blue-800">
                            <span class="font-semibold">ARIMA Forecasting Active:</span> 
                            Recommendations are generated using advanced time-series forecasting for items with sufficient historical data.
                        </p>
                    </div>
                </div>

                <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Current</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Min/Max</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Avg Daily</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ROP</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Qty To Order</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Method</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">When</th>
                                </tr>
                            </thead>
                            <tbody id="stocksTableBody" class="bg-white divide-y divide-gray-200">
                                <tr id="stocksLoading" class="hidden">
                                    <td colspan="8" class="px-6 py-8 text-center text-gray-600">
                                        <div class="flex items-center justify-center space-x-2">
                                            <svg class="animate-spin h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                            </svg>
                                            <span>Loading ARIMA forecasts and recommendations...</span>
                                        </div>
                                    </td>
                                </tr>
                                <tr id="stocksEmpty" class="hidden">
                                    <td colspan="8" class="px-6 py-8 text-center text-gray-500">No items need reordering right now.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function openStocksPopup() {
    const popup = document.getElementById('stocksPopup');
    popup.classList.remove('hidden');
    loadStocksRecommendations();
}

document.addEventListener('DOMContentLoaded', function() {
    const popup = document.getElementById('stocksPopup');
    const closeBtn = document.getElementById('closeStocksPopup');
    const stocksTableBody = document.getElementById('stocksTableBody');
    const stocksLoading = document.getElementById('stocksLoading');
    const stocksEmpty = document.getElementById('stocksEmpty');
    const lookbackDaysEl = document.getElementById('lookbackDays');
    const leadTimeDaysEl = document.getElementById('leadTimeDays');
    const reviewPeriodDaysEl = document.getElementById('reviewPeriodDays');
    const forecastDaysEl = document.getElementById('forecastDays');
    const refreshBtn = document.getElementById('refreshStocksBtn');
    const arimaInfoBanner = document.getElementById('arimaInfoBanner');

    function close() { popup.classList.add('hidden'); }
    closeBtn.addEventListener('click', close);
    popup.addEventListener('click', function(e) { if (e.target === popup) close(); });
    refreshBtn.addEventListener('click', function() { loadStocksRecommendations(); });

    function renderRows(items) {
        stocksTableBody.querySelectorAll('tr.data-row')?.forEach(tr => tr.remove());
        
        // Show ARIMA info banner if any item uses ARIMA
        const hasArima = items.some(item => item.forecast_method === 'arima');
        if (hasArima && arimaInfoBanner) {
            arimaInfoBanner.classList.remove('hidden');
        } else if (arimaInfoBanner) {
            arimaInfoBanner.classList.add('hidden');
        }
        
        const rows = items.map(item => {
            const statusBadge = item.should_order
                ? '<span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-amber-100 text-amber-800">Order Now</span>'
                : '<span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Monitor</span>';
            
            // Method badge
            const methodBadge = item.forecast_method === 'arima'
                ? `<span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-purple-100 text-purple-800" title="ARIMA Forecast Confidence: ${item.forecast_confidence || 0}%">
                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                    ARIMA ${item.forecast_confidence ? `(${item.forecast_confidence}%)` : ''}
                   </span>`
                : '<span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">Average</span>';
            
            return `
                <tr class="data-row hover:bg-gray-50 ${item.forecast_method === 'arima' ? 'bg-purple-50' : ''}">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-medium text-gray-900">${item.name}</div>
                        <div class="text-xs text-gray-500">${item.barcode || ''}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${item.current_stock}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${item.minimum_stock || 0} / ${item.maximum_stock || '—'}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${Number(item.avg_daily_demand || 0).toFixed(2)}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${Math.ceil(item.reorder_point || 0)}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold ${item.should_order ? 'text-emerald-700' : 'text-gray-700'}">${Math.max(0, Math.ceil(item.order_quantity || 0))}</td>
                    <td class="px-6 py-4 whitespace-nowrap">${methodBadge}</td>
                    <td class="px-6 py-4 whitespace-nowrap">${statusBadge}</td>
                </tr>
            `;
        }).join('');
        stocksTableBody.insertAdjacentHTML('beforeend', rows);
    }

    window.loadStocksRecommendations = function() {
        stocksLoading.classList.remove('hidden');
        stocksEmpty.classList.add('hidden');
        stocksTableBody.querySelectorAll('tr.data-row')?.forEach(tr => tr.remove());

        const params = new URLSearchParams({
            lookback_days: String(lookbackDaysEl.value || 30),
            lead_time_days: String(leadTimeDaysEl.value || 3),
            review_period_days: String(reviewPeriodDaysEl.value || 7),
            forecast_days: String(forecastDaysEl.value || 30)
        });

        fetch('/api/reports/reorder-recommendations?' + params.toString())
            .then(r => r.json())
            .then(data => {
                stocksLoading.classList.add('hidden');
                const items = data.data || [];
                if (items.length === 0) {
                    stocksEmpty.classList.remove('hidden');
                } else {
                    renderRows(items);
                }
            })
            .catch(() => {
                stocksLoading.classList.add('hidden');
                stocksEmpty.classList.remove('hidden');
            });
    };

    window.openStocksPopup = openStocksPopup;
});
</script>
@endpush