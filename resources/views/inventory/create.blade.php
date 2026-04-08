<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add New Item - Jeanel's Store</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- SweetAlert2 for notifications -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style
        .sidebar-transition {
            transition: all 0.3s ease-in-out;
        }
        .card-hover {
            transition: all 0.3s ease-in-out;
        }
        .card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 10px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>
</head>
<body class="bg-gray-50 font-sans custom-scrollbar text-gray-800">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="w-72 bg-white shadow-lg sidebar-transition">
            <div class="flex items-center justify-center h-20 bg-gray-800">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center shadow-sm">
                        <svg class="w-6 h-6 text-gray-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-white text-xl font-bold">Jeanel's Store</h1>
                        <p class="text-white text-xs">Inventory Management</p>
                    </div>
                </div>
            </div>
            
            <nav class="mt-8 px-6">
                <div class="space-y-2">
                    <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition-all duration-300">
                        <div class="w-8 h-8 bg-gray-100 rounded-lg flex items-center justify-center mr-4">
                            <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5a2 2 0 012-2h4a2 2 0 012 2v6H8V5z"></path>
                            </svg>
                        </div>
                        <span>Dashboard</span>
                    </a>
                    
                    <a href="{{ route('inventory.index') }}" class="flex items-center px-4 py-3 text-gray-700 bg-blue-50 border-l-4 border-blue-600 rounded-r-lg">
                        <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-4">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            </svg>
                        </div>
                        <span class="font-semibold">Inventory</span>
                    </a>
                    
                    
                    <a href="#" class="flex items-center px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition-all duration-300">
                        <div class="w-8 h-8 bg-gray-100 rounded-lg flex items-center justify-center mr-4">
                            <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                        </div>
                        <span>Users</span>
                    </a>
                    
                    <a href="#" class="flex items-center px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition-all duration-300">
                        <div class="w-8 h-8 bg-gray-100 rounded-lg flex items-center justify-center mr-4">
                            <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                        </div>
                        <span>Reports</span>
                    </a>
                    
                    <a href="#" class="flex items-center px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition-all duration-300">
                        <div class="w-8 h-8 bg-gray-100 rounded-lg flex items-center justify-center mr-4">
                            <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                        </div>
                        <span>Settings</span>
                    </a>
                </div>
            </nav>
        </div>
        
        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Header -->
            <header class="bg-white shadow-sm border-b border-gray-200">
                <div class="flex items-center justify-between px-8 py-6">
                    <div class="flex items-center space-x-4">
                        <h2 class="text-2xl font-bold text-gray-800">Add New Item</h2>
                    </div>
                    
                    <div class="flex items-center space-x-6">
                        <a href="{{ route('inventory.index') }}" class="bg-gray-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-gray-700 transition-all duration-300">
                            Back to Inventory
                        </a>
                        
                        <div class="flex items-center space-x-3">
                            <div class="w-12 h-12 bg-gray-600 rounded-lg flex items-center justify-center text-white font-bold text-lg">
                                {{ Auth::user()->name ? substr(Auth::user()->name, 0, 1) : 'A' }}
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">{{ Auth::user()->name ?? 'Admin User' }}</p>
                                <p class="text-xs text-gray-500">System Administrator</p>
                            </div>
                            <div class="relative">
                                <form method="POST" action="{{ route('logout') }}" class="inline">
                                    @csrf
                                    <button type="submit" class="text-gray-400 hover:text-gray-600 transition-colors duration-200">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>
            
            <!-- Main Content Area -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-8 custom-scrollbar">
                <div class="max-w-4xl mx-auto">
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-8">
                        <div class="mb-8">
                            <h3 class="text-xl font-bold text-gray-800 mb-2">Item Information</h3>
                            <p class="text-gray-600">Add a new item to your inventory</p>
                        </div>

                        <form action="{{ route('inventory.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                            @csrf
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Basic Information -->
                                <div class="space-y-4">
                                    <div>
                                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Item Name *</label>
                                        <input type="text" id="name" name="name" value="{{ old('name') }}" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Enter item name">
                                        @error('name')
                                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div>
                                        <label for="category" class="block text-sm font-medium text-gray-700 mb-2">Category *</label>
                                        <select id="category" name="category" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                            <option value="">Select Category</option>
                                        </select>
                                        @error('category')
                                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                 
                                </div>
                                
                                <!-- Identification -->
                                <div class="space-y-4">
                                    <div>
                                        <label for="barcode" class="block text-sm font-medium text-gray-700 mb-2">Barcode *</label>
                                        <input type="text" id="barcode" name="barcode" value="{{ old('barcode') }}" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Enter barcode">
                                        <div id="barcode-status" class="mt-2 text-sm hidden">
                                            <div id="barcode-exists" class="bg-yellow-50 border border-yellow-200 rounded-lg p-3 hidden">
                                                <div class="flex items-center">
                                                    <svg class="w-5 h-5 text-yellow-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                                    </svg>
                                                    <div>
                                                        <p class="text-yellow-800 font-medium">Barcode already exists!</p>
                                                        <p class="text-yellow-700 text-xs">The stock will be added to the existing item instead of creating a new one.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div id="barcode-available" class="bg-green-50 border border-green-200 rounded-lg p-3 hidden">
                                                <div class="flex items-center">
                                                    <svg class="w-5 h-5 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                    </svg>
                                                    <p class="text-green-800 font-medium">Barcode is available</p>
                                                </div>
                                            </div>
                                        </div>
                                        @error('barcode')
                                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Pricing -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="cost_price" class="block text-sm font-medium text-gray-700 mb-2">Cost Price *</label>
                                    <div class="relative">
                                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500">$</span>
                                        <input type="number" id="cost_price" name="cost_price" value="{{ old('cost_price') }}" step="0.01" min="0" required class="w-full pl-8 pr-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="0.00">
                                    </div>
                                    @error('cost_price')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                                
                                <div>
                                    <label for="selling_price" class="block text-sm font-medium text-gray-700 mb-2">Selling Price *</label>
                                    <div class="relative">
                                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500">$</span>
                                        <input type="number" id="selling_price" name="selling_price" value="{{ old('selling_price') }}" step="0.01" min="0" required class="w-full pl-8 pr-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="0.00">
                                    </div>
                                    @error('selling_price')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                            
                            <!-- Stock Management -->
                            <div>
                                <label for="current_stock" class="block text-sm font-medium text-gray-700 mb-2">Initial Stock *</label>
                                <input type="number" id="current_stock" name="current_stock" value="{{ old('current_stock', 0) }}" min="0" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="0">
                                @error('current_stock')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <!-- Additional Information -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="expiration_date" class="block text-sm font-medium text-gray-700 mb-2">Expiration Date *</label>
                                    <input type="date" id="expiration_date" name="expiration_date" value="{{ old('expiration_date') }}" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    @error('expiration_date')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                    <p id="expiration_help" class="text-xs text-gray-500 mt-1">Required for all items.</p>
                                </div>
                                
                                <div>
                                    <label for="supplier" class="block text-sm font-medium text-gray-700 mb-2">Supplier *</label>
                                    <input type="text" id="supplier" name="supplier" value="{{ old('supplier') }}" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Enter supplier name">
                                    @error('supplier')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                            
                            <!-- Form Actions -->
                            <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-200">
                                <a href="{{ route('inventory.index') }}" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg font-semibold hover:bg-gray-50 transition-all duration-300">
                                    Cancel
                                </a>
                                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition-all duration-300">
                                    Add Item
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script>
        // Show success messages
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: '{{ session("success") }}',
                timer: 3000,
                showConfirmButton: false
            });
        @endif

        // Show error messages
        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: '{{ session("error") }}',
                timer: 3000,
                showConfirmButton: false
            });
        @endif

        // Category and subcategory configuration
        const categories = @json(config('inventory_categories.categories'));
        
        // Populate category dropdown
        const categorySelect = document.getElementById('category');
        const subcategorySelect = document.getElementById('subcategory');
        const subcategoryContainer = document.getElementById('subcategory-container');
        
        categories.forEach(cat => {
            const option = document.createElement('option');
            option.value = cat.category;
            option.textContent = cat.category;
            categorySelect.appendChild(option);
        });

        // Handle category change
        categorySelect.addEventListener('change', function() {
            const selectedCategory = categories.find(cat => cat.category === this.value);
            
            // Clear subcategory dropdown
            subcategorySelect.innerHTML = '<option value="">Select Subcategory</option>';
            
            // Show/hide subcategory based on whether category has subcategories
            if (selectedCategory && selectedCategory.subcategories && selectedCategory.subcategories.length > 0) {
                subcategoryContainer.classList.remove('hidden');
                
                // Populate subcategories
                selectedCategory.subcategories.forEach(subcat => {
                    const option = document.createElement('option');
                    option.value = subcat.subcategory;
                    option.textContent = subcat.subcategory;
                    subcategorySelect.appendChild(option);
                });
            } else {
                subcategoryContainer.classList.add('hidden');
            }
        });

        // Restore old values if any
        @if(old('category'))
            categorySelect.value = '{{ old("category") }}';
            categorySelect.dispatchEvent(new Event('change'));
        @endif
        
        @if(old('subcategory'))
            setTimeout(() => {
                subcategorySelect.value = '{{ old("subcategory") }}';
            }, 100);
        @endif

        // Auto-generate barcode if empty
        document.getElementById('name').addEventListener('input', function() {
            const barcodeInput = document.getElementById('barcode');
            if (!barcodeInput.value) {
                const name = this.value.replace(/[^0-9]/g, '');
                if (name.length > 0) {
                    barcodeInput.value = '123' + name.padStart(9, '0');
                    // Check barcode after auto-generation
                    checkBarcodeExists(barcodeInput.value);
                }
            }
        });

        // Barcode checking functionality
        let barcodeCheckTimeout;
        document.getElementById('barcode').addEventListener('input', function() {
            const barcode = this.value.trim();
            
            // Clear previous timeout
            clearTimeout(barcodeCheckTimeout);
            
            // Hide status initially
            hideBarcodeStatus();
            
            if (barcode.length >= 3) {
                // Debounce the check to avoid too many requests
                barcodeCheckTimeout = setTimeout(() => {
                    checkBarcodeExists(barcode);
                }, 500);
            }
        });

        function checkBarcodeExists(barcode) {
            if (!barcode || barcode.length < 3) {
                hideBarcodeStatus();
                return;
            }

            fetch(`/inventory/check-barcode/${encodeURIComponent(barcode)}`)
                .then(response => response.json())
                .then(data => {
                    if (data.exists) {
                        showBarcodeExists(data.item);
                    } else {
                        showBarcodeAvailable();
                    }
                })
                .catch(error => {
                    console.error('Error checking barcode:', error);
                    hideBarcodeStatus();
                });
        }

        function showBarcodeExists(item) {
            hideBarcodeStatus();
            document.getElementById('barcode-status').classList.remove('hidden');
            document.getElementById('barcode-exists').classList.remove('hidden');
            
            // Update the warning message with item details
            const warningText = document.querySelector('#barcode-exists p:last-child');
            warningText.textContent = `The stock will be added to existing item "${item.name}" (Current stock: ${item.current_stock} units).`;
        }

        function showBarcodeAvailable() {
            hideBarcodeStatus();
            document.getElementById('barcode-status').classList.remove('hidden');
            document.getElementById('barcode-available').classList.remove('hidden');
        }

        function hideBarcodeStatus() {
            document.getElementById('barcode-status').classList.add('hidden');
            document.getElementById('barcode-exists').classList.add('hidden');
            document.getElementById('barcode-available').classList.add('hidden');
        }

        // Expiration date is now always required
        // No need for conditional logic since all fields are required
    </script>
</body>
</html>
