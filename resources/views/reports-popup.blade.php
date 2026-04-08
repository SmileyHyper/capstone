<!-- Reports Popup Modal -->
<div id="reportsPopup" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-lg shadow-xl max-w-6xl w-full max-h-[90vh] overflow-hidden">
            <!-- Popup Header -->
            <div class="bg-gray-800 text-white px-6 py-4 flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-gray-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold" id="reportTitle">Reports</h2>
                        <p class="text-gray-300 text-sm" id="reportSubtitle">Select a report type to view</p>
                    </div>
                </div>
                <button id="closeReportsPopup" class="text-gray-300 hover:text-white transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Popup Content -->
            <div class="p-6 overflow-y-auto max-h-[calc(90vh-120px)]">
                <!-- Report Type Selector -->
                <div class="mb-6 bg-white rounded-lg shadow-sm border border-gray-200 p-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Report Type</label>
                    <select id="reportType" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="monthly">Monthly Sales Report</option>
                        <option value="stock">Stock Management Report</option>
                    </select>
                </div>
                
                <!-- Date Range Selector and Sort Options -->
                <div id="dateSelector" class="mb-6 bg-white rounded-lg shadow-sm border border-gray-200 p-4">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <!-- Start Date -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Start Date</label>
                            <input type="date" id="startDate" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        
                        <!-- End Date -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">End Date</label>
                            <input type="date" id="endDate" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        
                        <!-- Sort Option -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Sort By</label>
                            <select id="sortOption" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                <option value="date_asc">Date (Oldest First)</option>
                                <option value="date_desc" selected>Date (Newest First)</option>
                                <option value="sales_asc">Sales (Low to High)</option>
                                <option value="sales_desc">Sales (High to Low)</option>
                                <option value="transactions_asc">Transactions (Low to High)</option>
                                <option value="transactions_desc">Transactions (High to Low)</option>
                            </select>
                        </div>
                    </div>
                   <!-- Buttons Row - Generate Report (left) and Apply Filter (right) -->
<div class="mt-4 flex justify-between items-center">

    <button id="generatePdfReport" class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors flex items-center space-x-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
        </svg>
        <span>Generate PDF Report</span>
    </button>
    
  
    <button id="applyDateRange" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors flex items-center space-x-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
        </svg>
        <span>Apply Filter</span>
    </button>
