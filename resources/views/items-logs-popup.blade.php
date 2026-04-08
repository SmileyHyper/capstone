<!-- Items Logs Popup Modal -->
<div id="itemsLogsPopup" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-lg shadow-xl max-w-6xl w-full max-h-[90vh] overflow-hidden">
            <!-- Header -->
            <div class="bg-gray-800 text-white px-6 py-4 flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-gray-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7h18M3 12h18M3 17h18"></path>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold">Items Logs</h2>
                        <p class="text-gray-300 text-sm">View all inventory additions </p>
                    </div>
                </div>
                <button id="closeItemsLogsPopup" class="text-gray-300 hover:text-white transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Content -->
            <div class="p-6 overflow-y-auto max-h-[calc(90vh-120px)] custom-scrollbar">
                <!-- Search and Filter -->
                <div class="mb-4 flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                    <div class="flex items-center gap-2 flex-1">
                        <div class="relative flex-1 max-w-md">
                            <input id="itemsLogsSearch" type="text" placeholder="Search product..." 
                                   class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <span class="absolute inset-y-0 left-3 flex items-center text-gray-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </span>
                        </div>
                        <select id="itemsLogsCategory" class="py-2 px-3 border border-gray-300 rounded-lg bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">All categories</option>
                        </select>
                        <button id="itemsLogsApplyFilter" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-semibold hover:bg-blue-700 transition">
                            Apply
                        </button>
                        <button id="itemsLogsClearFilter" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg text-sm font-semibold hover:bg-gray-300 transition hidden">
                            Clear
                        </button>
                    </div>
                </div>

                <!-- Stats -->
                <div class="mb-4 bg-gray-50 rounded-lg p-4 flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Total Logs</p>
                        <p class="text-xl font-semibold text-gray-900" id="itemsLogsTotal">0</p>
                    </div>
                    <div class="text-sm text-gray-500">
                        Showing <span class="font-semibold text-gray-900" id="itemsLogsShowing">0</span> of <span id="itemsLogsTotalCount">0</span>
                    </div>
                </div>

                <!-- Table -->
                <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr id="itemsLogsTableHead">
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No.</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Batch Number</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stocks Left</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Expiration Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Logged At</th>
                                </tr>
                            </thead>
                            <tbody id="itemsLogsTableBody" class="bg-white divide-y divide-gray-200">
                                <tr id="itemsLogsLoading">
                                    <td colspan="7" class="px-6 py-8 text-center" id="itemsLogsLoadingColspan">
                                        <div class="flex items-center justify-center">
                                            <svg class="animate-spin h-8 w-8 text-blue-600" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                            </svg>
                                            <span class="ml-3 text-gray-600">Loading items logs...</span>
                                        </div>
                                    </td>
                                </tr>
                                <tr id="itemsLogsEmpty" class="hidden">
                                    <td colspan="7" class="px-6 py-8 text-center text-gray-500" id="itemsLogsEmptyColspan">No item logs found.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div id="itemsLogsPagination" class="bg-white px-6 py-4 border-t border-gray-200"></div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
let itemsLogsPopupData = {
    currentPage: 1,
    perPage: 15,
    search: '',
    category: '',
    categories: []
};

function openItemsLogsPopup() {
    // Initialize elements if not already done
    initializeItemsLogsPopupElements();
    
    const { popup, searchInput, categorySelect, clearBtn } = itemsLogsPopupElements;
    
    if (!popup) {
        console.error('Items logs popup element not found');
        return;
    }
    
    // Reset state
    itemsLogsPopupData.currentPage = 1;
    itemsLogsPopupData.search = '';
    itemsLogsPopupData.category = '';
    
    // Reset UI
    if (searchInput) searchInput.value = '';
    if (categorySelect) categorySelect.value = '';
    if (clearBtn) clearBtn.classList.add('hidden');
    
    popup.classList.remove('hidden');
    
    // Load categories and data
    if (typeof loadItemsLogsCategories === 'function') {
        loadItemsLogsCategories();
    }
    if (typeof loadItemsLogs === 'function') {
        loadItemsLogs();
    } else {
        console.error('loadItemsLogs function not found');
    }
}

