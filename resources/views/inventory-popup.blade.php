<!-- Inventory Popup Modal -->
<div id="inventoryPopup" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-lg shadow-xl max-w-6xl w-full max-h-[90vh] overflow-hidden">
            <!-- Popup Header -->
            <div class="bg-gray-800 text-white px-6 py-4 flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-gray-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold">Inventory Management</h2>
                        <p class="text-gray-300 text-sm">Manage your products and stock</p>
                    </div>
                </div>
                <button id="closeInventoryPopup" class="text-gray-300 hover:text-white transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Popup Content -->
            <div class="p-6 overflow-y-auto max-h-[calc(90vh-120px)]">
                <!-- Include search section -->
                @include('inventory.partials._popup-search')

                <!-- Inventory Table -->
                <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100" onclick="sortTable('batch_number')">
                                        Batch <svg class="w-4 h-4 inline ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path></svg>
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100" onclick="sortTable('name')">
                                        Item <svg class="w-4 h-4 inline ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path></svg>
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100" onclick="sortTable('barcode')">
                                        Barcode <svg class="w-4 h-4 inline ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path></svg>
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100" onclick="sortTable('current_stock')">
                                        Stock <svg class="w-4 h-4 inline ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path></svg>
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100" onclick="sortTable('selling_price')">
                                        Price <svg class="w-4 h-4 inline ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path></svg>
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100" onclick="sortTable('Status')">
                                        Status <svg class="w-4 h-4 inline ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path></svg>
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="inventoryTableBody" class="bg-white divide-y divide-gray-200">
                                <!-- Inventory items will be loaded here -->
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Pagination -->
                <div id="paginationContainer" class="mt-6 flex items-center justify-between">
                    <div class="flex items-center space-x-2">
                        <span class="text-sm text-gray-700">Show</span>
                        <select id="itemsPerPage" class="px-3 py-1 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="10">10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                        </select>
                        <span class="text-sm text-gray-700">items per page</span>
                    </div>
                    <div id="pagination" class="flex items-center space-x-2">
                        <!-- Pagination buttons will be generated here -->
                    </div>
                </div>

                <!-- Loading State -->
                <div id="inventoryLoading" class="flex items-center justify-center py-12">
                    <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
                    <span class="ml-2 text-gray-600">Loading inventory...</span>
                </div>

                <!-- Empty State -->
                <div id="inventoryEmpty" class="hidden flex items-center justify-center py-12">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-gray-100 rounded-lg flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            </svg>
                        </div>
                        <p class="text-lg font-semibold text-gray-600">No inventory items found</p>
                        <p class="text-sm text-gray-500">Start by adding your first inventory item</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add/Edit Item Modal -->
<div id="itemModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-hidden">
            <!-- Modal Header -->
            <div class="bg-gray-800 text-white px-6 py-4 flex items-center justify-between">
                <h3 id="itemModalTitle" class="text-xl font-bold">Add New Item</h3>
                <button id="closeItemModal" class="text-gray-300 hover:text-white transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Modal Content -->
            <div class="p-6 overflow-y-auto max-h-[calc(90vh-120px)]">
                <form id="itemForm">
                    @csrf
                    <input type="hidden" id="itemId" name="id">
                    
                    <!-- Use the form structure from create.blade.php -->
                    @include('inventory.partials._form')
                </form>
            </div>
        </div>
    </div>
</div>

<!-- View Item Modal -->
<div id="viewItemModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-hidden">
            <!-- Modal Header -->
            <div class="bg-gray-800 text-white px-6 py-4 flex items-center justify-between">
                <h3 class="text-xl font-bold">Item Details</h3>
                <button id="closeViewItemModal" class="text-gray-300 hover:text-white transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Modal Content -->
            <div class="p-6 overflow-y-auto max-h-[calc(90vh-120px)]" id="viewItemContent">
                <!-- Item details will be loaded here -->
            </div>
        </div>
    </div>
</div>

<style>
    /* Popup animations */
    .popup-enter {
        animation: popupEnter 0.3s ease-out;
    }
    
    .popup-exit {
        animation: popupExit 0.3s ease-in;
    }
    
    @keyframes popupEnter {
        from {
            opacity: 0;
            transform: scale(0.9) translateY(-20px);
        }
        to {
            opacity: 1;
            transform: scale(1) translateY(0);
        }
    }
    
    @keyframes popupExit {
        from {
            opacity: 1;
            transform: scale(1) translateY(0);
        }
        to {
            opacity: 0;
            transform: scale(0.9) translateY(-20px);
        }
    }
    
    /* Table row hover effects */
    .inventory-row:hover {
        background-color: #f9fafb;
    }
    
    /* Status badges */
    .status-badge {
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 600;
    }
    
    .status-active {
        background-color: #dcfce7;
        color: #166534;
    }
    
    .status-inactive {
        background-color: #fef3c7;
        color: #92400e;
    }
    
    .status-discontinued {
        background-color: #fee2e2;
        color: #991b1b;
    }
    
    .stock-in-stock {
        background-color: #dcfce7;
        color: #166534;
    }
    
    .stock-low-stock {
        background-color: #fef3c7;
        color: #92400e;
    }
    
    .stock-out-of-stock {
        background-color: #fee2e2;
        color: #991b1b;
    }
</style>

<script>
// Define functions globally immediately so they're available for onclick handlers  
let inventoryPopupData = null;
let nextBatchNumber = 1;

// Helper to safely read CSRF token when needed (non-GET requests)
function getCsrfToken() {
    const meta = document.querySelector('meta[name="csrf-token"]');
    return meta ? meta.getAttribute('content') : '';
}

