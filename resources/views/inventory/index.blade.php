@php($title = 'Inventory Management - Jeanel\'s Store')
@php($page = 'Inventory Management')
@extends('layouts.app')

@push('head')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endpush

@section('content')
            <div class="flex-1 overflow-y-auto p-8 custom-scrollbar">
                <!-- Filter and Tabs Section -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-8">
                    <!-- Filter Button and Controls -->
                    <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            <!-- Filter Button -->
                            <div class="relative">
                                <button onclick="toggleFilterMenu()" class="flex items-center space-x-2 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-sm font-medium">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                                    </svg>
                                    <span>Filter & Sort</span>
                                    @if(isset($category) && $category)
                                        <span class="bg-blue-500 text-white text-xs rounded-full px-2 py-0.5">Active</span>
                                    @endif
                                </button>
                                
                                <!-- Filter Dropdown Menu -->
                                <div id="filterMenu" class="hidden absolute left-0 mt-2 w-80 bg-white rounded-lg shadow-lg border border-gray-200 z-10 p-4">
                                    <form method="GET" action="{{ route('inventory.index') }}" id="filterForm">
                                        @if(isset($stock_filter) && $stock_filter)
                                            <input type="hidden" name="stock_filter" value="{{ $stock_filter }}">
                                        @endif
                                        
                                        <!-- Category Filter -->
                                        <div class="mb-4">
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Category</label>
                                            <select name="category" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                                                <option value="">All Categories</option>
                                                @foreach($categories ?? [] as $cat)
                                                    <option value="{{ $cat }}" {{ isset($category) && $category === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        
                                        <!-- Action Buttons -->
                                        <div class="flex space-x-2">
                                            <button type="submit" class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-sm font-medium">
                                                Apply Filters
                                            </button>
                                            <a href="{{ route('inventory.index', collect(request()->query())->except(['category'])->all()) }}" class="flex-1 px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors text-sm font-medium text-center">
                                                Clear
                                            </a>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            
                            <!-- Active Filters Display -->
                            @if(isset($category) && $category)
                                <div class="flex items-center space-x-2 px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm">
                                    <span>Category: {{ $category }}</span>
                                    <a href="{{ route('inventory.index', collect(request()->query())->except(['category'])->all()) }}" class="hover:text-blue-600">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                    
                    <!-- Inventory Tabs -->
                    <div class="border-b border-gray-200">
                        <nav class="flex space-x-8 px-6" aria-label="Tabs">
                            <a href="{{ route('inventory.index', collect(request()->query())->except(['stock_filter'])->all()) }}" class="{{ !isset($stock_filter) || $stock_filter === null ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors">
                                All Items
                            </a>
                            <a href="{{ route('inventory.index', collect(request()->query())->except(['stock_filter'])->merge(['stock_filter' => 'low_stock'])->all()) }}" class="{{ isset($stock_filter) && $stock_filter === 'low_stock' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors">
                                Low Stock
                            </a>
                            <a href="{{ route('inventory.index', collect(request()->query())->except(['stock_filter'])->merge(['stock_filter' => 'out_of_stock'])->all()) }}" class="{{ isset($stock_filter) && $stock_filter === 'out_of_stock' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors">
                                Out of Stock
                            </a>
                        </nav>
                    </div>
                </div>

                <!-- Search Results Header -->
                @if(isset($query) && $query)
                    <div class="mb-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-blue-800 font-semibold text-lg">Search Results</h3>
                                    <p class="text-blue-600 text-sm">
                                        Found {{ $inventory->total() }} {{ $inventory->total() === 1 ? 'item' : 'items' }} for 
                                        <span class="font-medium">"{{ $query }}"</span>
                                    </p>
                                    @if($inventory->total() > 0)
                                        <p class="text-blue-500 text-xs mt-1">
                                            Showing {{ $inventory->firstItem() }} to {{ $inventory->lastItem() }} of {{ $inventory->total() }} results
                                        </p>
                                    @endif
                                </div>
                            </div>
                            <div class="flex items-center space-x-3">
                                <div class="text-right">
                                    <div class="text-sm text-blue-600">
                                        <span class="font-medium">{{ $inventory->where('current_stock', '>', 5)->count() }}</span> in stock
                                    </div>
                                    <div class="text-sm text-blue-600">
                                        <span class="font-medium">{{ $inventory->where('current_stock', '<=', 5)->where('current_stock', '>', 0)->count() }}</span> low stock
                                    </div>
                                    <div class="text-sm text-blue-600">
                                        <span class="font-medium">{{ $inventory->where('current_stock', 0)->count() }}</span> out of stock
                                    </div>
                                </div>
                                <a href="{{ route('inventory.index') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors text-sm font-medium flex items-center space-x-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                    <span>Clear Search</span>
                                </a>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Inventory Table -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                    @if($inventory->count() > 0)
                        <div class="overflow-x-auto max-h-[calc(100vh-400px)] overflow-y-auto custom-scrollbar">
                            <table class="w-full">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Item</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Barcode</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stock</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($inventory as $item)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex items-center">
                                                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                                        </svg>
                                                    </div>
                                                    <div>
                                                        <div class="text-sm font-medium text-gray-900">{{ $item->name }}</div>
                                                        <div class="text-sm text-gray-500">{{ $item->status }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">
                                                    {{ $item->barcode }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-900">{{ $item->current_stock }}</div>
                                                <div class="text-xs text-gray-500">units</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900">${{ number_format($item->selling_price, 2) }}</div>
                                                <div class="text-xs text-gray-500">Cost: ${{ number_format($item->cost_price, 2) }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                @if($item->current_stock <= 0)
                                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                                        Out of Stock
                                                    </span>
                                                @elseif($item->current_stock <= 5)
                                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                                        Low Stock
                                                    </span>
                                                @else
                                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                                        In Stock
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                <div class="flex items-center space-x-2">
                                                    <a href="{{ route('inventory.show', $item->id) }}" class="text-blue-600 hover:text-blue-900">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                        </svg>
                                                    </a>
                                                    <a href="{{ route('inventory.edit', $item->id) }}" class="text-green-600 hover:text-green-900">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                        </svg>
                                                    </a>
                                                    <form action="{{ route('inventory.destroy', $item->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this item?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-red-600 hover:text-red-900">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                            </svg>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Pagination -->
                        <div class="bg-white px-6 py-4 border-t border-gray-200">
                            <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                                <!-- Mobile Pagination -->
                                <div class="flex-1 flex justify-between w-full sm:hidden">
                                    @if($inventory->previousPageUrl())
                                        <a href="{{ $inventory->previousPageUrl() }}" class="pagination-button">
                                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                            </svg>
                                            <span class="ml-1">Previous</span>
                                        </a>
                                    @else
                                        <span class="pagination-button disabled">
                                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                            </svg>
                                            <span class="ml-1">Previous</span>
                                        </span>
                                    @endif
                                    @if($inventory->nextPageUrl())
                                        <a href="{{ $inventory->nextPageUrl() }}" class="pagination-button">
                                            <span class="mr-1">Next</span>
                                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                            </svg>
                                        </a>
                                    @else
                                        <span class="pagination-button disabled">
                                            <span class="mr-1">Next</span>
                                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                            </svg>
                                        </span>
                                    @endif
                                </div>
                                
                                <!-- Desktop Pagination -->
                                <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between w-full">
                                    <div class="pagination-info">
                                        Showing
                                        <span class="font-medium">{{ $inventory->firstItem() }}</span>
                                        to
                                        <span class="font-medium">{{ $inventory->lastItem() }}</span>
                                        of
                                        <span class="font-medium">{{ $inventory->total() }}</span>
                                        results
                                    </div>
                                    <div class="pagination-wrapper">
                                        {{ $inventory->links() }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="flex items-center justify-center h-64 text-gray-400">
                            <div class="text-center max-w-md">
                                <div class="w-16 h-16 bg-gray-100 rounded-lg flex items-center justify-center mx-auto mb-4">
                                    @if(isset($query) && $query)
                                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                        </svg>
                                    @else
                                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                        </svg>
                                    @endif
                                </div>
                                <p class="text-lg font-semibold text-gray-600">
                                    @if(isset($query) && $query)
                                        No items found for "{{ $query }}"
                                    @else
                                        No Inventory Items
                                    @endif
                                </p>
                                <p class="text-sm text-gray-500">
                                    @if(isset($query) && $query)
                                        Try adjusting your search terms or check for typos
                                    @else
                                        Start by adding your first inventory item
                                    @endif
                                </p>
                                
                                @if(isset($query) && $query)
                                    <div class="mt-4 space-y-2">
                                        <p class="text-xs text-gray-400">Search suggestions:</p>
                                        <div class="flex flex-wrap gap-2 justify-center">
                                            <button onclick="searchSuggestion('{{ substr($query, 0, 3) }}')" class="px-3 py-1 bg-gray-100 text-gray-600 text-xs rounded-full hover:bg-gray-200 transition-colors">
                                                {{ substr($query, 0, 3) }}...
                                            </button>
                                            <button onclick="searchSuggestion('{{ substr($query, -3) }}')" class="px-3 py-1 bg-gray-100 text-gray-600 text-xs rounded-full hover:bg-gray-200 transition-colors">
                                                ...{{ substr($query, -3) }}
                                            </button>
                                            <button onclick="searchSuggestion('')" class="px-3 py-1 bg-gray-100 text-gray-600 text-xs rounded-full hover:bg-gray-200 transition-colors">
                                                Show All
                                            </button>
                                        </div>
                                    </div>
                                @endif
                                
                                <div class="mt-6 space-y-2">
                                    @if(isset($query) && $query)
                                        <a href="{{ route('inventory.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 text-white text-sm font-medium rounded-lg hover:bg-gray-700 transition-colors mr-2">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                            </svg>
                                            Clear Search
                                        </a>
                                    @endif
                                    <a href="{{ route('inventory.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                        </svg>
                                        {{ isset($query) && $query ? 'Add New Item' : 'Add First Item' }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
@endsection

@push('scripts')
    <script>
        // Filter menu toggle
        function toggleFilterMenu() {
            const menu = document.getElementById('filterMenu');
            if (menu) {
                menu.classList.toggle('hidden');
            }
        }
        
        // Close filter menu when clicking outside
        document.addEventListener('click', function(event) {
            const filterButton = event.target.closest('button[onclick="toggleFilterMenu()"]');
            const filterMenu = document.getElementById('filterMenu');
            
            if (!filterButton && filterMenu && !filterMenu.contains(event.target)) {
                filterMenu.classList.add('hidden');
            }
        });
        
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

        // Enhanced search functionality
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            const searchSuggestions = document.getElementById('searchSuggestions');
            const suggestionsList = document.getElementById('suggestionsList');
            let searchTimeout;

            if (searchInput) {
                // Handle Enter key
                searchInput.addEventListener('keypress', function(e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        hideSuggestions();
                        this.closest('form').submit();
                    }
                });

                // Handle input for real-time suggestions
                searchInput.addEventListener('input', function() {
                    const query = this.value.trim();
                    
                    // Clear previous timeout
                    clearTimeout(searchTimeout);
                    
                    if (query.length >= 2) {
                        // Debounce search requests
                        searchTimeout = setTimeout(() => {
                            fetchSuggestions(query);
                        }, 300);
                    } else {
                        hideSuggestions();
                    }
                });

                // Handle focus
                searchInput.addEventListener('focus', function() {
                    if (this.value.trim().length >= 2) {
                        fetchSuggestions(this.value.trim());
                    }
                });

                // Handle blur (with delay to allow clicking on suggestions)
                searchInput.addEventListener('blur', function() {
                    setTimeout(() => {
                        hideSuggestions();
                    }, 200);
                });

                // Handle escape key
                searchInput.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape') {
                        hideSuggestions();
                    }
                });
            }

            // Fetch search suggestions
            function fetchSuggestions(query) {
                fetch(`/api/cashier/product-search?query=${encodeURIComponent(query)}`)
                    .then(response => response.json())
                    .then(products => {
                        displaySuggestions(products);
                    })
                    .catch(error => {
                        console.error('Error fetching suggestions:', error);
                        hideSuggestions();
                    });
            }

            // Display search suggestions
            function displaySuggestions(products) {
                let html = '';
                
                // Add search history if available
                const searchHistory = @json(session('search_history', []));
                if (searchHistory.length > 0 && searchInput.value.trim().length === 0) {
                    html += `
                        <div class="px-4 py-2 bg-gray-50 border-b border-gray-200">
                            <div class="text-xs font-medium text-gray-500 uppercase tracking-wide">Recent Searches</div>
                        </div>
                    `;
                    searchHistory.forEach(term => {
                        html += `
                            <div class="px-4 py-2 hover:bg-gray-50 cursor-pointer border-b border-gray-100 last:border-b-0" onclick="selectSuggestion('${term}', '')">
                                <div class="flex items-center space-x-2">
                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <span class="text-sm text-gray-700">${term}</span>
                                </div>
                            </div>
                        `;
                    });
                }
                
                // Add product suggestions
                if (products.length > 0) {
                    if (html) html += '<div class="px-4 py-2 bg-gray-50 border-b border-gray-200"><div class="text-xs font-medium text-gray-500 uppercase tracking-wide">Products</div></div>';
                    
                    html += products.map(product => `
                        <div class="px-4 py-3 hover:bg-gray-50 cursor-pointer border-b border-gray-100 last:border-b-0" onclick="selectSuggestion('${product.name}', '${product.barcode}')">
                            <div class="flex items-center justify-between">
                                <div>
                                    <div class="font-medium text-gray-900">${product.name}</div>
                                    <div class="text-sm text-gray-500">Barcode: ${product.barcode}</div>
                                </div>
                                <div class="text-right">
                                    <div class="text-sm font-medium text-gray-900">$${parseFloat(product.selling_price).toFixed(2)}</div>
                                    <div class="text-xs text-gray-500">Stock: ${product.current_stock}</div>
                                </div>
                            </div>
                        </div>
                    `).join('');
                }
                
                if (html) {
                    suggestionsList.innerHTML = html;
                    searchSuggestions.classList.remove('hidden');
                } else {
                    hideSuggestions();
                }
            }

            // Hide suggestions
            function hideSuggestions() {
                searchSuggestions.classList.add('hidden');
            }

            // Select suggestion
            window.selectSuggestion = function(name, barcode) {
                searchInput.value = name;
                hideSuggestions();
                searchInput.focus();
            };

            // Click outside to hide suggestions
            document.addEventListener('click', function(e) {
                if (!searchInput.contains(e.target) && !searchSuggestions.contains(e.target)) {
                    hideSuggestions();
                }
            });
        });

        // Search suggestion function for no results page
        window.searchSuggestion = function(query) {
            const searchInput = document.getElementById('searchInput');
            if (searchInput) {
                searchInput.value = query;
                if (query) {
                    // Submit the form to search
                    document.getElementById('searchForm').submit();
                } else {
                    // Clear search and go to index
                    window.location.href = '{{ route("inventory.index") }}';
                }
            }
        };
    </script>
@endpush