</div>
                </div>

                <!-- Reports Table -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50" id="reportsTableHead">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Transactions</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Sales</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cash</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Card</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Other</th>
                                </tr>
                            </thead>
                            <tbody id="reportsTableBody" class="bg-white divide-y divide-gray-200">
                                <!-- Loading state -->
                                <tr id="reportsLoading" class="hidden">
                                    <td colspan="10" class="px-6 py-8 text-center">
                                        <div class="flex items-center justify-center">
                                            <svg class="animate-spin h-8 w-8 text-blue-600" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                            </svg>
                                            <span class="ml-3 text-gray-600">Loading reports...</span>
                                        </div>
                                    </td>
                                </tr>
                                <!-- Empty state -->
                                <tr id="reportsEmpty" class="hidden">
                                    <td colspan="10" class="px-6 py-8 text-center text-gray-500">
                                        <div class="flex flex-col items-center">
                                            <svg class="w-16 h-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                            </svg>
                                            <p class="text-lg font-semibold text-gray-600 mb-2">No Data Available</p>
                                            <p class="text-sm text-gray-500">No sales data found for the selected date range.</p>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Popup animations */
    .popup-enter {
        animation: popupEnter 0.3s ease-out forwards;
    }
    
    .popup-exit {
        animation: popupExit 0.3s ease-in forwards;
    }
    
    @keyframes popupEnter {
        from {
            opacity: 0;
            transform: scale(0.95);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }
    
    @keyframes popupExit {
        from {
            opacity: 1;
            transform: scale(1);
        }
        to {
            opacity: 0;
            transform: scale(0.95);
        }
    }
</style>

@push('scripts')
<script>
// Define functions globally immediately so they're available for onclick handlers
function openReportsPopup() {
    const reportsPopup = document.getElementById('reportsPopup');
    if (!reportsPopup) {
        console.error('Reports popup element not found');
        return;
    }
    
    reportsPopup.classList.remove('hidden');
    reportsPopup.classList.add('popup-enter');
    
    // Initialize report type to monthly if not set
    const reportTypeEl = document.getElementById('reportType');
    if (reportTypeEl && !reportTypeEl.value) {
        reportTypeEl.value = 'monthly';
    }
    
    // Call loadReports if it exists (after DOM is loaded)
    if (typeof window.loadReports === 'function') {
        window.loadReports();
    } else {
        // Fallback: direct fetch
        const today = new Date();
        const firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
        const lastDay = new Date(today.getFullYear(), today.getMonth() + 1, 0);
        fetch(`/api/reports/monthly-sales?start_date=${firstDay.toISOString().split('T')[0]}&end_date=${lastDay.toISOString().split('T')[0]}`)
            .then(response => response.json())
            .then(data => {
                const reportsLoading = document.getElementById('reportsLoading');
                const reportsEmpty = document.getElementById('reportsEmpty');
                const reportsTableBody = document.getElementById('reportsTableBody');
                
                if (reportsLoading) reportsLoading.classList.add('hidden');
                
                if (data.data && data.data.length > 0) {
                    if (reportsEmpty) reportsEmpty.classList.add('hidden');
                    if (typeof window.renderReportsTable === 'function') {
                        window.renderReportsTable(data.data);
                    } else if (reportsTableBody) {
                        // Minimal render if renderReportsTable isn't ready yet
                        reportsTableBody.innerHTML = data.data.map(item => `
                            <tr>
                                <td class="px-6 py-4">${item.name}</td>
                                <td class="px-6 py-4">${item.category || 'N/A'}</td>
                                <td class="px-6 py-4">${item.current_stock}</td>
                                <td class="px-6 py-4">${new Date(item.expiration_date).toLocaleDateString()}</td>
                                <td class="px-6 py-4">${item.days_until_expiry ?? ''}</td>
                                <td class="px-6 py-4"></td>
                            </tr>
                        `).join('');
                    }
                } else {
                    if (reportsEmpty) reportsEmpty.classList.remove('hidden');
                }
            })
            .catch(error => {
                console.error('Error loading reports:', error);
                const reportsLoading = document.getElementById('reportsLoading');
                const reportsEmpty = document.getElementById('reportsEmpty');
                if (reportsLoading) reportsLoading.classList.add('hidden');
                if (reportsEmpty) reportsEmpty.classList.remove('hidden');
            });
    }
}

document.addEventListener('DOMContentLoaded', function() {
    // Popup elements
    const reportsPopup = document.getElementById('reportsPopup');
    const reportsTableBody = document.getElementById('reportsTableBody');
    const reportsLoading = document.getElementById('reportsLoading');
    const reportsEmpty = document.getElementById('reportsEmpty');
    
    // Buttons
    const closeReportsPopup = document.getElementById('closeReportsPopup');
    const reportType = document.getElementById('reportType');
    const dateSelector = document.getElementById('dateSelector');
    const startDate = document.getElementById('startDate');
    const endDate = document.getElementById('endDate');
    const sortOption = document.getElementById('sortOption');
    const applyDateRange = document.getElementById('applyDateRange');
    const reportTitle = document.getElementById('reportTitle');
    const reportSubtitle = document.getElementById('reportSubtitle');
    const reportsTableHead = document.getElementById('reportsTableHead');
    
    let currentPage = 1;
    let currentReportType = 'monthly';
    
    // Close reports popup
    function closeReportsPopupFunc() {
        if (!reportsPopup) return;
        reportsPopup.classList.add('popup-exit');
        setTimeout(() => {
            reportsPopup.classList.add('hidden');
            reportsPopup.classList.remove('popup-enter', 'popup-exit');
        }, 300);
    }
    
    // Generate PDF Report functionality
    const generatePdfBtn = document.getElementById('generatePdfReport');
    if (generatePdfBtn) {
        generatePdfBtn.addEventListener('click', function() {
            const reportTypeValue = reportType ? reportType.value : 'monthly';
            const startDateValue = startDate ? startDate.value : '';
            const endDateValue = endDate ? endDate.value : '';
            const sortByValue = sortOption ? sortOption.value : 'date_desc';
            
            // Validate dates
            if (!startDateValue || !endDateValue) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Missing Dates',
                        text: 'Please select both start and end dates',
                        timer: 3000
                    });
                } else {
                    alert('Please select both start and end dates');
                }
                return;
            }
            
            // Validate date range
            if (new Date(startDateValue) > new Date(endDateValue)) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Invalid Date Range',
                        text: 'Start date cannot be after end date',
                        timer: 3000
                    });
                } else {
                    alert('Start date cannot be after end date');
                }
                return;
            }
            
            // Show loading state
            const button = this;
            const originalText = button.innerHTML;
            button.disabled = true;
            button.innerHTML = `
                <svg class="animate-spin h-5 w-5 text-white inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span class="ml-2">Generating PDF...</span>
            `;
            
            // Create form data for POST request
            const formData = new FormData();
            formData.append('report_type', reportTypeValue);
            formData.append('start_date', startDateValue);
            formData.append('end_date', endDateValue);
            formData.append('sort_by', sortByValue);
            formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
            
            // Make request to generate PDF
            fetch("{{ route('reports.generate-pdf') }}", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(response => {
                if (!response.ok) {
                    return response.json().then(err => {
                        throw new Error(err.message || 'Failed to generate PDF');
                    }).catch(() => {
                        throw new Error('Failed to generate PDF. Please check your date range and try again.');
                    });
                }
                // Get filename from Content-Disposition header or use default
                const contentDisposition = response.headers.get('Content-Disposition');
                let filename = 'sales_report.pdf';
                if (contentDisposition) {
                    const filenameMatch = contentDisposition.match(/filename[^;=\n]*=((['"]).*?\2|[^;\n]*)/i);
                    if (filenameMatch && filenameMatch[1]) {
                        filename = filenameMatch[1].replace(/['"]/g, '');
                    }
                }
                
                // Convert response to blob and trigger download
                return response.blob().then(blob => {
                    const url = window.URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.href = url;
                    a.download = filename;
                    document.body.appendChild(a);
                    a.click();
                    window.URL.revokeObjectURL(url);
                    document.body.removeChild(a);
                    
                    // Reset button
                    button.disabled = false;
                    button.innerHTML = originalText;
                    
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'success',
                            title: 'PDF Generated',
                            text: 'Your sales report PDF has been downloaded successfully',
                            timer: 3000,
                            showConfirmButton: false
                        });
                    }
                });
            })
            .catch(error => {
                console.error('Error generating PDF:', error);
                button.disabled = false;
                button.innerHTML = originalText;
                
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: error.message || 'Failed to generate PDF report. Please try again.',
                        timer: 3000
                    });
                } else {
                    alert('Failed to generate PDF report: ' + (error.message || 'Unknown error'));
                }
            });
        });
    }
    
    // Load reports data
    function loadReports() {
        reportsLoading.classList.remove('hidden');
        reportsEmpty.classList.add('hidden');
        reportsTableBody.innerHTML = '';
        
        const reportTypeValue = reportType.value;
        currentReportType = reportTypeValue;
        
        let url = '';
        const params = new URLSearchParams();
        
        switch(reportTypeValue) {
            case 'monthly':
                // Use date range if provided
                if (startDate && startDate.value && endDate && endDate.value) {
                    params.append('start_date', startDate.value);
                    params.append('end_date', endDate.value);
                } else {
                    const today = new Date();
                    const firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
                    const lastDay = new Date(today.getFullYear(), today.getMonth() + 1, 0);
                    params.append('start_date', firstDay.toISOString().split('T')[0]);
                    params.append('end_date', lastDay.toISOString().split('T')[0]);
                }
                
                // Add sort parameter
                if (sortOption && sortOption.value) {
                    params.append('sort', sortOption.value);
                }
                
                url = `/api/reports/monthly-sales?${params.toString()}`;
                updateTableHeaders('monthly');
                break;
            case 'stock':
                url = '/api/reports/stock-management';
                updateTableHeaders('stock');
                break;
        }
        
        fetch(url)
            .then(response => response.json())
            .then(data => {
                reportsLoading.classList.add('hidden');
                
                if (data.success === false) {
                    throw new Error(data.error || 'Failed to load report');
                }
                
                const reportData = data.data || data;
                if (Array.isArray(reportData) && reportData.length === 0) {
                    reportsEmpty.classList.remove('hidden');
                } else if (!Array.isArray(reportData) && Object.keys(reportData).length === 0) {
                    reportsEmpty.classList.remove('hidden');
                } else {
                    renderReportsTable(reportData, reportTypeValue);
                }
            })
            .catch(error => {
                console.error('Error loading reports:', error);
                reportsLoading.classList.add('hidden');
                reportsEmpty.classList.remove('hidden');
            });
    }
    
    // Update table headers based on report type
    function updateTableHeaders(type) {
        const thead = reportsTableHead;
        let headers = '';
        
        switch(type) {
            case 'monthly':
                headers = `
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Transactions</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Sales</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cash</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Card</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Other</th>
                    </tr>
                `;
                reportTitle.textContent = 'Monthly Sales Report';
                const monthRangeText = (startDate && startDate.value && endDate && endDate.value) 
                    ? `${startDate.value} to ${endDate.value}` 
                    : (startDate && startDate.value ? startDate.value.substring(0, 7) : 'this month');
                reportSubtitle.textContent = `Sales report for ${monthRangeText}`;
                break;
            case 'stock':
                headers = `
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Current Stock</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Min Stock</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Max Stock</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                    </tr>
                `;
                reportTitle.textContent = 'Stock Management Report';
                reportSubtitle.textContent = 'Current inventory stock levels and status';
                break;
        }
        
        thead.innerHTML = headers;
    }
    
    // Render reports table
    function renderReportsTable(items, reportType = 'monthly') {
        if (reportType === 'monthly') {
            renderMonthlySalesTable(items);
        } else if (reportType === 'stock') {
            renderStockManagementTable(items);
        }
    }
    
    function renderMonthlySalesTable(data) {
        const dailyData = data.daily_data || [];
        
        if (dailyData.length === 0) {
            reportsTableBody.innerHTML = '';
            return;
        }
        
        reportsTableBody.innerHTML = dailyData.map(day => {
            return `
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">${new Date(day.date).toLocaleDateString()}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">${day.transactions || 0}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-bold text-gray-900">₱${(day.total_sales || 0).toFixed(2)}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">₱${(day.cash || 0).toFixed(2)}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">₱${(day.card || 0).toFixed(2)}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">₱${(day.other || 0).toFixed(2)}</div>
                    </td>
                </tr>
            `;
        }).join('');
        
        // Add summary row
        if (data.summary) {
            reportsTableBody.innerHTML += `
                <tr class="bg-gray-50 font-semibold">
                    <td class="px-6 py-4 text-right">Total:</td>
                    <td class="px-6 py-4 whitespace-nowrap">${data.summary.total_transactions || 0}</td>
                    <td class="px-6 py-4 whitespace-nowrap">₱${(data.summary.total_sales || 0).toFixed(2)}</td>
                    <td class="px-6 py-4 whitespace-nowrap">₱${(data.summary.total_cash || 0).toFixed(2)}</td>
                    <td class="px-6 py-4 whitespace-nowrap">₱${(data.summary.total_card || 0).toFixed(2)}</td>
                    <td class="px-6 py-4 whitespace-nowrap">₱${(data.summary.total_other || 0).toFixed(2)}</td>
                </tr>
            `;
        }
    }
    
    function renderStockManagementTable(items) {
        reportsTableBody.innerHTML = items.map(item => {
            const stockStatus = item.current_stock <= 0 ? 'out_of_stock' : 
                              (item.current_stock <= (item.minimum_stock || 5) ? 'low_stock' : 'in_stock');
            const statusColors = {
                'out_of_stock': 'bg-red-100 text-red-800',
                'low_stock': 'bg-yellow-100 text-yellow-800',
                'in_stock': 'bg-green-100 text-green-800'
            };
            const statusText = {
                'out_of_stock': 'Out of Stock',
                'low_stock': 'Low Stock',
                'in_stock': 'In Stock'
            };
            
            return `
                <tr class="hover:bg-gray-50 ${stockStatus === 'out_of_stock' ? 'bg-red-50' : stockStatus === 'low_stock' ? 'bg-yellow-50' : ''}">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div>
                                <div class="text-sm font-medium text-gray-900">${item.name}</div>
                                <div class="text-xs text-gray-500">${item.barcode || 'N/A'}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800 capitalize">
                            ${(item.category || 'N/A').replace('_', ' ')}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-bold text-gray-900">${item.current_stock || 0}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">${item.minimum_stock || 0}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">${item.maximum_stock || 'N/A'}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full ${statusColors[stockStatus]}">
                            ${statusText[stockStatus]}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <a href="/inventory/search?stock_filter=${stockStatus === 'out_of_stock' ? 'out_of_stock' : 'low_stock'}" 
                           class="text-blue-600 hover:text-blue-900 text-sm font-medium">View Details</a>
                    </td>
                </tr>
            `;
        }).join('');
    }
    
    // Expose functions globally for popup opener fallback
    window.loadReports = loadReports;
    window.renderReportsTable = renderReportsTable;

    // Event listeners
    closeReportsPopup.addEventListener('click', closeReportsPopupFunc);
    
    // Report type change handler
    reportType.addEventListener('change', function() {
        const type = reportType.value;
        
        if (type === 'monthly') {
            dateSelector.classList.remove('hidden');
            // Set default dates (current month range)
            const today = new Date();
            const firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
            const lastDay = new Date(today.getFullYear(), today.getMonth() + 1, 0);
            
            if (startDate) {
                startDate.value = firstDay.toISOString().split('T')[0];
            }
            if (endDate) {
                endDate.value = lastDay.toISOString().split('T')[0];
            }
            
            // Reset sort to default
            if (sortOption) {
                sortOption.value = 'date_desc';
            }
        } else {
            dateSelector.classList.add('hidden');
        }
        
        loadReports();
    });
    
    // Apply date range button handler
    if (applyDateRange) {
        applyDateRange.addEventListener('click', function() {
            // Validate date range
            if (startDate && endDate && startDate.value && endDate.value) {
                if (new Date(startDate.value) > new Date(endDate.value)) {
                    alert('Start date cannot be after end date!');
                    return;
                }
            }
            loadReports();
        });
    }
    
    // Date change handlers - auto-apply when both dates are selected
    if (startDate) {
        startDate.addEventListener('change', function() {
            if (endDate && endDate.value && this.value) {
                if (new Date(this.value) > new Date(endDate.value)) {
                    alert('Start date cannot be after end date!');
                    this.value = endDate.value;
                }
            }
        });
    }
    
    if (endDate) {
        endDate.addEventListener('change', function() {
            if (startDate && startDate.value && this.value) {
                if (new Date(startDate.value) > new Date(this.value)) {
                    alert('End date cannot be before start date!');
                    this.value = startDate.value;
                }
            }
        });
    }
    
    // Sort option change handler
    if (sortOption) {
        sortOption.addEventListener('change', function() {
            if (reportType.value === 'monthly') {
                loadReports();
            }
        });
    }
    
    // Initialize default dates on page load
    if (startDate && endDate) {
        const today = new Date();
        const firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
        const lastDay = new Date(today.getFullYear(), today.getMonth() + 1, 0);
        startDate.value = firstDay.toISOString().split('T')[0];
        endDate.value = lastDay.toISOString().split('T')[0];
    }
    
    // Close popup when clicking outside
    reportsPopup.addEventListener('click', function(e) {
        if (e.target === this) {
            closeReportsPopupFunc();
        }
    });
    
    // Make functions globally available
    window.openReportsPopup = openReportsPopup;
    
    // Initialize on page load - set default report type
    if (reportType) {
        reportType.value = 'monthly';
        updateTableHeaders('monthly');
    }
});
</script>
@endpush