// Robust JSON fetch that requests JSON and handles non-JSON responses (e.g., auth redirects)
async function fetchJson(url, options = {}) {
    const headers = Object.assign({ 'Accept': 'application/json' }, options.headers || {});
    const response = await fetch(url, Object.assign({}, options, { headers }));
    const contentType = response.headers.get('content-type') || '';
    let parsed = null;
    let rawText = '';
    try {
        rawText = await response.text();
        if (contentType.includes('application/json')) {
            parsed = rawText ? JSON.parse(rawText) : null;
        }
    } catch (e) {
        // ignore parse errors; will handle below
    }
    if (!response.ok) {
        const message = (parsed && (parsed.message || parsed.error)) || rawText || `Request failed (${response.status})`;
        throw { status: response.status, message, data: parsed };
    }
    if (parsed !== null) return parsed;
    // Successful but not JSON: likely an HTML login page due to auth middleware
    throw { status: response.status, message: 'Not authenticated or unexpected response. Please log in and try again.' };
}

function openInventoryPopup() {
    const inventoryPopup = document.getElementById('inventoryPopup');
    if (!inventoryPopup) {
        console.error('Inventory popup element not found');
        return;
    }
    
    inventoryPopup.classList.remove('hidden');
    inventoryPopup.classList.add('popup-enter');
    
    // Load inventory data
    const inventoryLoading = document.getElementById('inventoryLoading');
    const inventoryEmpty = document.getElementById('inventoryEmpty');
    const inventoryTableBody = document.getElementById('inventoryTableBody');
    
    if (inventoryLoading) inventoryLoading.classList.remove('hidden');
    if (inventoryEmpty) inventoryEmpty.classList.add('hidden');
    if (inventoryTableBody) inventoryTableBody.innerHTML = '';
    
    // Call loadInventory if it exists (after DOM is loaded)
    if (typeof loadInventory === 'function') {
        loadInventory();
    } else {
        // Fallback: direct fetch
        fetch('/api/inventory')
            .then(response => response.json())
            .then(data => {
                if (inventoryLoading) inventoryLoading.classList.add('hidden');
                if (data.data && data.data.length > 0) {
                    if (inventoryEmpty) inventoryEmpty.classList.add('hidden');
                    computeNextBatchNumber(data.data);
                    renderInventoryTable(data.data);
                } else {
                    if (inventoryEmpty) inventoryEmpty.classList.remove('hidden');
                    computeNextBatchNumber([]);
                }
            })
            .catch(error => {
                console.error('Error loading inventory:', error);
                if (inventoryLoading) inventoryLoading.classList.add('hidden');
                if (inventoryEmpty) inventoryEmpty.classList.remove('hidden');
            });
    }
}

// Helper function to render inventory table
function computeNextBatchNumber(items) {
    let maxBatch = 0;
    if (Array.isArray(items)) {
        items.forEach(item => {
            const numeric = parseInt(item?.batch_number, 10);
            if (!isNaN(numeric) && numeric > maxBatch) {
                maxBatch = numeric;
            }
        });
    }
    nextBatchNumber = maxBatch + 1 || 1;
    updateBatchNumberInputs(nextBatchNumber);
}

function updateBatchNumberInputs(value) {
    const batchDisplayInput = document.getElementById('itemBatchNumberDisplay');
    const batchHiddenInput = document.getElementById('itemBatchNumber');
    if (batchDisplayInput) {
        batchDisplayInput.value = `Batch #${value}`;
    }
    if (batchHiddenInput) {
        batchHiddenInput.value = value;
    }
}

function formatBatchDisplay(item) {
    const batchNumber = item?.batch_number || item?.id || '';
    let formattedDate = '';
    let sourceDate = item?.date || item?.created_at;

    if (!sourceDate && typeof item.created_display === 'string') {
        sourceDate = item.created_display;
    }

    if (sourceDate) {
        const dateObj = new Date(sourceDate);
        if (!isNaN(dateObj.getTime())) {
            const month = String(dateObj.getMonth() + 1).padStart(2, '0');
            const day = String(dateObj.getDate()).padStart(2, '0');
            const year = dateObj.getFullYear();
            formattedDate = `${month}-${day}-${year}`;
        }
    }

    if (batchNumber && formattedDate) {
        return `Batch#${batchNumber} (${formattedDate})`;
    }
    if (batchNumber) {
        return `Batch#${batchNumber}`;
    }
    return formattedDate ? `Batch (${formattedDate})` : 'Batch#N/A';
}

function renderInventoryTable(items) {
    const inventoryTableBody = document.getElementById('inventoryTableBody');
    if (!inventoryTableBody) return;
    
    inventoryTableBody.innerHTML = items.map(item => {
        const batchDisplay = formatBatchDisplay(item);
        
        return `
        <tr class="inventory-row hover:bg-gray-50">
            <td class="px-6 py-4 whitespace-nowrap">
                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                    ${batchDisplay}
                </span>
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                    </div>
                    <div>
                        <div class="text-sm font-medium text-gray-900">${item.name}</div>
                        <div class="text-sm text-gray-500 capitalize">${item.category ? item.category.replace('_', ' ') : ''}</div>
                    </div>
                </div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">
                    ${item.barcode}
                </span>
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm text-gray-900">${item.current_stock}</div>
                <div class="text-xs text-gray-500">units</div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm font-medium text-gray-900">₱${parseFloat(item.selling_price || 0).toFixed(2)}</div>
                <div class="text-xs text-gray-500">Cost: ₱${parseFloat(item.cost_price || 0).toFixed(2)}</div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
                ${item.current_stock <= 0 ? '<span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">Out of Stock</span>' : 
                  item.current_stock <= 5 ? '<span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">Low Stock</span>' :
                  '<span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">In Stock</span>'}
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                <div class="flex items-center space-x-2">
                    <button onclick="window.openViewItemModal(${item.id})" class="text-blue-600 hover:text-blue-900" title="View">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                    </button>
                    <button onclick="window.deleteItem(${item.id})" class="text-red-600 hover:text-red-900" title="Delete">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                    </button>
                </div>
            </td>
        </tr>
        `;
    }).join('');
}