// Make DOM elements globally accessible
let itemsLogsPopupElements = {};

// Initialize elements function that can be called anytime
function initializeItemsLogsPopupElements() {
    if (Object.keys(itemsLogsPopupElements).length === 0 || !itemsLogsPopupElements.popup) {
        itemsLogsPopupElements = {
            popup: document.getElementById('itemsLogsPopup'),
            closeBtn: document.getElementById('closeItemsLogsPopup'),
            tableBody: document.getElementById('itemsLogsTableBody'),
            loading: document.getElementById('itemsLogsLoading'),
            empty: document.getElementById('itemsLogsEmpty'),
            searchInput: document.getElementById('itemsLogsSearch'),
            categorySelect: document.getElementById('itemsLogsCategory'),
            applyBtn: document.getElementById('itemsLogsApplyFilter'),
            clearBtn: document.getElementById('itemsLogsClearFilter'),
            pagination: document.getElementById('itemsLogsPagination'),
            totalEl: document.getElementById('itemsLogsTotal'),
            showingEl: document.getElementById('itemsLogsShowing'),
            totalCountEl: document.getElementById('itemsLogsTotalCount')
        };
    }
    return itemsLogsPopupElements;
}

document.addEventListener('DOMContentLoaded', function() {
    // Initialize elements
    initializeItemsLogsPopupElements();
    const popup = document.getElementById('itemsLogsPopup');
    const closeBtn = document.getElementById('closeItemsLogsPopup');
    const tableBody = document.getElementById('itemsLogsTableBody');
    const loading = document.getElementById('itemsLogsLoading');
    const empty = document.getElementById('itemsLogsEmpty');
    const searchInput = document.getElementById('itemsLogsSearch');
    const categorySelect = document.getElementById('itemsLogsCategory');
    const applyBtn = document.getElementById('itemsLogsApplyFilter');
    const clearBtn = document.getElementById('itemsLogsClearFilter');
    const pagination = document.getElementById('itemsLogsPagination');
    const totalEl = document.getElementById('itemsLogsTotal');
    const showingEl = document.getElementById('itemsLogsShowing');
    const totalCountEl = document.getElementById('itemsLogsTotalCount');
    
    // Elements are already stored in initializeItemsLogsPopupElements()

    function close() {
        if (popup) popup.classList.add('hidden');
    }

    if (closeBtn) closeBtn.addEventListener('click', close);
    if (popup) {
        popup.addEventListener('click', function(e) { 
            if (e.target === popup) close(); 
        });
    }

    // Load categories
    window.loadItemsLogsCategories = function() {
        // Ensure elements are initialized
        initializeItemsLogsPopupElements();
        
        const { categorySelect } = itemsLogsPopupElements;
        if (!categorySelect) {
            console.error('Category select element not found');
            return;
        }
        
        fetch('/api/items-logs?per_page=1')
            .then(r => {
                if (!r.ok) {
                    throw new Error(`HTTP error! status: ${r.status}`);
                }
                return r.json();
            })
            .then(data => {
                const cats = data.categories || [];
                itemsLogsPopupData.categories = cats;
                categorySelect.innerHTML = '<option value="">All categories</option>' + 
                    cats.map(cat => `<option value="${cat}">${cat}</option>`).join('');
            })
            .catch(err => {
                console.error('Error loading categories:', err);
                // Set default empty categories on error
                itemsLogsPopupData.categories = [];
                categorySelect.innerHTML = '<option value="">All categories</option>';
            });
    };

    // Load items logs
    window.loadItemsLogs = function() {
        // Ensure elements are initialized
        initializeItemsLogsPopupElements();
        
        // Use global elements reference
        const { loading, empty, tableBody } = itemsLogsPopupElements;
        if (!loading || !empty || !tableBody) {
            console.error('Items logs popup elements not found', itemsLogsPopupElements);
            return;
        }
        
        loading.classList.remove('hidden');
        empty.classList.add('hidden');
        tableBody.querySelectorAll('tr.data-row')?.forEach(tr => tr.remove());

        const params = new URLSearchParams({ 
            page: String(itemsLogsPopupData.currentPage), 
            per_page: String(itemsLogsPopupData.perPage) 
        });
        if (itemsLogsPopupData.search) params.append('search', itemsLogsPopupData.search);
        if (itemsLogsPopupData.category) params.append('category', itemsLogsPopupData.category);

        fetch('/api/items-logs?' + params.toString())
            .then(r => {
                if (!r.ok) {
                    throw new Error(`HTTP error! status: ${r.status}`);
                }
                return r.json();
            })
            .then(data => {
                const { loading, empty, tableBody, pagination, totalEl, showingEl, totalCountEl } = itemsLogsPopupElements;
                
                if (!loading || !empty || !tableBody) {
                    console.error('Items logs popup elements not initialized');
                    return;
                }
                
                loading.classList.add('hidden');
                
                // Debug logging
                console.log('Items logs API response:', data);
                
                const items = data.data || [];
                console.log('Items count:', items.length);
                const rows = items.map((item, index) => {
                    // Check if this is a merged product by checking if batch exists in item_batches table
                    // For now, we'll check if batch_number matches a batch ID pattern
                    // All items now have batch numbers (new products get ascending numbers, merged get batch IDs)
                    const batchNumber = item.batch_number || '';
                    const hasBatch = batchNumber && batchNumber !== 'N/A' && batchNumber !== null && batchNumber !== '';
                    
                    // Determine if it's merged by checking if batch exists in item_batches (we'll need to check this)
                    // For display purposes, show batch number for all items
                    const batchBadge = hasBatch ? `
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 font-mono" title="Batch Number: ${batchNumber}">
                            Batch #${batchNumber}
                        </span>
                    ` : '<span class="text-gray-400 text-xs">—</span>';
                    
                    // Make row clickable if we have item data (barcode or product name to search)
                    const isClickable = item.barcode || item.product_name;
                    const clickHandler = isClickable ? `onclick="viewItemFromLog('${item.barcode || item.product_name}', '${item.product_name}')"` : '';
                    const rowClass = isClickable ? 'data-row hover:bg-blue-50 cursor-pointer transition-colors' : 'data-row hover:bg-gray-50';
                    
                    return `
                    <tr ${clickHandler} class="${rowClass}" title="${isClickable ? 'Click to view item details' : ''}">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            ${(data.from || 0) + index}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            ${item.category || 'Uncategorized'}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-semibold text-gray-900 flex items-center">
                                ${item.product_name}
                                ${isClickable ? `
                                    <svg class="w-4 h-4 ml-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                ` : ''}
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            ${batchBadge}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${item.stocks_left <= 5 ? 'bg-red-100 text-red-800' : 'bg-emerald-100 text-emerald-800'}">
                                ${parseInt(item.stocks_left || 0).toLocaleString()} units
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            ${item.expiration_date || 'N/A'}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            ${item.created_at || 'N/A'}
                        </td>
                    </tr>
                `;
                }).join('');

                tableBody.insertAdjacentHTML('beforeend', rows);

                if (items.length === 0) {
                    empty.classList.remove('hidden');
                }

                // Update stats
                totalEl.textContent = data.total.toLocaleString();
                showingEl.textContent = items.length;
                totalCountEl.textContent = data.total.toLocaleString();

                // Pagination
                const totalPages = data.last_page || 1;
                let paginationHTML = '<div class="flex flex-col sm:flex-row items-center justify-between gap-4">';
                
                // Mobile pagination
                paginationHTML += '<div class="flex-1 flex justify-between w-full sm:hidden">';
                if (itemsLogsPopupData.currentPage > 1) {
                    paginationHTML += `<button onclick="goToItemsLogsPage(${itemsLogsPopupData.currentPage - 1})" class="pagination-button">`;
                    paginationHTML += '<svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>';
                    paginationHTML += '<span class="ml-1">Previous</span></button>';
                } else {
                    paginationHTML += '<span class="pagination-button disabled"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg><span class="ml-1">Previous</span></span>';
                }
                if (itemsLogsPopupData.currentPage < totalPages) {
                    paginationHTML += `<button onclick="goToItemsLogsPage(${itemsLogsPopupData.currentPage + 1})" class="pagination-button">`;
                    paginationHTML += '<span class="mr-1">Next</span>';
                    paginationHTML += '<svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg></button>';
                } else {
                    paginationHTML += '<span class="pagination-button disabled"><span class="mr-1">Next</span><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg></span>';
                }
                paginationHTML += '</div>';

                // Desktop pagination
                paginationHTML += '<div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between w-full">';
                paginationHTML += `<div class="pagination-info">Showing <span class="font-medium">${data.from || 0}</span> to <span class="font-medium">${data.to || 0}</span> of <span class="font-medium">${data.total || 0}</span> results</div>`;
                paginationHTML += '<div class="pagination-wrapper"><nav class="flex items-center gap-2">';
                
                // Previous button
                if (itemsLogsPopupData.currentPage > 1) {
                    paginationHTML += `<a href="#" onclick="goToItemsLogsPage(${itemsLogsPopupData.currentPage - 1}); return false;" class="pagination-button">`;
                    paginationHTML += '<svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg></a>';
                } else {
                    paginationHTML += '<span class="pagination-button disabled"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg></span>';
                }

                // Page numbers
                const start = Math.max(1, itemsLogsPopupData.currentPage - 2);
                const end = Math.min(totalPages, itemsLogsPopupData.currentPage + 2);
                for (let i = start; i <= end; i++) {
                    if (i === itemsLogsPopupData.currentPage) {
                        paginationHTML += `<span class="pagination-button active">${i}</span>`;
                    } else {
                        paginationHTML += `<a href="#" onclick="goToItemsLogsPage(${i}); return false;" class="pagination-button">${i}</a>`;
                    }
                }

                // Next button
                if (itemsLogsPopupData.currentPage < totalPages) {
                    paginationHTML += `<a href="#" onclick="goToItemsLogsPage(${itemsLogsPopupData.currentPage + 1}); return false;" class="pagination-button">`;
                    paginationHTML += '<svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg></a>';
                } else {
                    paginationHTML += '<span class="pagination-button disabled"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg></span>';
                }
                
                paginationHTML += '</nav></div></div></div>';
                pagination.innerHTML = paginationHTML;
            })
            .catch(err => {
                console.error('Error loading items logs:', err);
                const { loading, empty, tableBody } = itemsLogsPopupElements;
                if (!loading || !empty || !tableBody) return;
                
                loading.classList.add('hidden');
                empty.classList.add('hidden');
                // Show error message
                const errorMessage = err.message || 'Unknown error occurred';
                tableBody.innerHTML = `
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-center">
                            <div class="flex flex-col items-center">
                                <svg class="w-12 h-12 text-red-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <p class="text-red-600 font-semibold mb-1">Error loading items logs</p>
                                <p class="text-gray-500 text-sm">${errorMessage}</p>
                                <button onclick="loadItemsLogs()" class="mt-3 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                                    Try Again
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
            });
    }

    window.openItemsLogsPopup = openItemsLogsPopup;
    window.goToItemsLogsPage = function(newPage) {
        itemsLogsPopupData.currentPage = newPage;
        loadItemsLogs();
    };
    
    // Function to view item details from item log
    window.viewItemFromLog = function(barcode, productName) {
        if (!barcode && !productName) {
            console.error('No barcode or product name provided');
            if (window.Swal) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Item information not available',
                    timer: 2000,
                    showConfirmButton: false
                });
            }
            return;
        }
        
        // Check if loadItemForView function exists (from inventory-popup)
        if (typeof loadItemForView === 'function') {
            let inventoryId = null;
            
            // Try to find the inventory item by barcode first
            if (barcode) {
                fetch(`/api/inventory/search?barcode=${encodeURIComponent(barcode)}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success && data.product && data.product.id) {
                            inventoryId = data.product.id;
                            showItemDetailsModal(inventoryId);
                        } else {
                            // Try searching by name if barcode search failed
                            searchByNameAndShow(productName);
                        }
                    })
                    .catch(error => {
                        console.error('Error searching by barcode:', error);
                        // Try searching by name as fallback
                        if (productName) {
                            searchByNameAndShow(productName);
                        } else {
                            showError('Item not found in inventory');
                        }
                    });
            } else if (productName) {
                // Search by name directly
                searchByNameAndShow(productName);
            }
        } else {
            // Fallback: navigate to inventory page
            const searchTerm = barcode || productName;
            window.location.href = `/inventory?search=${encodeURIComponent(searchTerm)}`;
        }
        
        // Helper function to search by name
        function searchByNameAndShow(name) {
            fetch(`/api/cashier/product-search?query=${encodeURIComponent(name)}`)
                .then(response => response.json())
                .then(searchData => {
                    if (searchData && searchData.length > 0 && searchData[0].id) {
                        showItemDetailsModal(searchData[0].id);
                    } else {
                        showError('Item not found in inventory');
                    }
                })
                .catch(error => {
                    console.error('Error searching by name:', error);
                    showError('Error searching for item');
                });
        }
        
        // Helper function to show item details modal
        function showItemDetailsModal(itemId) {
            if (!itemId) {
                showError('Item ID not found');
                return;
            }
            
            // Load item and show modal
            loadItemForView(itemId);
            
            // Wait a bit for the modal to be ready, then show it
            setTimeout(() => {
                const viewModal = document.getElementById('viewItemModal');
                if (viewModal) {
                    viewModal.classList.remove('hidden');
                    viewModal.classList.add('popup-enter');
                    
                    // Close items logs popup
                    const itemsLogsPopup = document.getElementById('itemsLogsPopup');
                    if (itemsLogsPopup) {
                        itemsLogsPopup.classList.add('hidden');
                    }
                } else {
                    showError('View modal not available');
                }
            }, 100);
        }
        
        // Helper function to show error
        function showError(message) {
            if (window.Swal) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: message,
                    timer: 3000,
                    showConfirmButton: false
                });
            } else {
                alert(message);
            }
        }
    };

    // Search with debounce
    let searchTimeout;
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                itemsLogsPopupData.search = this.value.trim();
                itemsLogsPopupData.currentPage = 1;
                loadItemsLogs();
            }, 400);
        });
    }

    // Apply filter
    if (applyBtn) {
        applyBtn.addEventListener('click', function() {
            itemsLogsPopupData.category = categorySelect.value;
            itemsLogsPopupData.currentPage = 1;
            if (itemsLogsPopupData.category || itemsLogsPopupData.search) {
                clearBtn.classList.remove('hidden');
            } else {
                clearBtn.classList.add('hidden');
            }
            loadItemsLogs();
        });
    }

    // Clear filter
    if (clearBtn) {
        clearBtn.addEventListener('click', function() {
            searchInput.value = '';
            categorySelect.value = '';
            itemsLogsPopupData.search = '';
            itemsLogsPopupData.category = '';
            itemsLogsPopupData.currentPage = 1;
            clearBtn.classList.add('hidden');
            loadItemsLogs();
        });
    }
});
</script>
@endpush