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
                <!-- Content will be loaded via AJAX -->
                <div id="inventoryPopupContent">
                    @include('inventory.popup.list')
                </div>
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

<script src="{{ asset('js/inventory-popup.js') }}" defer></script>