// Stub functions that will be replaced by DOMContentLoaded definitions
window.openViewItemModal = function(id) { console.log('View item:', id); };
window.openItemModalEdit = function(id) { console.log('Edit item:', id); };
window.deleteItem = function(id) { 
    if (confirm('Are you sure you want to delete this item?')) {
        fetch('/api/inventory/' + id, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'),
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                openInventoryPopup(); // Reload
                if (window.Swal) {
                    Swal.fire({ icon: 'success', title: 'Success', text: data.message, timer: 2000 });
                }
            }
        })
        .catch(error => console.error('Error:', error));
    }
};

document.addEventListener('DOMContentLoaded', function() {
    // Popup elements
    const inventoryPopup = document.getElementById('inventoryPopup');
    const itemModal = document.getElementById('itemModal');
    const viewItemModal = document.getElementById('viewItemModal');
    const inventoryTableBody = document.getElementById('inventoryTableBody');
    const inventoryLoading = document.getElementById('inventoryLoading');
    const inventoryEmpty = document.getElementById('inventoryEmpty');
    
    // Buttons
    const closeInventoryPopup = document.getElementById('closeInventoryPopup');
    const closeItemModal = document.getElementById('closeItemModal');
    const closeViewItemModal = document.getElementById('closeViewItemModal');
    // Get buttons - check if they exist
    const addNewItemBtn = document.getElementById('addNewItemBtn');
    const cancelItemBtn = document.getElementById('cancelItemBtn');
    
    // Forms
    const itemForm = document.getElementById('itemForm');
    const itemNameEl = document.getElementById('itemName');
    const itemBarcodeEl = document.getElementById('itemBarcode');
    const barcodeStatusEl = document.getElementById('itemBarcodeStatus');
    const barcodeExistsEl = document.getElementById('itemBarcodeExists');
    const barcodeAvailableEl = document.getElementById('itemBarcodeAvailable');
    const duplicateOptionsEl = document.getElementById('duplicateOptions');
    const duplicateDetailsEl = document.getElementById('duplicateDetails');
    const duplicateModeHiddenEl = document.getElementById('itemDuplicateMode');
    const duplicateModeNewEl = document.getElementById('duplicateModeNew');
    const duplicateModeMergeEl = document.getElementById('duplicateModeMerge');
    const itemSupplierEl = document.getElementById('itemSupplier');
    const itemCategoryEl = document.getElementById('itemCategory');
    const itemSubcategoryEl = document.getElementById('itemSubcategory');
    const itemSubcategoryContainer = document.getElementById('itemSubcategoryContainer');
    let barcodeCheckTimeout = null;
    
    // Search and filters
    const inventorySearch = document.getElementById('inventorySearch');
    const categoryFilter = document.getElementById('categoryFilter');
    const stockFilter = document.getElementById('stockFilter');
    
    // Populate category filter
    const categories = @json(config('inventory_categories.categories'));
    if (categoryFilter) {
        categories.forEach(cat => {
            const option = document.createElement('option');
            option.value = cat.category;
            option.textContent = cat.category;
            categoryFilter.appendChild(option);
        });
    }
    
    // Populate item category dropdown in modal
    if (itemCategoryEl) {
        categories.forEach(cat => {
            const option = document.createElement('option');
            option.value = cat.category;
            option.textContent = cat.category;
            itemCategoryEl.appendChild(option);
        });
        
        // Handle category change to show/hide subcategory
        itemCategoryEl.addEventListener('change', function() {
            const selectedCategory = categories.find(cat => cat.category === this.value);
            
            // Clear subcategory dropdown
            if (itemSubcategoryEl) {
                itemSubcategoryEl.innerHTML = '<option value="">Select Subcategory</option>';
            }
            
            // Show/hide subcategory based on whether category has subcategories
            if (selectedCategory && selectedCategory.subcategories && selectedCategory.subcategories.length > 0) {
                if (itemSubcategoryContainer) itemSubcategoryContainer.classList.remove('hidden');
                
                // Populate subcategories
                if (itemSubcategoryEl) {
                    selectedCategory.subcategories.forEach(subcat => {
                        const option = document.createElement('option');
                        option.value = subcat.subcategory;
                        option.textContent = subcat.subcategory;
                        itemSubcategoryEl.appendChild(option);
                    });
                }
            } else {
                if (itemSubcategoryContainer) itemSubcategoryContainer.classList.add('hidden');
            }
        });
    }

    // Duplicate barcode helpers
    function setDuplicateMode(mode) {
        const normalized = mode === 'merge_stock' ? 'merge_stock' : 'new_entry';
        if (duplicateModeHiddenEl) {
            duplicateModeHiddenEl.value = normalized;
        }
        if (duplicateModeNewEl && normalized === 'new_entry') {
            duplicateModeNewEl.checked = true;
        }
        if (duplicateModeMergeEl && normalized === 'merge_stock') {
            duplicateModeMergeEl.checked = true;
        }
        if (duplicateDetailsEl) {
            duplicateDetailsEl.textContent = normalized === 'merge_stock'
                ? 'Existing stock will increase using the quantity you enter.'
                : 'A brand-new batch entry is created even though the barcode already exists.';
        }
    }

    function hideBarcodeStatus() {
        if (barcodeStatusEl) barcodeStatusEl.classList.add('hidden');
        if (barcodeExistsEl) barcodeExistsEl.classList.add('hidden');
        if (barcodeAvailableEl) barcodeAvailableEl.classList.add('hidden');
        if (duplicateOptionsEl) duplicateOptionsEl.classList.add('hidden');
        setDuplicateMode('new_entry');
    }

    function showBarcodeAvailable() {
        if (!barcodeStatusEl || !barcodeAvailableEl) return;
        barcodeStatusEl.classList.remove('hidden');
        barcodeAvailableEl.classList.remove('hidden');
        barcodeExistsEl?.classList.add('hidden');
        if (duplicateOptionsEl) duplicateOptionsEl.classList.add('hidden');
        setDuplicateMode('new_entry');
    }

    function showBarcodeExists(item) {
        if (!barcodeStatusEl || !barcodeExistsEl) return;
        barcodeStatusEl.classList.remove('hidden');
        barcodeExistsEl.classList.remove('hidden');
        barcodeAvailableEl?.classList.add('hidden');
        if (duplicateOptionsEl) duplicateOptionsEl.classList.remove('hidden');
        const warning = document.getElementById('itemBarcodeExistsText');
        if (warning && item) {
            warning.textContent = `Currently assigned to "${item.name}" (stock: ${item.current_stock} units). Choose whether to merge or create a new batch.`;
        }
        setDuplicateMode('new_entry');
    }

    function debounceBarcodeCheck(value) {
        clearTimeout(barcodeCheckTimeout);
        hideBarcodeStatus();
        if (!value || value.length < 3) return;
        barcodeCheckTimeout = setTimeout(() => checkBarcodeAvailability(value), 450);
    }

    function checkBarcodeAvailability(barcode) {
        fetch(`/api/inventory/check-barcode/${encodeURIComponent(barcode)}`)
            .then(response => response.json())
            .then(data => {
                if (data.exists) {
                    showBarcodeExists(data.item);
                } else {
                    showBarcodeAvailable();
                }
            })
            .catch(() => {
                hideBarcodeStatus();
            });
    }

    // Duplicate mode radio listeners
    if (duplicateModeNewEl) {
        duplicateModeNewEl.addEventListener('change', () => {
            if (duplicateModeNewEl.checked) {
                setDuplicateMode('new_entry');
            }
        });
    }
    if (duplicateModeMergeEl) {
        duplicateModeMergeEl.addEventListener('change', () => {
            if (duplicateModeMergeEl.checked) {
                setDuplicateMode('merge_stock');
            }
        });
    }

    // Barcode/name watchers
    if (itemNameEl) {
        itemNameEl.addEventListener('input', function() {
            if (!itemForm || itemForm.dataset.mode === 'edit') return;
            if (!itemBarcodeEl || itemBarcodeEl.value?.trim()) return;
            const digits = this.value.replace(/\D/g, '');
            if (digits.length > 0) {
                itemBarcodeEl.value = '123' + digits.padStart(9, '0');
                debounceBarcodeCheck(itemBarcodeEl.value);
            }
        });
    }

    if (itemBarcodeEl) {
        itemBarcodeEl.addEventListener('input', function() {
            debounceBarcodeCheck(this.value.trim());
        });
    }

    hideBarcodeStatus();
    
    // Close inventory popup
    function closeInventoryPopupFunc() {
        if (!inventoryPopup) return;
        inventoryPopup.classList.add('popup-exit');
        setTimeout(() => {
            inventoryPopup.classList.add('hidden');
            inventoryPopup.classList.remove('popup-enter', 'popup-exit');
        }, 300);
    }
    
    // Open item modal for adding
    function openItemModal() {
        itemModal.classList.remove('hidden');
        itemModal.classList.add('popup-enter');
        document.getElementById('itemModalTitle').textContent = 'Add New Item';
        if (itemForm) {
            itemForm.reset();
            itemForm.dataset.mode = 'create';
        }
        const itemIdEl = document.getElementById('itemId');
        if (itemIdEl) itemIdEl.value = '';
        hideBarcodeStatus();
        updateBatchNumberInputs(nextBatchNumber);
    }
    
    // Open item modal for editing
    function openItemModalEdit(itemId) {
        itemModal.classList.remove('hidden');
        itemModal.classList.add('popup-enter');
        document.getElementById('itemModalTitle').textContent = 'Edit Item';
        if (itemForm) {
            itemForm.dataset.mode = 'edit';
        }
        hideBarcodeStatus();
        loadItemForEdit(itemId);
    }
    
    // Close item modal
    function closeItemModalFunc() {
        itemModal.classList.add('popup-exit');
        setTimeout(() => {
            itemModal.classList.add('hidden');
            itemModal.classList.remove('popup-enter', 'popup-exit');
        }, 300);
    }
    
    // Open view item modal
    function openViewItemModal(itemId) {
        viewItemModal.classList.remove('hidden');
        viewItemModal.classList.add('popup-enter');
        loadItemForView(itemId);
    }
    
    // Close view item modal
    function closeViewItemModalFunc() {
        viewItemModal.classList.add('popup-exit');
        setTimeout(() => {
            viewItemModal.classList.add('hidden');
            viewItemModal.classList.remove('popup-enter', 'popup-exit');
        }, 300);
    }
    
    // Load inventory data
    function loadInventory() {
        inventoryLoading.classList.remove('hidden');
        inventoryTableBody.innerHTML = '';
        inventoryEmpty.classList.add('hidden');
        
        const searchQuery = inventorySearch?.value || '';
        const category = categoryFilter?.value || '';
        const stockFilterValue = stockFilter?.value || '';
        const minPriceEl = document.getElementById('minPrice');
        const maxPriceEl = document.getElementById('maxPrice');
        const minStockEl = document.getElementById('minStock');
        const maxStockEl = document.getElementById('maxStock');
        const startDateEl = document.getElementById('startDate');
        const endDateEl = document.getElementById('endDate');
        const minPrice = minPriceEl?.value || '';
        const maxPrice = maxPriceEl?.value || '';
        const minStock = minStockEl?.value || '';
        const maxStock = maxStockEl?.value || '';
        const startDate = startDateEl?.value || '';
        const endDate = endDateEl?.value || '';
        
        const params = new URLSearchParams();
        if (searchQuery) params.append('query', searchQuery);
        if (category) params.append('category', category);
        if (stockFilterValue) params.append('stock_filter', stockFilterValue);
        if (minPrice) params.append('min_price', minPrice);
        if (maxPrice) params.append('max_price', maxPrice);
        if (minStock) params.append('min_stock', minStock);
        if (maxStock) params.append('max_stock', maxStock);
        if (startDate) params.append('start_date', startDate);
        if (endDate) params.append('end_date', endDate);
        params.append('page', currentPage);
        params.append('per_page', itemsPerPage);
        params.append('sort_field', sortField);
        params.append('sort_direction', sortDirection);
        
        const url = '/api/inventory' + (params.toString() ? '?' + params.toString() : '');
        
        // GET: request JSON explicitly and handle auth redirects
        fetchJson(url)
        .then(data => {
            inventoryLoading.classList.add('hidden');
            if (data.data && data.data.length === 0) {
                inventoryEmpty.classList.remove('hidden');
                computeNextBatchNumber([]);
            } else {
                const items = data.data || data;
                computeNextBatchNumber(items);
                renderInventoryTable(items);
                if (data.total) {
                    totalItems = data.total;
                    renderPagination(totalItems, currentPage, itemsPerPage);
                }
            }
        })
        .catch(error => {
            console.error('Error loading inventory:', error);
            inventoryLoading.classList.add('hidden');
            inventoryEmpty.classList.remove('hidden');
            if (window.Swal) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: error?.message || 'Failed to load inventory data',
                    timer: 3000,
                    showConfirmButton: false
                });
            }
        });
    }
    
    // Global variables for pagination and sorting
    let currentPage = 1;
    let itemsPerPage = 10;
    let totalItems = 0;
    let sortField = 'id';
    let sortDirection = 'desc';
    let selectedItems = new Set();

    // Render inventory table
    function renderInventoryTable(items) {
        inventoryTableBody.innerHTML = items.map(item => {
            const batchDisplay = formatBatchDisplay(item);
            
            return `
            <tr class="inventory-row hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                        ${batchDisplay}
                    </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            </svg>
                        </div>
                        <div>
                            <div class="text-sm font-medium text-gray-900">${item.name}</div>
                            <div class="text-sm text-gray-500 capitalize">${item.category ? item.category.replace('_', ' ') : ''}</div>
                        </div>
                    </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">
                        ${item.barcode}
                    </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm text-gray-900">${item.current_stock}</div>
                    <div class="text-xs text-gray-500">units</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm font-medium text-gray-900">₱${parseFloat(item.selling_price || 0).toFixed(2)}</div>
                    <div class="text-xs text-gray-500">Cost: ₱${parseFloat(item.cost_price || 0).toFixed(2)}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    ${item.current_stock <= 0 ? '<span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">Out of Stock</span>' : 
                      item.current_stock <= 5 ? '<span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">Low Stock</span>' :
                      '<span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">In Stock</span>'}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                    <div class="flex items-center space-x-2">
                        <button onclick="openViewItemModal(${item.id})" class="text-blue-600 hover:text-blue-900" title="View">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                        </button>
                        <button onclick="openItemModalEdit(${item.id})" class="text-green-600 hover:text-green-900" title="Edit">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </button>
                        <button onclick="deleteItem(${item.id})" class="text-red-600 hover:text-red-900" title="Delete">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                    </div>
                </td>
            </tr>
            `;
        }).join('');
    }
    
    // Get stock status badge
    function getStockStatusBadge(stock) {
        if (stock <= 0) {
            return '<span class="status-badge stock-out-of-stock">Out of Stock</span>';
        } else if (stock <= 5) {
            return '<span class="status-badge stock-low-stock">Low Stock</span>';
        } else {
            return '<span class="status-badge stock-in-stock">In Stock</span>';
        }
    }
    
    // Load item for editing
    function loadItemForEdit(itemId) {
        fetchJson(`/api/inventory/${itemId}`)
        .then(item => {
            const itemIdEl = document.getElementById('itemId');
            const itemCostPriceEl = document.getElementById('itemCostPrice');
            const itemSellingPriceEl = document.getElementById('itemSellingPrice');
            const itemCurrentStockEl = document.getElementById('itemCurrentStock');
            const itemExpirationDateEl = document.getElementById('itemExpirationDate');
            if (itemIdEl) itemIdEl.value = item.id;
            if (itemNameEl) itemNameEl.value = item.name;
            if (itemBarcodeEl) itemBarcodeEl.value = item.barcode;
            if (itemCategoryEl) {
                itemCategoryEl.value = item.category;
                // Trigger change to populate subcategories
                itemCategoryEl.dispatchEvent(new Event('change'));
            }
            if (itemSubcategoryEl && item.subcategory) {
                // Wait a bit for subcategories to load
                setTimeout(() => {
                    itemSubcategoryEl.value = item.subcategory;
                }, 100);
            }
            if (itemSupplierEl) itemSupplierEl.value = item.supplier || '';
            if (itemCostPriceEl) itemCostPriceEl.value = item.cost_price;
            if (itemSellingPriceEl) itemSellingPriceEl.value = item.selling_price;
            if (itemCurrentStockEl) itemCurrentStockEl.value = item.current_stock;
            if (itemExpirationDateEl) itemExpirationDateEl.value = item.expiration_date || '';
            const batchValue = item.batch_number || nextBatchNumber;
            updateBatchNumberInputs(batchValue);
        })
        .catch(error => {
            console.error('Error loading item:', error);
            if (window.Swal) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Failed to load item details',
                    timer: 3000,
                    showConfirmButton: false
                });
            }
        });
    }
    
    // Load item for viewing
    function loadItemForView(itemId) {
        fetchJson(`/api/inventory/${itemId}`)
        .then(item => {
            document.getElementById('viewItemContent').innerHTML = `
                <div class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Item Name</label>
                            <p class="text-gray-900">${item.name}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Barcode</label>
                            <p class="text-gray-900">${item.barcode}</p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                            <p class="text-gray-900 capitalize">${item.category.replace('_', ' ')}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Current Stock</label>
                            <p class="text-gray-900">${item.current_stock} units</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Cost Price</label>
                            <p class="text-gray-900">₱${parseFloat(item.cost_price).toFixed(2)}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Selling Price</label>
                            <p class="text-gray-900">₱${parseFloat(item.selling_price).toFixed(2)}</p>
                        </div>
                        ${item.expiration_date ? `
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Expiry Date</label>
                            <p class="text-gray-900">${new Date(item.expiration_date).toLocaleDateString()}</p>
                            ${(() => {
                                const expiryDate = new Date(item.expiration_date);
                                const today = new Date();
                                today.setHours(0, 0, 0, 0);
                                expiryDate.setHours(0, 0, 0, 0);
                                const diffTime = expiryDate - today;
                                const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                                
                                if (diffDays < 0) {
                                    return '<p class="text-sm text-red-600 font-semibold mt-1">⚠️ Expired ' + Math.abs(diffDays) + ' day' + (Math.abs(diffDays) !== 1 ? 's' : '') + ' ago</p>';
                                } else if (diffDays === 0) {
                                    return '<p class="text-sm text-red-600 font-semibold mt-1">⚠️ Expires today!</p>';
                                } else if (diffDays <= 3) {
                                    return '<p class="text-sm text-red-600 font-semibold mt-1">⚠️ Expires in ' + diffDays + ' day' + (diffDays !== 1 ? 's' : '') + '</p>';
                                } else if (diffDays <= 7) {
                                    return '<p class="text-sm text-yellow-600 font-medium mt-1">Expires in ' + diffDays + ' days</p>';
                                } else {
                                    return '<p class="text-sm text-green-600 mt-1">' + diffDays + ' days remaining</p>';
                                }
                            })()}
                        </div>
                        ` : ''}
                    </div>
                    ${item.description ? `
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                        <p class="text-gray-900">${item.description}</p>
                    </div>
                    ` : ''}
                </div>
            `;
        })
        .catch(error => {
            console.error('Error loading item:', error);
            if (window.Swal) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Failed to load item details',
                    timer: 3000,
                    showConfirmButton: false
                });
            }
        });
    }
    
    // Delete item
    function deleteItem(itemId) {
        if (confirm('Are you sure you want to delete this item?')) {
        fetch(`/api/inventory/${itemId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': getCsrfToken()
            }
        })
        .then(response => {
            if (!response.ok) {
                return response.json().then(err => Promise.reject(err));
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                loadInventory(); // Reload the inventory
                // Also refresh reports popup data if available
                if (typeof window.loadReports === 'function') {
                    window.loadReports();
                }
                if (window.Swal) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: data.message,
                        timer: 3000,
                        showConfirmButton: false
                    });
                }
            } else {
                throw new Error(data.message || 'Failed to delete item');
            }
        })
        .catch(error => {
                console.error('Error deleting item:', error);
                if (window.Swal) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: error.message || 'Failed to delete item',
                        timer: 3000,
                        showConfirmButton: false
                    });
                }
            });
        }
    }
    
    // Event listeners
    closeInventoryPopup.addEventListener('click', closeInventoryPopupFunc);
    closeItemModal.addEventListener('click', closeItemModalFunc);
    closeViewItemModal.addEventListener('click', closeViewItemModalFunc);
    
    // Add event listeners only if buttons exist
    if (addNewItemBtn) {
        addNewItemBtn.addEventListener('click', openItemModal);
    }
    if (cancelItemBtn) {
        cancelItemBtn.addEventListener('click', closeItemModalFunc);
    }
    
    // Item form submission
    itemForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(itemForm);
        const itemId = formData.get('id');
        const url = itemId ? `/api/inventory/${itemId}` : '/api/inventory';
        const method = itemId ? 'PUT' : 'POST';
        
        // Convert FormData to JSON for API
        const data = {};
        for (let [key, value] of formData.entries()) {
            if (key === 'id' || key === 'duplicate_mode_radio') {
                continue;
            }
            data[key] = value;
        }

        const duplicateBehavior = formData.get('duplicate_behavior') || 'new_entry';

        if (!itemId && duplicateBehavior === 'merge_stock') {
            const quantity = parseInt(data.current_stock, 10) || 0;
            if (!data.barcode) {
                if (window.Swal) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Barcode required',
                        text: 'Provide the barcode you want to merge stock into.',
                        timer: 4000,
                        showConfirmButton: true
                    });
                }
                return;
            }
            if (quantity <= 0) {
                if (window.Swal) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Quantity required',
                        text: 'Enter how many units to add when merging stock.',
                        timer: 4000,
                        showConfirmButton: true
                    });
                }
                return;
            }

            fetch('/inventory/quick-add', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': getCsrfToken()
                },
                body: JSON.stringify({
                    barcode: data.barcode,
                    quantity
                })
            })
            .then(response => {
                if (!response.ok) {
                    return response.text().then(t => {
                        try { return Promise.reject(JSON.parse(t)); } catch (e) { return Promise.reject({ message: t || 'Request failed' }); }
                    });
                }
                return response.json();
            })
            .then(res => {
                if (res.success) {
                    closeItemModalFunc();
                    loadInventory();
                    if (typeof window.loadReports === 'function') {
                        window.loadReports();
                    }
                    if (window.Swal) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Stock Updated',
                            text: res.message || 'Existing stock increased successfully.',
                            timer: 2500,
                            showConfirmButton: false
                        });
                    }
                } else {
                    throw new Error(res.message || 'Failed to merge stock');
                }
            })
            .catch(error => {
                const message = error?.message || 'Failed to merge stock';
                console.error('Error merging stock:', error);
                if (window.Swal) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: message,
                        timer: 5000,
                        showConfirmButton: true
                    });
                }
            });

            return;
        }
        
        fetch(url, {
            method: method,
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': getCsrfToken()
            },
            body: JSON.stringify(data)
        })
        .then(response => {
            if (!response.ok) {
                // Try to parse JSON error; fall back to text
                return response.text().then(t => {
                    try { return Promise.reject(JSON.parse(t)); } catch (e) { return Promise.reject({ message: t || 'Request failed' }); }
                });
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                closeItemModalFunc();
                loadInventory();
                // Also refresh reports popup data if available (so near-expiry items show up immediately)
                if (typeof window.loadReports === 'function') {
                    window.loadReports();
                }
                if (window.Swal) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: data.message,
                        timer: 3000,
                        showConfirmButton: false
                    });
                }
            } else {
                throw new Error(data.message || 'Failed to save item');
            }
        })
        .catch(error => {
            console.error('Error saving item:', error);
            let errorMessage = 'Failed to save item';
            
            // Handle validation errors
            if (error.errors) {
                errorMessage = Object.values(error.errors).flat().join('\n');
            } else if (error.message) {
                errorMessage = error.message;
            }
            
            if (window.Swal) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: errorMessage,
                    timer: 5000,
                    showConfirmButton: true
                });
            }
        });
    });
    
    // Search functionality
    if (inventorySearch) {
        inventorySearch.addEventListener('input', function() {
            // Debounce search
            clearTimeout(this.searchTimeout);
            this.searchTimeout = setTimeout(() => {
                loadInventory();
            }, 500);
        });
    }
    
    // Filter functionality
    [categoryFilter, stockFilter].forEach(filter => {
        if (filter) {
            filter.addEventListener('change', function() {
                loadInventory();
            });
        }
    });
    
    // Close popups when clicking outside
    [inventoryPopup, itemModal, viewItemModal].forEach(popup => {
        popup.addEventListener('click', function(e) {
            if (e.target === this) {
                if (popup === inventoryPopup) {
                    closeInventoryPopupFunc();
                } else if (popup === itemModal) {
                    closeItemModalFunc();
                } else if (popup === viewItemModal) {
                    closeViewItemModalFunc();
                }
            }
        });
    });
    
    // Bulk selection functions
    function toggleItemSelection(itemId) {
        if (selectedItems.has(itemId)) {
            selectedItems.delete(itemId);
        } else {
            selectedItems.add(itemId);
        }
        updateBulkActionsBar();
    }

    function updateBulkActionsBar() {
        const count = selectedItems.size;
        const bulkActionsBar = document.getElementById('bulkActionsBar');
        const selectedCount = document.getElementById('selectedCount');
        
        if (count > 0) {
            bulkActionsBar.classList.remove('hidden');
            selectedCount.textContent = `${count} item${count > 1 ? 's' : ''} selected`;
        } else {
            bulkActionsBar.classList.add('hidden');
        }
    }

    function clearSelection() {
        selectedItems.clear();
        document.querySelectorAll('.item-checkbox').forEach(checkbox => {
            checkbox.checked = false;
        });
        document.getElementById('selectAll').checked = false;
        updateBulkActionsBar();
    }

    // Select all functionality
    const selectAllEl = document.getElementById('selectAll');
    if (selectAllEl) {
        selectAllEl.addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('.item-checkbox');
            checkboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
                const itemId = parseInt(checkbox.value);
                if (this.checked) {
                    selectedItems.add(itemId);
                } else {
                    selectedItems.delete(itemId);
                }
            });
            updateBulkActionsBar();
        });
    }

    // Bulk actions
    const bulkEditBtn = document.getElementById('bulkEditBtn');
    if (bulkEditBtn) bulkEditBtn.addEventListener('click', function() {
        if (selectedItems.size === 0) return;
        if (window.Swal) {
            Swal.fire({
                icon: 'info',
                title: 'Bulk Edit',
                text: 'Bulk edit functionality will be implemented soon!',
                timer: 3000,
                showConfirmButton: false
            });
        }
    });

    const bulkDeleteBtn = document.getElementById('bulkDeleteBtn');
    if (bulkDeleteBtn) bulkDeleteBtn.addEventListener('click', function() {
        if (selectedItems.size === 0) return;
        if (confirm(`Are you sure you want to delete ${selectedItems.size} item(s)?`)) {
            // Implement bulk delete
            if (window.Swal) {
                Swal.fire({
                    icon: 'info',
                    title: 'Bulk Delete',
                    text: 'Bulk delete functionality will be implemented soon!',
                    timer: 3000,
                    showConfirmButton: false
                });
            }
        }
    });

    const bulkExportBtn = document.getElementById('bulkExportBtn');
    if (bulkExportBtn) bulkExportBtn.addEventListener('click', function() {
        if (selectedItems.size === 0) return;
        // Implement bulk export
        if (window.Swal) {
            Swal.fire({
                icon: 'info',
                title: 'Bulk Export',
                text: 'Bulk export functionality will be implemented soon!',
                timer: 3000,
                showConfirmButton: false
            });
        }
    });

    const clearSelectionBtn = document.getElementById('clearSelectionBtn');
    if (clearSelectionBtn) clearSelectionBtn.addEventListener('click', clearSelection);

    // Export functionality
    const exportBtn = document.getElementById('exportBtn');
    if (exportBtn) exportBtn.addEventListener('click', function() {
        if (window.Swal) {
            Swal.fire({
                icon: 'info',
                title: 'Export Data',
                text: 'Export functionality will be implemented soon!',
                timer: 3000,
                showConfirmButton: false
            });
        }
    });

    // Advanced filters toggle
    const toggleAdvancedFilters = document.getElementById('toggleAdvancedFilters');
    if (toggleAdvancedFilters) toggleAdvancedFilters.addEventListener('click', function() {
        const advancedFilters = document.getElementById('advancedFilters');
        const icon = this.querySelector('svg');
        
        if (advancedFilters.classList.contains('hidden')) {
            advancedFilters.classList.remove('hidden');
            icon.style.transform = 'rotate(180deg)';
        } else {
            advancedFilters.classList.add('hidden');
            icon.style.transform = 'rotate(0deg)';
        }
    });

    // Clear filters
    const clearFiltersBtn = document.getElementById('clearFiltersBtn');
    if (clearFiltersBtn) clearFiltersBtn.addEventListener('click', function() {
        const minPriceEl = document.getElementById('minPrice');
        const maxPriceEl = document.getElementById('maxPrice');
        const minStockEl = document.getElementById('minStock');
        const maxStockEl = document.getElementById('maxStock');
        const startDateEl = document.getElementById('startDate');
        const endDateEl = document.getElementById('endDate');
        if (minPriceEl) minPriceEl.value = '';
        if (maxPriceEl) maxPriceEl.value = '';
        if (minStockEl) minStockEl.value = '';
        if (maxStockEl) maxStockEl.value = '';
        if (startDateEl) startDateEl.value = '';
        if (endDateEl) endDateEl.value = '';
        loadInventory();
    });

    // Search suggestions
    let searchTimeout;
    const inventorySearchEl = document.getElementById('inventorySearch');
    if (inventorySearchEl) {
        inventorySearchEl.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                loadSearchSuggestions(this.value);
            }, 300);
        });
    }

    function loadSearchSuggestions(query) {
        if (query.length < 2) {
            document.getElementById('searchSuggestions').classList.add('hidden');
            return;
        }

        // Implement search suggestions
        fetchJson(`/api/inventory/search?query=${encodeURIComponent(query)}`)
        .then(data => {
            const suggestionsList = document.getElementById('suggestionsList');
            if (data.length > 0) {
                suggestionsList.innerHTML = data.slice(0, 5).map(item => `
                    <div class="px-4 py-2 hover:bg-gray-100 cursor-pointer" onclick="selectSuggestion('${item.name}')">
                        <div class="font-medium">${item.name}</div>
                        <div class="text-sm text-gray-500">${item.barcode}</div>
                    </div>
                `).join('');
                document.getElementById('searchSuggestions').classList.remove('hidden');
            } else {
                document.getElementById('searchSuggestions').classList.add('hidden');
            }
        })
        .catch(error => {
            console.error('Error loading suggestions:', error);
        });
    }

    function selectSuggestion(name) {
        const searchEl = document.getElementById('inventorySearch');
        if (searchEl) searchEl.value = name;
        document.getElementById('searchSuggestions').classList.add('hidden');
        loadInventory();
    }

    // Hide suggestions when clicking outside
    document.addEventListener('click', function(e) {
        if (!e.target.closest('#inventorySearch') && !e.target.closest('#searchSuggestions')) {
            const searchSuggestions = document.getElementById('searchSuggestions');
            if (searchSuggestions) searchSuggestions.classList.add('hidden');
        }
    });

    // Sorting functionality
    function sortTable(field) {
        if (sortField === field) {
            sortDirection = sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            sortField = field;
            sortDirection = 'asc';
        }
        loadInventory();
    }

    // Pagination
    const itemsPerPageEl = document.getElementById('itemsPerPage');
    if (itemsPerPageEl) itemsPerPageEl.addEventListener('change', function() {
        itemsPerPage = parseInt(this?.value || '10');
        currentPage = 1;
        loadInventory();
    });

    function renderPagination(totalItems, currentPage, itemsPerPage) {
        const totalPages = Math.ceil(totalItems / itemsPerPage);
        const pagination = document.getElementById('pagination');
        
        if (totalPages <= 1) {
            pagination.innerHTML = '';
            return;
        }

        let paginationHTML = '';
        
        // Previous button
        if (currentPage > 1) {
            paginationHTML += `<button onclick="goToPage(${currentPage - 1})" class="px-3 py-1 border border-gray-300 rounded-lg hover:bg-gray-50">Previous</button>`;
        }

        // Page numbers
        const startPage = Math.max(1, currentPage - 2);
        const endPage = Math.min(totalPages, currentPage + 2);

        for (let i = startPage; i <= endPage; i++) {
            paginationHTML += `<button onclick="goToPage(${i})" class="px-3 py-1 border border-gray-300 rounded-lg ${i === currentPage ? 'bg-blue-600 text-white' : 'hover:bg-gray-50'}">${i}</button>`;
        }

        // Next button
        if (currentPage < totalPages) {
            paginationHTML += `<button onclick="goToPage(${currentPage + 1})" class="px-3 py-1 border border-gray-300 rounded-lg hover:bg-gray-50">Next</button>`;
        }

        pagination.innerHTML = paginationHTML;
    }

    function goToPage(page) {
        currentPage = page;
        loadInventory();
    }


    // Make functions globally available
    window.openInventoryPopup = openInventoryPopup;
    window.openViewItemModal = openViewItemModal;
    window.deleteItem = deleteItem;
    window.sortTable = sortTable;
    window.goToPage = goToPage;
    window.selectSuggestion = selectSuggestion;
});
</script>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('[data-popup-function]').forEach(function(link) {
        link.addEventListener('click', function(event) {
            if (event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
                return;
            }

            const fnName = link.dataset.popupFunction;
            const popupFn = fnName ? window[fnName] : null;

            if (typeof popupFn === 'function') {
                event.preventDefault();
                try {
                    popupFn();
                } catch (error) {
                    console.error(`Failed to open popup "${fnName}":`, error);
                    const fallback = link.getAttribute('href');
                    if (fallback) {
                        window.location.href = fallback;
                    }
                }
            }
        });
    });
});
</script>
@endpush
