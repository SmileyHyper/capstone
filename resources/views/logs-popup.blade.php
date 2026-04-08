<!-- Logs Popup Modal -->
<div id="logsPopup" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-lg shadow-xl max-w-5xl w-full max-h-[90vh] overflow-hidden">
            <!-- Header -->
            <div class="bg-gray-800 text-white px-6 py-4 flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-gray-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3M12 22a10 10 0 110-20 10 10 0 010 20z"></path>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold">Logs</h2>
                        <p class="text-gray-300 text-sm">Cashier time-in and time-out records</p>
                    </div>
                </div>
                <button id="closeLogsPopup" class="text-gray-300 hover:text-white transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Content -->
            <div class="p-6 overflow-y-auto max-h-[calc(90vh-120px)]">
                <div class="mb-4 flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                    <div class="flex items-center gap-2">
                        <input id="logsSearch" type="text" placeholder="Search by name..." class="px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <select id="logsPerPage" class="px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="10">10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                        </select>
                    </div>
                </div>

                <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Time In</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Time Out</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Total Sales</th>
                                </tr>
                            </thead>
                            <tbody id="logsTableBody" class="bg-white divide-y divide-gray-200">
                                <tr id="logsLoading" class="hidden">
                                    <td colspan="5" class="px-6 py-8 text-center">
                                        <div class="flex items-center justify-center">
                                            <svg class="animate-spin h-8 w-8 text-blue-600" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                            </svg>
                                            <span class="ml-3 text-gray-600">Loading logs...</span>
                                        </div>
                                    </td>
                                </tr>
                                <tr id="logsEmpty" class="hidden">
                                    <td colspan="5" class="px-6 py-8 text-center text-gray-500">No logs found</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div id="logsPagination" class="bg-gray-50 px-4 py-3 flex items-center justify-between border-t border-gray-200"></div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function openLogsPopup() {
    const popup = document.getElementById('logsPopup');
    popup.classList.remove('hidden');
    loadLogs();
}

document.addEventListener('DOMContentLoaded', function() {
    const popup = document.getElementById('logsPopup');
    const closeBtn = document.getElementById('closeLogsPopup');
    const logsTableBody = document.getElementById('logsTableBody');
    const logsLoading = document.getElementById('logsLoading');
    const logsEmpty = document.getElementById('logsEmpty');
    const logsSearch = document.getElementById('logsSearch');
    const logsPerPage = document.getElementById('logsPerPage');
    const logsPagination = document.getElementById('logsPagination');

    let page = 1;
    let perPage = parseInt(logsPerPage.value || '10');
    let search = '';

    function close() {
        popup.classList.add('hidden');
    }

    closeBtn.addEventListener('click', close);
    popup.addEventListener('click', function(e) { if (e.target === popup) close(); });

    logsPerPage.addEventListener('change', function() {
        perPage = parseInt(this.value || '10');
        page = 1;
        loadLogs();
    });

    let searchTimeout;
    logsSearch.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            search = this.value || '';
            page = 1;
            loadLogs();
        }, 400);
    });

    window.openLogsPopup = openLogsPopup;

    window.goToLogsPage = function(newPage) {
        page = newPage;
        loadLogs();
    }

    window.loadLogs = function() {
        logsLoading.classList.remove('hidden');
        logsEmpty.classList.add('hidden');
        logsTableBody.querySelectorAll('tr.data-row')?.forEach(tr => tr.remove());

        const params = new URLSearchParams({ page: String(page), per_page: String(perPage) });
        if (search) params.append('search', search);

        fetch('/api/logs?' + params.toString())
            .then(r => r.json())
            .then(data => {
                logsLoading.classList.add('hidden');
                const rows = (data.data || []).map(item => `
                    <tr class="data-row hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${item.name || ''}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">${item.user_email || ''}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">${item.time_in ? new Date(item.time_in).toLocaleString() : ''}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">${item.time_out ? new Date(item.time_out).toLocaleString() : '<span class="text-amber-600">—</span>'}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right font-semibold">${item.total_sales !== null ? ('₱' + Number(item.total_sales).toFixed(2)) : '—'}</td>
                    </tr>
                `).join('');

                logsTableBody.insertAdjacentHTML('beforeend', rows);

                if ((data.data || []).length === 0) {
                    logsEmpty.classList.remove('hidden');
                }

                // Pagination controls
                const totalPages = data.total_pages || 1;
                let html = '<div class="flex-1 flex justify-between sm:hidden">';
                if (page > 1) html += `<button onclick="goToLogsPage(${page - 1})" class="px-3 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">Previous</button>`;
                if (page < totalPages) html += `<button onclick="goToLogsPage(${page + 1})" class="px-3 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">Next</button>`;
                html += '</div>';

                html += '<div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">';
                html += `<div><p class="text-sm text-gray-700">Showing <span class="font-medium">${data.from || 0}</span> to <span class="font-medium">${data.to || 0}</span> of <span class="font-medium">${data.total || 0}</span> results</p></div>`;
                html += '<div><nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px" aria-label="Pagination">';
                if (page > 1) html += `<button onclick="goToLogsPage(${page - 1})" class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">Previous</button>`;
                const start = Math.max(1, page - 2);
                const end = Math.min(totalPages, page + 2);
                for (let i = start; i <= end; i++) {
                    if (i === page) {
                        html += `<span class="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-blue-600 text-sm font-medium text-white">${i}</span>`;
                    } else {
                        html += `<button onclick="goToLogsPage(${i})" class="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50">${i}</button>`;
                    }
                }
                if (page < totalPages) html += `<button onclick="goToLogsPage(${page + 1})" class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">Next</button>`;
                html += '</nav></div></div>';

                logsPagination.innerHTML = html;
            })
            .catch(() => {
                logsLoading.classList.add('hidden');
                logsEmpty.classList.remove('hidden');
            });
    }
});
</script>
@endpush