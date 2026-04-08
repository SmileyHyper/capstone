<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title> Scanner - Jeanel's Store</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- SweetAlert2 for notifications -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        .scanner-input {
            transition: all 0.3s ease;
        }
        
        .scanner-input:focus {
            border-color: #10b981;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
        }
        
        .scanner-input.scanning {
            border-color: #10b981;
            background-color: #f0fdf4;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
        }
        
        .product-card {
            transition: all 0.3s ease;
        }
        
        .product-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        .scan-animation {
            animation: scanPulse 2s infinite;
        }
        
        @keyframes scanPulse {
            0% { opacity: 1; }
            50% { opacity: 0.7; }
            100% { opacity: 1; }
        }
        
        .cart-item {
            transition: all 0.3s ease;
        }
        
        .cart-item:hover {
            background-color: #f8fafc;
        }
    </style>
</head>
<body class="bg-gray-50 font-sans text-gray-800">
    <div class="min-h-screen flex">
        <!-- Main Content Area - 3 Column Layout -->
        <div class="flex-1 flex flex-col w-full">
            <!-- Time-In Modal (blocking until cashier time-in) -->
            <div id="timein-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50" style="display: none;">
                <div class="bg-white rounded-lg shadow-xl max-w-md w-full mx-4">
                    <div class="p-6">
                        <div class="mb-4">
                            <h2 class="text-xl font-bold text-gray-800">Time In</h2>
                            <p class="text-sm text-gray-500">Please enter your name to time in before using the scanner.</p>
                        </div>
                        <div class="space-y-3">
                            <div>
                                <label class="block text-sm text-gray-600">Cashier Name</label>
                                <input id="timein-name" type="text" class="w-full px-3 py-2 border border-gray-300 rounded-lg" placeholder="Enter your name" value="{{ Auth::user()->name ?? '' }}">
                            </div>
                            <div>
                                <label class="block text-sm text-gray-600">Date & Time</label>
                                <input id="timein-now" type="text" class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-100" readonly>
                            </div>
                        </div>
                        <div class="flex space-x-3 mt-6">
                            <button id="confirm-timein" class="flex-1 bg-green-600 text-white py-2 px-4 rounded-lg hover:bg-green-700 transition-colors">Time In</button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Header -->
            <header class="bg-white shadow-sm border-b border-gray-200 flex-shrink-0">
                <div class="flex items-center justify-between px-8 py-4">
                    <div class="flex items-center space-x-4">
                        <h1 class="text-2xl font-bold text-gray-800">Scan</h1>
                    </div>
                    <div class="flex items-center space-x-4">
    <!-- Stocks Button -->
    <a href="{{ route('dashboard') }}" class="flex items-center space-x-2 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200 shadow-sm">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
        </svg>
        <span class="font-medium">Stocks</span>
    </a>
    
   
                    <div class="flex items-center space-x-4">
                        <div class="text-right">
                            <p class="text-sm text-gray-600">Cashier: {{ Auth::user()->name ?? 'Cashier' }}</p>
                            <p class="text-xs text-gray-500">{{ now()->format('M d, Y H:i') }}</p>
                        </div>
                        <form id="logout-form" method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="button" id="logout-btn" class="text-gray-400 hover:text-gray-600 transition-colors duration-200">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <!-- Main Content - 3 Column Layout -->
            <div class="flex flex-1 overflow-hidden">
                <!-- Left Panel - Scanner -->
                <div class="w-1/3 bg-white border-r border-gray-200 overflow-y-auto p-6">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6">Barcode Scanner</h2>
                    
                    <!-- Scanner Input -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Scan Barcode</label>
                        <input type="text" id="barcode-input" placeholder="Scan or enter barcode here..." 
                               class="w-full px-4 py-4 text-xl border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-center font-mono tracking-wider"
                               autocomplete="off" autofocus>
                    </div>
                    
                    <!-- Batch Selection (shown after scanning) -->
                    <div id="batch-selection" class="mb-6" style="display: none;">
                        <div class="bg-blue-50 border-2 border-blue-200 rounded-lg p-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">Select Batch</h3>
                            
                            <!-- Product Info -->
                            <div id="batch-product-info" class="mb-4 p-4 bg-white rounded-lg">
                                <!-- Product details will be populated here -->
                            </div>
                            
                            <!-- Batch Options -->
                            <div id="batch-options" class="space-y-3 mb-4">
                                <!-- Batch options will be populated here -->
                            </div>
                            
                            <!-- Quantity Input -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Quantity</label>
                                <input type="number" id="batch-quantity" min="1" value="1" 
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            
                            <!-- Action Buttons -->
                            <div class="flex space-x-3">
                                <button id="add-batch-to-cart" class="flex-1 bg-green-600 text-white py-3 px-4 rounded-lg font-semibold hover:bg-green-700 transition-colors">
                                    Add to Cart
                                </button>
                                <button id="cancel-batch" class="flex-1 bg-gray-600 text-white py-3 px-4 rounded-lg font-semibold hover:bg-gray-700 transition-colors">
                                    Cancel
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Error Display -->
                    <div id="error-message" class="mb-6" style="display: none;">
                        <div class="bg-red-50 border-2 border-red-200 rounded-lg p-4">
                            <div class="flex items-center mb-2">
                                <svg class="w-5 h-5 text-red-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <h3 class="text-lg font-semibold text-red-800">Product Not Found</h3>
                            </div>
                            <p id="error-text" class="text-red-700"></p>
                        </div>
                    </div>
                </div>

                <!-- Center Panel - Cart -->
                <div class="w-1/3 bg-white border-r border-gray-200 overflow-y-auto p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-6">Shopping Cart</h2>
                    
                    <!-- Cart Items -->
                    <div id="cart-items" class="space-y-3 max-h-[calc(100vh-200px)] overflow-y-auto">
                        <div class="text-center py-8 text-gray-500">
                            <svg class="w-12 h-12 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-2.5 5M7 13l2.5 5m6-5v6a2 2 0 01-2 2H9a2 2 0 01-2-2v-6m8 0V9a2 2 0 00-2-2H9a2 2 0 00-2 2v4.01"></path>
                            </svg>
                            <p class="text-lg font-semibold text-gray-600">Cart is Empty</p>
                            <p class="text-sm text-gray-500">Scan items to add them to the cart</p>
                        </div>
                    </div>
                </div>

                <!-- Right Panel - Total & Payment -->
                <div class="w-1/3 bg-white overflow-y-auto p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-6">Payment & Total</h2>
                    
                    <!-- Totals Display -->
                    <div class="bg-gray-50 rounded-lg p-6 mb-6">
                        <div class="space-y-4">
                            <div class="flex justify-between items-center">
                                <span class="text-lg font-semibold text-gray-700">Subtotal:</span>
                                <span id="subtotal" class="text-lg font-semibold text-gray-800">₱0.00</span>
                            </div>
                            <div class="border-t border-gray-300 pt-4">
                                <div class="flex justify-between items-center">
                                    <span class="text-2xl font-bold text-gray-800">Total:</span>
                                    <span id="total" class="text-2xl font-bold text-blue-600">₱0.00</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Amount -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Payment Amount</label>
                        <input type="number" id="payment-amount" placeholder="Enter payment amount" 
                               step="0.01" min="0" class="w-full px-4 py-3 text-lg border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>

                    <!-- Payment Method -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Payment Method</label>
                        <select id="payment-method" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="cash">Cash</option>
                            <option value="card">Card</option>
                            <option value="digital">Digital Payment</option>
                        </select>
                    </div>

                    <!-- Change Display -->
                    <div id="change-display" class="mb-6" style="display: none;">
                        <div class="bg-green-50 border-2 border-green-200 rounded-lg p-6">
                            <div class="text-center">
                                <p class="text-sm font-medium text-green-700 mb-2">Change</p>
                                <p id="change-amount" class="text-4xl font-bold text-green-600">₱0.00</p>
                            </div>
                        </div>
                    </div>

                    <!-- Insufficient Payment Warning -->
                    <div id="insufficient-payment" class="mb-6" style="display: none;">
                        <div class="bg-red-50 border-2 border-red-200 rounded-lg p-4">
                            <div class="flex items-center justify-center mb-2">
                                <svg class="w-6 h-6 text-red-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span class="text-red-800 font-bold text-lg">Insufficient Payment</span>
                            </div>
                            <p class="text-red-700 text-sm text-center">Payment amount is less than total amount.</p>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="space-y-3 mb-6">
                        <button id="process-payment" class="w-full bg-green-600 text-white py-4 px-4 rounded-lg font-bold text-lg hover:bg-green-700 transition-colors disabled:bg-gray-400 disabled:cursor-not-allowed shadow-lg" disabled>
                            Process Payment
                        </button>
                        
                        <button id="clear-cart" class="w-full bg-red-600 text-white py-3 px-4 rounded-lg font-semibold hover:bg-red-700 transition-colors">
                            Clear Cart
                        </button>
                        
                        <button id="hold-transaction" class="w-full bg-yellow-600 text-white py-3 px-4 rounded-lg font-semibold hover:bg-yellow-700 transition-colors">
                            Hold Transaction
                        </button>
                    </div>

                    <!-- Quick Actions -->
                    <div class="mt-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Quick Actions</h3>
                        <div class="grid grid-cols-2 gap-2">
                            <button id="discount-btn" class="bg-blue-50 text-blue-700 py-2 px-3 rounded-lg text-sm font-medium hover:bg-blue-100 transition-colors">
                                Discount
                            </button>
                            <button id="refund-btn" class="bg-purple-50 text-purple-700 py-2 px-3 rounded-lg text-sm font-medium hover:bg-purple-100 transition-colors">
                                Refund
                            </button>
                            <button id="void-item-btn" class="bg-orange-50 text-orange-700 py-2 px-3 rounded-lg text-sm font-medium hover:bg-orange-100 transition-colors">
                                Void Item
                            </button>
                            <button id="reprint-btn" class="bg-gray-50 text-gray-700 py-2 px-3 rounded-lg text-sm font-medium hover:bg-gray-100 transition-colors">
                                Reprint
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </div>

    <!-- Receipt Modal -->
    <div id="receipt-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50" style="display: none;">
        <div class="bg-white rounded-lg shadow-xl max-w-md w-full mx-4 max-h-[90vh] overflow-y-auto">
            <div class="p-6">
                <!-- Receipt Header -->
                <div class="text-center mb-6">
                    <h2 class="text-2xl font-bold text-gray-800 mb-2">Receipt</h2>
                    <div class="text-sm text-gray-600">
                        <p id="receipt-store-name">Jeanel's Store</p>
                        <p id="receipt-date"></p>
                        <p id="receipt-cashier"></p>
                    </div>
                </div>

                <!-- Receipt Items -->
                <div class="mb-6">
                    <div class="border-b border-gray-200 pb-2 mb-4">
                        <div class="flex justify-between text-sm font-medium text-gray-600">
                            <span>Item</span>
                            <span>Qty</span>
                            <span>Price</span>
                            <span>Total</span>
                        </div>
                    </div>
                    <div id="receipt-items" class="space-y-2">
                        <!-- Items will be populated here -->
                    </div>
                </div>

                <!-- Receipt Totals -->
                <div class="border-t border-gray-200 pt-4 mb-6">
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between font-bold text-lg">
                            <span>Total:</span>
                            <span id="receipt-total"></span>
                        </div>
                        <div class="flex justify-between">
                            <span>Payment Method:</span>
                            <span id="receipt-payment-method"></span>
                        </div>
                        <div class="flex justify-between">
                            <span>Cash Tendered:</span>
                            <span id="receipt-cash-tendered"></span>
                        </div>
                        <div class="flex justify-between font-bold text-green-600">
                            <span>Change:</span>
                            <span id="receipt-change"></span>
                        </div>
                    </div>
                </div>

                <!-- Receipt Footer -->
                <div class="text-center text-sm text-gray-500 mb-6">
                    <p>Thank you for your purchase!</p>
                    <p>Transaction ID: <span id="receipt-sale-id"></span></p>
                </div>

                <!-- Receipt Actions -->
                <div class="flex space-x-3">
                    <button id="print-receipt" class="flex-1 bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-700 transition-colors">
                        Print Receipt
                    </button>
                    <button id="close-receipt" class="flex-1 bg-gray-600 text-white py-2 px-4 rounded-lg hover:bg-gray-700 transition-colors">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Time-Out Modal -->
    <div id="timeout-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50" style="display: none;">
        <div class="bg-white rounded-lg shadow-xl max-w-md w-full mx-4">
            <div class="p-6">
                <div class="mb-4">
                    <h2 class="text-xl font-bold text-gray-800">Time Out</h2>
                    <p class="text-sm text-gray-500">Please review and confirm to time out.</p>
                </div>
                <div class="space-y-3">
                    <div>
                        <label class="block text-sm text-gray-600">Cashier</label>
                        <input id="timeout-name" type="text" class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-100" readonly value="{{ Auth::user()->name ?? '' }}">
                    </div>
                    <div>
                        <label class="block text-sm text-gray-600">Date & Time</label>
                        <input id="timeout-now" type="text" class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-100" readonly>
                    </div>
                    <div>
                        <label class="block text-sm text-gray-600">Total Sales Today</label>
                        <input id="timeout-total" type="text" class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-100" readonly>
                    </div>
                </div>
                <div class="flex space-x-3 mt-6">
                    <button id="confirm-timeout" class="flex-1 bg-green-600 text-white py-2 px-4 rounded-lg hover:bg-green-700 transition-colors">Time Out</button>
                    <button id="cancel-timeout" class="flex-1 bg-gray-600 text-white py-2 px-4 rounded-lg hover:bg-gray-700 transition-colors">Cancel</button>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript -->
    <script>
        let cart = [];
        let currentProduct = null;
        let currentBatches = [];
        let selectedBatch = null;
        let isProcessing = false;
        let scanTimeout = null;

        // Focus on barcode input when page loads
        document.addEventListener('DOMContentLoaded', function() {
            const barcodeInput = document.getElementById('barcode-input');
            barcodeInput.focus();
            
            // Initialize time-in timestamp
            const timeinNowInput = document.getElementById('timein-now');
            if (timeinNowInput) {
                timeinNowInput.value = new Date().toLocaleString();
            }

            // If forced by URL param, always show time-in popup
            const url = new URL(window.location.href);
            const forceTimeIn = url.searchParams.get('force_timein') === '1';

            function openTimeInModal() {
                document.getElementById('timein-modal').style.display = 'flex';
                const nameInput = document.getElementById('timein-name');
                if (nameInput) { nameInput.focus(); }
            }

            if (forceTimeIn) {
                openTimeInModal();
            } else {
                // Otherwise, check status
                fetch("{{ route('api.logs.status') }}", { credentials: 'same-origin' })
                    .then(r => r.json().catch(() => ({})))
                    .then(data => {
                        const isTimedIn = data && data.success && data.data && data.data.timed_in;
                        if (!isTimedIn) {
                            openTimeInModal();
                        }
                    })
                    .catch(() => {
                        // If status check fails, still force time-in by showing modal
                        openTimeInModal();
                    });
            }
        });
        // Time-in flow
        const confirmTimeinBtn = document.getElementById('confirm-timein');
        if (confirmTimeinBtn) {
            confirmTimeinBtn.addEventListener('click', function() {
                const nameVal = (document.getElementById('timein-name').value || '').trim();
                if (!nameVal) {
                    showError('Please enter your name to time in.');
                    return;
                }

                fetch("{{ route('api.logs.time-in') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    credentials: 'same-origin',
                    body: JSON.stringify({ name: nameVal })
                })
                .then(r => r.json().catch(() => ({})))
                .then(data => {
                    if (data && data.success) {
                        document.getElementById('timein-modal').style.display = 'none';
                        showSuccess('Timed in successfully.');
                        // Refocus barcode input after time-in
                        const barcodeInput = document.getElementById('barcode-input');
                        if (barcodeInput) { barcodeInput.focus(); }
                        // Remove the force_timein flag from the URL if present
                        const url = new URL(window.location.href);
                        if (url.searchParams.has('force_timein')) {
                            url.searchParams.delete('force_timein');
                            window.history.replaceState({}, document.title, url.toString());
                        }
                    } else {
                        showError(data.message || 'Failed to time in.');
                    }
                })
                .catch(() => {
                    showError('Failed to time in.');
                });
            });
        }

        // Handle barcode input with debouncing
        document.getElementById('barcode-input').addEventListener('input', function(e) {
            const barcode = e.target.value.trim();
            
            // Clear any existing timeout
            if (scanTimeout) {
                clearTimeout(scanTimeout);
            }
            
            if (barcode.length > 0) {
                // Add scanning animation
                this.classList.add('scanning');
                
                // Set a timeout to process the barcode after a brief delay
                // This prevents multiple rapid scans from triggering
                scanTimeout = setTimeout(() => {
                    if (!isProcessing) {
                        this.classList.remove('scanning');
                        processBarcode(barcode);
                    }
                }, 300); // Reduced delay for better responsiveness
            }
        });

        // Handle Enter key for manual entry
        document.getElementById('barcode-input').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                const barcode = this.value.trim();
                if (barcode.length > 0) {
                    processBarcode(barcode);
                }
            }
        });

        // Process scanned barcode
        function processBarcode(barcode) {
            // Prevent multiple simultaneous processing
            if (isProcessing) {
                return;
            }
            
            isProcessing = true;
            
            // Clear previous results
            hideAllMessages();
            hideBatchSelection();
            
            // Validate barcode format
            if (barcode.length < 3) {
                showError('Invalid barcode format. Please scan again.');
                document.getElementById('barcode-input').value = '';
                isProcessing = false;
                return;
            }
            
            // Search for product by barcode
            fetch(`/api/inventory/search?barcode=${encodeURIComponent(barcode)}`, {
                method: 'GET',
                credentials: 'same-origin',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => {
                if (!response.ok) {
                    return response.json().then(err => {
                        return Promise.reject(err);
                    });
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    currentProduct = data.product;
                    // Show batch selection
                    showBatchSelection(data.product);
                } else {
                    showError(data.message || 'Product not found');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showError('Error searching for product: ' + (error.message || 'Unknown error'));
            })
            .finally(() => {
                // Clear input and reset processing flag
                document.getElementById('barcode-input').value = '';
                isProcessing = false;
            });
        }
        
        // Show batch selection
        function showBatchSelection(product) {
            const batchSelection = document.getElementById('batch-selection');
            const productInfo = document.getElementById('batch-product-info');
            const batchOptions = document.getElementById('batch-options');
            
            currentProduct = product;
            
            productInfo.innerHTML = `
                <div class="space-y-2">
                    <h4 class="font-bold text-gray-800 text-lg">${product.name}</h4>
                    <p class="text-sm text-gray-600">Barcode: <span class="font-mono">${product.barcode}</span></p>
                    <p class="text-sm text-gray-600">Price: <span class="font-semibold text-green-600">₱${parseFloat(product.selling_price).toFixed(2)}</span></p>
                    <p class="text-sm text-gray-600">Stock: <span class="font-semibold">${product.current_stock || 0} units</span></p>
                </div>
            `;
            
            const batches = Array.isArray(product.batches) && product.batches.length
                ? product.batches
                : [{
                    id: product.id,
                    batch_number: product.batch_number || product.id,
                    label: product.batch_number ? `Batch #${product.batch_number}` : `Batch #${product.id}`,
                    expiration_date: product.expiration_date || null,
                    expiration_display: product.expiration_date ? new Date(product.expiration_date).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' }) : 'N/A',
                    created_display: product.created_at ? new Date(product.created_at).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' }) : null,
                    remaining_quantity: product.current_stock || 0,
                    is_expired: product.expiration_date ? new Date(product.expiration_date) < new Date() : false
                }];
            
            batchOptions.innerHTML = batches.map((batch, index) => {
                const available = batch.remaining_quantity ?? batch.quantity ?? product.current_stock ?? 0;
                const isExpired = !!batch.is_expired;
                const expirationDisplay = batch.expiration_display || (batch.expiration_date
                    ? new Date(batch.expiration_date).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })
                    : 'N/A');
                const createdDisplay = batch.created_display || expirationDisplay;
                const createdLine = batch.created_display
                    ? `(${createdDisplay})`
                    : '';
                const badgeClass = isExpired ? 'text-red-600 font-semibold' : 'text-gray-700';
                const warning = isExpired ? '<p class="text-xs text-red-600 font-semibold mt-1">⚠ Cannot sell expired stock.</p>' : '';
                
                return `
                    <button type="button"
                        class="batch-option w-full text-left p-4 border-2 rounded-lg transition ${index === 0 ? 'border-blue-600 bg-blue-50' : 'border-gray-200 bg-white hover:border-blue-300'} ${isExpired ? 'opacity-80' : ''}"
                        data-batch-id="${batch.id}"
                        data-batch-number="${batch.batch_number || batch.id}"
                        data-expiration="${batch.expiration_date || ''}"
                        data-stock="${available}"
                        data-expired="${isExpired ? '1' : '0'}">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="font-semibold text-gray-800">${batch.label || `Batch #${batch.id}`} <span class="text-xs text-gray-500">${createdLine}</span></p>
                                <p class="text-sm ${badgeClass}">${batch.expiration_date ? `Expiration: ${expirationDisplay}` : 'Expiration: N/A'}${isExpired ? ' (Expired)' : ''}</p>
                                <p class="text-sm text-gray-600">Available: ${available} units</p>
                                ${warning}
                            </div>
                            <svg class="w-5 h-5 ${index === 0 ? 'text-blue-600' : 'text-gray-300'}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                    </button>
                `;
            }).join('');
            
            document.querySelectorAll('.batch-option').forEach((option, idx) => {
                option.addEventListener('click', function() {
                    selectBatchOption(this, product);
                });
                
                if (idx === 0) {
                    selectBatchOption(option, product);
                }
            });
            
            batchSelection.style.display = 'block';
            setTimeout(() => document.getElementById('batch-quantity').focus(), 100);
        }
        
        function selectBatchOption(option, product) {
            document.querySelectorAll('.batch-option').forEach(opt => {
                opt.classList.remove('border-blue-600', 'bg-blue-50');
                opt.classList.add('border-gray-200', 'bg-white');
            });
            option.classList.add('border-blue-600', 'bg-blue-50');
            option.classList.remove('border-gray-200');
            
            const isExpired = option.dataset.expired === '1';
            const availableStock = parseInt(option.dataset.stock, 10) || 0;
            const expirationDate = option.dataset.expiration || null;
            
            selectedBatch = {
                id: product.id,
                batch_id: option.dataset.batchId,
                batch_number: option.dataset.batchNumber,
                name: product.name,
                barcode: product.barcode,
                price: parseFloat(product.selling_price),
                stock: availableStock,
                expiration_date: expirationDate
            };
            
            const addToCartBtn = document.getElementById('add-batch-to-cart');
            if (isExpired || availableStock <= 0) {
                addToCartBtn.disabled = true;
                addToCartBtn.classList.add('opacity-50', 'cursor-not-allowed');
                addToCartBtn.textContent = isExpired ? 'Cannot Add - Expired' : 'Out of Stock';
            } else {
                addToCartBtn.disabled = false;
                addToCartBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                addToCartBtn.textContent = 'Add to Cart';
            }
        }
        
        // Hide batch selection
        function hideBatchSelection() {
            document.getElementById('batch-selection').style.display = 'none';
            selectedBatch = null;
            currentProduct = null;
            // Reset add to cart button
            const addToCartBtn = document.getElementById('add-batch-to-cart');
            if (addToCartBtn) {
                addToCartBtn.disabled = false;
                addToCartBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                addToCartBtn.textContent = 'Add to Cart';
            }
        }
        
        // Add batch to cart
        document.getElementById('add-batch-to-cart').addEventListener('click', function() {
            if (!selectedBatch) {
                showError('Please select a batch');
                return;
            }
            
            const quantity = parseInt(document.getElementById('batch-quantity').value) || 1;
            
            if (quantity <= 0) {
                showError('Quantity must be greater than 0');
                return;
            }
            
            // Check if product is expired
            if (selectedBatch.expiration_date) {
                const expirationDate = new Date(selectedBatch.expiration_date);
                const today = new Date();
                today.setHours(0, 0, 0, 0); // Set to start of day for comparison
                expirationDate.setHours(0, 0, 0, 0);
                
                if (expirationDate < today) {
                    const formattedDate = new Date(selectedBatch.expiration_date).toLocaleDateString();
                    showError(`Cannot add expired product. This product expired on ${formattedDate}.`);
                    return;
                }
            }
            
            if (quantity > selectedBatch.stock) {
                showError(`Insufficient stock. Only ${selectedBatch.stock} units available.`);
                return;
            }
            
            // Check if item already exists in cart
            const existingItem = cart.find(item => item.id === selectedBatch.id && item.expiration_date === selectedBatch.expiration_date);
            
            if (existingItem) {
                // Update quantity if same batch
                if (existingItem.quantity + quantity > selectedBatch.stock) {
                    showError(`Cannot add more. Only ${selectedBatch.stock} units available.`);
                    return;
                }
                existingItem.quantity += quantity;
            } else {
                // Add new item to cart
                cart.push({
                    id: selectedBatch.id,
                    name: selectedBatch.name,
                    barcode: selectedBatch.barcode,
                    price: selectedBatch.price,
                    quantity: quantity,
                    stock: selectedBatch.stock,
                    expiration_date: selectedBatch.expiration_date
                });
            }
            
            updateCartDisplay();
            updateTotals();
            hideBatchSelection();
            
            // Focus back on barcode input
            document.getElementById('barcode-input').focus();
        });
        
        // Cancel batch selection
        document.getElementById('cancel-batch').addEventListener('click', function() {
            hideBatchSelection();
            document.getElementById('barcode-input').focus();
        });

        // Show error message
        function showError(message) {
            const errorMessage = document.getElementById('error-message');
            const errorText = document.getElementById('error-text');
            
            errorText.textContent = message;
            errorMessage.style.display = 'block';
            
            // Auto-hide after 5 seconds
            setTimeout(() => {
                errorMessage.style.display = 'none';
            }, 5000);
        }

        // Hide all messages
        function hideAllMessages() {
            document.getElementById('error-message').style.display = 'none';
        }

        // Update cart display
        function updateCartDisplay() {
            const cartItems = document.getElementById('cart-items');
            
            if (cart.length === 0) {
                cartItems.innerHTML = `
                    <div class="text-center py-8 text-gray-500">
                        <svg class="w-12 h-12 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-2.5 5M7 13l2.5 5m6-5v6a2 2 0 01-2 2H9a2 2 0 01-2-2v-6m8 0V9a2 2 0 00-2-2H9a2 2 0 00-2 2v4.01"></path>
                        </svg>
                        <p class="text-lg font-semibold text-gray-600">Cart is Empty</p>
                        <p class="text-sm text-gray-500">Scan items to add them to the cart</p>
                    </div>
                `;
                return;
            }

            let html = '';
                cart.forEach((item, index) => {
                    const expirationDate = item.expiration_date ? new Date(item.expiration_date).toLocaleDateString() : 'N/A';
                    const expirationStatus = item.expiration_date ? (new Date(item.expiration_date) < new Date() ? 'text-red-600' : 'text-gray-600') : 'text-gray-500';
                    const itemTotal = (item.price * item.quantity).toFixed(2);
                    
                    html += `
                        <div class="cart-item bg-gray-50 rounded-lg p-4 border border-gray-200">
                            <div class="flex justify-between items-start mb-3">
                                <div class="flex-1">
                                    <h4 class="font-semibold text-gray-800 mb-1">${item.name}</h4>
                                    <p class="text-xs text-gray-500 mb-1">Barcode: ${item.barcode}</p>
                                    <p class="text-xs ${expirationStatus}">Exp: ${expirationDate}</p>
                                </div>
                                <button onclick="removeItem(${index})" class="w-6 h-6 bg-red-100 text-red-600 rounded flex items-center justify-center hover:bg-red-200">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>
                            </div>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-2">
                                    <button onclick="updateQuantity(${index}, -1)" class="w-8 h-8 bg-white border border-gray-300 rounded-lg flex items-center justify-center hover:bg-gray-100">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                                        </svg>
                                    </button>
                                    <span class="w-12 text-center font-semibold text-gray-800">${item.quantity}</span>
                                    <button onclick="updateQuantity(${index}, 1)" class="w-8 h-8 bg-white border border-gray-300 rounded-lg flex items-center justify-center hover:bg-gray-100">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                        </svg>
                                    </button>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm text-gray-600">₱${item.price.toFixed(2)} × ${item.quantity}</p>
                                    <p class="text-lg font-bold text-gray-800">₱${itemTotal}</p>
                                </div>
                            </div>
                        </div>
                    `;
                });
            
            cartItems.innerHTML = html;
        }

        // Update quantity
        function updateQuantity(index, change) {
            const item = cart[index];
            
            if (change > 0) {
                // Check stock limit when increasing quantity
                if (item.quantity >= item.stock) {
                    showError(`Cannot add more. Only ${item.stock} units available.`);
                    return;
                }
            }
            
            item.quantity += change;
            if (item.quantity <= 0) {
                cart.splice(index, 1);
            }
            updateCartDisplay();
            updateTotals();
        }

        // Remove item
        function removeItem(index) {
            cart.splice(index, 1);
            updateCartDisplay();
            updateTotals();
        }

        // Update totals
        function updateTotals() {
            const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            
            // Calculate discount
            let discount = 0;
            if (discountAmount > 0) {
                if (discountType === 'percentage') {
                    discount = subtotal * (discountAmount / 100);
                } else {
                    discount = Math.min(discountAmount, subtotal); // Don't allow discount to exceed subtotal
                }
            }
            
            const total = Math.max(0, subtotal - discount); // Ensure total doesn't go negative

            // Update subtotal if element exists
            const subtotalEl = document.getElementById('subtotal');
            if (subtotalEl) {
                subtotalEl.textContent = `₱${subtotal.toFixed(2)}`;
            }

            // Update total
            document.getElementById('total').textContent = `₱${total.toFixed(2)}`;
            
            // Show discount if applied
            if (discount > 0) {
                // Add discount display if it doesn't exist
                let discountEl = document.getElementById('discount-display');
                if (!discountEl) {
                    const totalsDiv = document.querySelector('.bg-gray-50.rounded-lg.p-6');
                    const subtotalDiv = totalsDiv.querySelector('.flex.justify-between.items-center');
                    discountEl = document.createElement('div');
                    discountEl.id = 'discount-display';
                    discountEl.className = 'flex justify-between items-center text-red-600';
                    discountEl.innerHTML = `
                        <span class="text-lg font-semibold">Discount:</span>
                        <span class="text-lg font-semibold">-₱<span id="discount-amount">0.00</span></span>
                    `;
                    totalsDiv.insertBefore(discountEl, totalsDiv.querySelector('.border-t'));
                }
                document.getElementById('discount-amount').textContent = discount.toFixed(2);
                discountEl.style.display = 'flex';
            } else {
                const discountEl = document.getElementById('discount-display');
                if (discountEl) {
                    discountEl.style.display = 'none';
                }
            }

            // Enable/disable process payment button
            document.getElementById('process-payment').disabled = cart.length === 0;
            
            // Update change calculation
            updateChangeCalculation();
        }

        // Update change calculation
        function updateChangeCalculation() {
            const paymentAmount = parseFloat(document.getElementById('payment-amount').value) || 0;
            const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            
            // Calculate discount
            let discount = 0;
            if (discountAmount > 0) {
                if (discountType === 'percentage') {
                    discount = subtotal * (discountAmount / 100);
                } else {
                    discount = Math.min(discountAmount, subtotal);
                }
            }
            
            const total = Math.max(0, subtotal - discount);
            const change = paymentAmount - total;
            
            const changeDisplay = document.getElementById('change-display');
            const insufficientPayment = document.getElementById('insufficient-payment');
            const changeAmount = document.getElementById('change-amount');
            
            // Hide both displays first
            changeDisplay.style.display = 'none';
            insufficientPayment.style.display = 'none';
            
            if (paymentAmount > 0) {
                if (change > 0) {
                    // Show change
                    changeAmount.textContent = `₱${change.toFixed(2)}`;
                    changeDisplay.style.display = 'block';
                } else if (change < 0) {
                    // Show insufficient payment warning
                    insufficientPayment.style.display = 'block';
                }
                // If change is exactly 0, don't show anything - this means exact payment
            }
        }

        // Handle payment amount input
        document.getElementById('payment-amount').addEventListener('input', function() {
            updateChangeCalculation();
        });

        // Process payment
        document.getElementById('process-payment').addEventListener('click', function() {
            if (cart.length === 0) return;

            const paymentAmount = parseFloat(document.getElementById('payment-amount').value) || 0;
            const paymentMethod = document.getElementById('payment-method').value;
            const total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            const change = paymentAmount - total;

            // Validate payment amount
            if (paymentAmount <= 0) {
                showError('Please enter a valid payment amount');
                return;
            }

            if (change < 0) {
                showError('Payment amount is insufficient. Please enter a higher amount.');
                return;
            }

            // Calculate discount
            const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            let discount = 0;
            if (discountAmount > 0) {
                if (discountType === 'percentage') {
                    discount = subtotal * (discountAmount / 100);
                } else {
                    discount = Math.min(discountAmount, subtotal);
                }
            }
            const finalTotal = Math.max(0, subtotal - discount);
            const finalChange = paymentAmount - finalTotal;
            
            // Create transaction data
            const transactionData = {
                payment_amount: paymentAmount,
                payment_method: paymentMethod,
                items: cart,
                subtotal: subtotal,
                discount: discount,
                tax: 0,
                total: finalTotal,
                change: finalChange,
                _token: '{{ csrf_token() }}'
            };

            // Process transaction
            fetch('/cashier/process-transaction', {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                },
                body: JSON.stringify(transactionData)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showSuccess('Transaction completed successfully!');
                    // Show receipt modal
                    showReceipt(data.sale_id);
                    // Clear cart and payment amount
                    cart = [];
                    discountAmount = 0;
                    discountType = 'percentage';
                    updateCartDisplay();
                    updateTotals();
                    document.getElementById('payment-amount').value = '';
                    // Hide change displays
                    document.getElementById('change-display').style.display = 'none';
                    document.getElementById('insufficient-payment').style.display = 'none';
                } else {
                    showError(data.message || 'Transaction failed');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showError('Transaction failed');
            });
        });

        // Clear cart
        document.getElementById('clear-cart').addEventListener('click', function() {
            if (cart.length === 0) return;
            
            if (confirm('Are you sure you want to clear the cart?')) {
                cart = [];
                discountAmount = 0;
                discountType = 'percentage';
                updateCartDisplay();
                updateTotals();
                // Clear payment amount and hide change displays
                document.getElementById('payment-amount').value = '';
                document.getElementById('change-display').style.display = 'none';
                document.getElementById('insufficient-payment').style.display = 'none';
            }
        });

        // Hold transaction
        document.getElementById('hold-transaction').addEventListener('click', function() {
            if (cart.length === 0) {
                showError('Cart is empty. Nothing to hold.');
                return;
            }
            
            if (confirm('Are you sure you want to hold this transaction? You can resume it later.')) {
                // Store cart in sessionStorage
                sessionStorage.setItem('heldTransaction', JSON.stringify({
                    cart: cart,
                    timestamp: new Date().toISOString()
                }));
                
                showSuccess('Transaction held successfully!');
                // Clear cart
                cart = [];
                updateCartDisplay();
                updateTotals();
                document.getElementById('payment-amount').value = '';
                document.getElementById('change-display').style.display = 'none';
                document.getElementById('insufficient-payment').style.display = 'none';
            }
        });
        
        // Check for held transaction on page load
        window.addEventListener('DOMContentLoaded', function() {
            const heldTransaction = sessionStorage.getItem('heldTransaction');
            if (heldTransaction) {
                try {
                    const data = JSON.parse(heldTransaction);
                    if (confirm('You have a held transaction. Would you like to restore it?')) {
                        cart = data.cart || [];
                        updateCartDisplay();
                        updateTotals();
                        sessionStorage.removeItem('heldTransaction');
                        showSuccess('Held transaction restored!');
                    } else {
                        sessionStorage.removeItem('heldTransaction');
                    }
                } catch (e) {
                    sessionStorage.removeItem('heldTransaction');
                }
            }
        });

        // Utility functions
        function showSuccess(message) {
            if (window.Swal) {
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: message,
                    timer: 3000,
                    showConfirmButton: false
                });
            }
        }

        function showError(message) {
            if (window.Swal) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: message,
                    timer: 3000,
                    showConfirmButton: false
                });
            }
        }

        // Receipt functions
        function showReceipt(saleId) {
            // Fetch receipt data
            fetch(`/sales/receipt/${saleId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        populateReceipt(data.receipt);
                        document.getElementById('receipt-modal').style.display = 'flex';
                    } else {
                        showError('Failed to generate receipt');
                    }
                })
                .catch(error => {
                    console.error('Error fetching receipt:', error);
                    showError('Failed to generate receipt');
                });
        }

        function populateReceipt(receipt) {
            // Populate receipt header
            document.getElementById('receipt-date').textContent = receipt.date;
            document.getElementById('receipt-cashier').textContent = `Cashier: ${receipt.cashier}`;
            document.getElementById('receipt-sale-id').textContent = receipt.sale_id;

            // Populate receipt items
            const itemsContainer = document.getElementById('receipt-items');
            itemsContainer.innerHTML = '';
            
            receipt.items.forEach(item => {
                const itemElement = document.createElement('div');
                itemElement.className = 'flex justify-between text-sm';
                itemElement.innerHTML = `
                    <div class="flex-1">
                        <div class="font-medium">${item.name}</div>
                        <div class="text-gray-500 text-xs">${item.barcode}</div>
                    </div>
                    <div class="w-12 text-center">${item.quantity}</div>
                    <div class="w-16 text-right">₱${parseFloat(item.unit_price).toFixed(2)}</div>
                    <div class="w-16 text-right font-medium">₱${parseFloat(item.line_total).toFixed(2)}</div>
                `;
                itemsContainer.appendChild(itemElement);
            });

            // Populate totals
            document.getElementById('receipt-total').textContent = `₱${parseFloat(receipt.total).toFixed(2)}`;
            document.getElementById('receipt-payment-method').textContent = receipt.payment_method.charAt(0).toUpperCase() + receipt.payment_method.slice(1);
            document.getElementById('receipt-cash-tendered').textContent = `₱${parseFloat(receipt.cash_tendered).toFixed(2)}`;
            document.getElementById('receipt-change').textContent = `₱${parseFloat(receipt.change_due).toFixed(2)}`;
        }

        // Receipt modal event listeners
        document.getElementById('close-receipt').addEventListener('click', function() {
            document.getElementById('receipt-modal').style.display = 'none';
        });

        document.getElementById('print-receipt').addEventListener('click', function() {
            // Create a new window for printing
            const printWindow = window.open('', '_blank');
            const receiptContent = document.querySelector('#receipt-modal .bg-white').innerHTML;
            
            printWindow.document.write(`
                <!DOCTYPE html>
                <html>
                <head>
                    <title>Receipt</title>
                    <style>
                        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; }
                        .text-center { text-align: center; }
                        .text-right { text-align: right; }
                        .font-bold { font-weight: bold; }
                        .font-medium { font-weight: 500; }
                        .text-sm { font-size: 12px; }
                        .text-lg { font-size: 16px; }
                        .text-2xl { font-size: 20px; }
                        .text-gray-600 { color: #4b5563; }
                        .text-gray-800 { color: #1f2937; }
                        .text-green-600 { color: #059669; }
                        .border-t { border-top: 1px solid #e5e7eb; }
                        .border-b { border-bottom: 1px solid #e5e7eb; }
                        .pt-2 { padding-top: 8px; }
                        .pb-2 { padding-bottom: 8px; }
                        .mb-2 { margin-bottom: 8px; }
                        .mb-4 { margin-bottom: 16px; }
                        .mb-6 { margin-bottom: 24px; }
                        .space-y-2 > * + * { margin-top: 8px; }
                        .flex { display: flex; }
                        .justify-between { justify-content: space-between; }
                        .items-center { align-items: center; }
                        .w-12 { width: 48px; }
                        .w-16 { width: 64px; }
                        .flex-1 { flex: 1; }
                    </style>
                </head>
                <body>
                    ${receiptContent}
                </body>
                </html>
            `);
            
            printWindow.document.close();
            printWindow.print();
        });

        // Close receipt modal when clicking outside
        document.getElementById('receipt-modal').addEventListener('click', function(e) {
            if (e.target === this) {
                this.style.display = 'none';
            }
        });

        // Quick Actions functionality
        let discountAmount = 0;
        let discountType = 'percentage'; // 'percentage' or 'fixed'
        
        // Discount button
        document.getElementById('discount-btn').addEventListener('click', function() {
            if (cart.length === 0) {
                showError('Cart is empty. Add items before applying discount.');
                return;
            }
            
            Swal.fire({
                title: 'Apply Discount',
                html: `
                    <div class="text-left">
                        <label class="block mb-2">Discount Type:</label>
                        <select id="discount-type" class="w-full px-3 py-2 border border-gray-300 rounded-lg mb-4">
                            <option value="percentage">Percentage (%)</option>
                            <option value="fixed">Fixed Amount (₱)</option>
                        </select>
                        <label class="block mb-2">Discount Value:</label>
                        <input type="number" id="discount-value" class="w-full px-3 py-2 border border-gray-300 rounded-lg" 
                               placeholder="Enter discount" min="0" step="0.01">
                    </div>
                `,
                showCancelButton: true,
                confirmButtonText: 'Apply',
                cancelButtonText: 'Cancel',
                preConfirm: () => {
                    const type = document.getElementById('discount-type').value;
                    const value = parseFloat(document.getElementById('discount-value').value);
                    
                    if (isNaN(value) || value <= 0) {
                        Swal.showValidationMessage('Please enter a valid discount value');
                        return false;
                    }
                    
                    if (type === 'percentage' && value > 100) {
                        Swal.showValidationMessage('Percentage cannot exceed 100%');
                        return false;
                    }
                    
                    return { type, value };
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    discountAmount = result.value.value;
                    discountType = result.value.type;
                    updateTotals();
                    showSuccess(`Discount applied: ${discountType === 'percentage' ? discountAmount + '%' : '₱' + discountAmount.toFixed(2)}`);
                }
            });
        });
        
        // Refund button
        document.getElementById('refund-btn').addEventListener('click', function() {
            Swal.fire({
                title: 'Process Refund',
                html: `
                    <div class="text-left">
                        <label class="block mb-2">Transaction ID:</label>
                        <input type="text" id="refund-transaction-id" class="w-full px-3 py-2 border border-gray-300 rounded-lg mb-4" 
                               placeholder="Enter transaction ID">
                        <label class="block mb-2">Reason:</label>
                        <textarea id="refund-reason" class="w-full px-3 py-2 border border-gray-300 rounded-lg" 
                                  placeholder="Enter refund reason" rows="3"></textarea>
                    </div>
                `,
                showCancelButton: true,
                confirmButtonText: 'Process Refund',
                cancelButtonText: 'Cancel',
                preConfirm: () => {
                    const transactionId = document.getElementById('refund-transaction-id').value.trim();
                    const reason = document.getElementById('refund-reason').value.trim();
                    
                    if (!transactionId) {
                        Swal.showValidationMessage('Please enter a transaction ID');
                        return false;
                    }
                    
                    return { transactionId, reason };
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    // In a real implementation, this would call a refund API
                    showSuccess('Refund request submitted. Please contact administrator for processing.');
                }
            });
        });
        
        // Void Item button
        document.getElementById('void-item-btn').addEventListener('click', function() {
            if (cart.length === 0) {
                showError('Cart is empty. Nothing to void.');
                return;
            }
            
            // Show list of items to void
            const itemsList = cart.map((item, index) => 
                `${index + 1}. ${item.name} (Qty: ${item.quantity})`
            ).join('\n');
            
            Swal.fire({
                title: 'Void Item',
                html: `
                    <div class="text-left">
                        <p class="mb-3">Select item to void:</p>
                        <select id="void-item-select" class="w-full px-3 py-2 border border-gray-300 rounded-lg mb-4">
                            ${cart.map((item, index) => 
                                `<option value="${index}">${item.name} (Qty: ${item.quantity})</option>`
                            ).join('')}
                        </select>
                        <label class="block mb-2">Reason:</label>
                        <textarea id="void-reason" class="w-full px-3 py-2 border border-gray-300 rounded-lg" 
                                  placeholder="Enter void reason" rows="3"></textarea>
                    </div>
                `,
                showCancelButton: true,
                confirmButtonText: 'Void Item',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#dc2626',
                preConfirm: () => {
                    const index = parseInt(document.getElementById('void-item-select').value);
                    const reason = document.getElementById('void-reason').value.trim();
                    
                    if (!reason) {
                        Swal.showValidationMessage('Please enter a reason for voiding');
                        return false;
                    }
                    
                    return { index, reason };
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    const item = cart[result.value.index];
                    cart.splice(result.value.index, 1);
                    updateCartDisplay();
                    updateTotals();
                    showSuccess(`Item "${item.name}" voided successfully.`);
                }
            });
        });
        
        // Reprint button
        document.getElementById('reprint-btn').addEventListener('click', function() {
            Swal.fire({
                title: 'Reprint Receipt',
                html: `
                    <div class="text-left">
                        <label class="block mb-2">Transaction ID:</label>
                        <input type="text" id="reprint-transaction-id" class="w-full px-3 py-2 border border-gray-300 rounded-lg" 
                               placeholder="Enter transaction ID">
                    </div>
                `,
                showCancelButton: true,
                confirmButtonText: 'Reprint',
                cancelButtonText: 'Cancel',
                preConfirm: () => {
                    const transactionId = document.getElementById('reprint-transaction-id').value.trim();
                    
                    if (!transactionId) {
                        Swal.showValidationMessage('Please enter a transaction ID');
                        return false;
                    }
                    
                    return transactionId;
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    // Fetch receipt and show it
                    fetch(`/sales/receipt/${result.value}`)
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                populateReceipt(data.receipt);
                                document.getElementById('receipt-modal').style.display = 'flex';
                                // Auto-trigger print
                                setTimeout(() => {
                                    document.getElementById('print-receipt').click();
                                }, 500);
                            } else {
                                showError('Transaction not found or receipt unavailable.');
                            }
                        })
                        .catch(error => {
                            console.error('Error fetching receipt:', error);
                            showError('Failed to fetch receipt. Please check the transaction ID.');
                        });
                }
            });
        });

        // Initialize
        updateCartDisplay();
        updateTotals();

        // Time-out flow
        const logoutBtn = document.getElementById('logout-btn');
        const logoutForm = document.getElementById('logout-form');
        const timeoutModal = document.getElementById('timeout-modal');
        const timeoutNow = document.getElementById('timeout-now');
        const timeoutTotal = document.getElementById('timeout-total');

        function openTimeoutModal() {
            if (!timeoutModal || !timeoutNow) return;
            
            timeoutNow.value = new Date().toLocaleString();
            // Fetch summary (name, total sales, now)
            fetch("{{ route('api.logs.summary') }}", { credentials: 'same-origin' })
                .then(r => r.json().catch(() => ({})))
                .then(data => {
                    if (data && data.success && timeoutTotal) {
                        timeoutTotal.value = `₱${parseFloat(data.data.total_sales || 0).toFixed(2)}`;
                    } else if (timeoutTotal) {
                        timeoutTotal.value = '₱0.00';
                    }
                })
                .catch(() => {
                    if (timeoutTotal) {
                        timeoutTotal.value = '₱0.00';
                    }
                });
            timeoutModal.style.display = 'flex';
        }

        function closeTimeoutModal() {
            if (timeoutModal) {
                timeoutModal.style.display = 'none';
            }
        }

        if (logoutBtn) {
            logoutBtn.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                openTimeoutModal();
            });
        }

        const cancelTimeoutBtn = document.getElementById('cancel-timeout');
        if (cancelTimeoutBtn) {
            cancelTimeoutBtn.addEventListener('click', () => {
                closeTimeoutModal();
            });
        }

        const confirmTimeoutBtn = document.getElementById('confirm-timeout');
        if (confirmTimeoutBtn) {
            confirmTimeoutBtn.addEventListener('click', () => {
                // Call time-out endpoint, then submit logout
                fetch("{{ route('api.logs.time-out') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    credentials: 'same-origin',
                    body: JSON.stringify({})
                })
                .then(r => r.json().catch(() => ({})))
                .then(() => {
                    if (logoutForm) {
                        logoutForm.submit();
                    }
                })
                .catch(() => {
                    // Even if it fails, proceed to logout to not block the cashier
                    if (logoutForm) {
                        logoutForm.submit();
                    }
                });
            });
        }
        
        // Close timeout modal when clicking outside
        if (timeoutModal) {
            timeoutModal.addEventListener('click', function(e) {
                if (e.target === this) {
                    closeTimeoutModal();
                }
            });
        }
    </script>

    <!-- Include Inventory Popup -->
    @include('inventory-popup')
</body>
</html>