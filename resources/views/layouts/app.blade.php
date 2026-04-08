<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Jeanel\'s Store' }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 8px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        
        /* Enhanced Pagination Styles */
        .pagination-wrapper {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .pagination-wrapper nav {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .pagination-wrapper .pagination-link,
        .pagination-wrapper .pagination-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 2.5rem;
            height: 2.5rem;
            padding: 0 0.75rem;
            font-size: 0.875rem;
            font-weight: 500;
            color: #4b5563;
            background-color: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 0.5rem;
            transition: all 0.2s ease-in-out;
            text-decoration: none;
            cursor: pointer;
            user-select: none;
        }
        
        .pagination-wrapper .pagination-link:hover:not(.disabled):not(.active),
        .pagination-wrapper .pagination-button:hover:not(.disabled):not(.active) {
            background-color: #f9fafb;
            border-color: #d1d5db;
            color: #1f2937;
            transform: translateY(-1px);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }
        
        .pagination-wrapper .pagination-link:active:not(.disabled):not(.active),
        .pagination-wrapper .pagination-button:active:not(.disabled):not(.active) {
            transform: translateY(0);
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
        }
        
        .pagination-wrapper .pagination-link.active,
        .pagination-wrapper .pagination-button.active {
            background-color: #2563eb;
            border-color: #2563eb;
            color: #ffffff;
            font-weight: 600;
            box-shadow: 0 2px 4px rgba(37, 99, 235, 0.2);
        }
        
        .pagination-wrapper .pagination-link.active:hover {
            background-color: #1d4ed8;
            border-color: #1d4ed8;
        }
        
        .pagination-wrapper .pagination-link.disabled,
        .pagination-wrapper .pagination-button.disabled {
            opacity: 0.4;
            cursor: not-allowed;
            pointer-events: none;
            background-color: #f9fafb;
        }
        
        .pagination-wrapper .pagination-link svg,
        .pagination-wrapper .pagination-button svg {
            width: 1rem;
            height: 1rem;
            flex-shrink: 0;
        }
        
        .pagination-info {
            font-size: 0.875rem;
            color: #6b7280;
            font-weight: 400;
        }
        
        .pagination-info .font-medium {
            font-weight: 600;
            color: #1f2937;
        }
        
        /* Laravel Default Pagination Styles (Bootstrap-style) */
        .pagination {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .pagination li {
            display: inline-flex;
        }
        
        .pagination .page-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 2.5rem;
            height: 2.5rem;
            padding: 0 0.75rem;
            font-size: 0.875rem;
            font-weight: 500;
            color: #4b5563;
            background-color: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 0.5rem;
            transition: all 0.2s ease-in-out;
            text-decoration: none;
            cursor: pointer;
            user-select: none;
        }
        
        .pagination .page-link:hover:not(.disabled) {
            background-color: #f9fafb;
            border-color: #d1d5db;
            color: #1f2937;
            transform: translateY(-1px);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }
        
        .pagination .page-link:active:not(.disabled) {
            transform: translateY(0);
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
        }
        
        .pagination .page-item.active .page-link {
            background-color: #2563eb;
            border-color: #2563eb;
            color: #ffffff;
            font-weight: 600;
            box-shadow: 0 2px 4px rgba(37, 99, 235, 0.2);
        }
        
        .pagination .page-item.active .page-link:hover {
            background-color: #1d4ed8;
            border-color: #1d4ed8;
        }
        
        .pagination .page-item.disabled .page-link {
            opacity: 0.4;
            cursor: not-allowed;
            pointer-events: none;
            background-color: #f9fafb;
        }
        
        .pagination .page-link svg {
            width: 1rem;
            height: 1rem;
            flex-shrink: 0;
        }
        
        /* Flexbox gap support for older browsers */
        @supports not (gap: 0.5rem) {
            .pagination-wrapper nav,
            .pagination {
                margin: -0.25rem;
            }
            .pagination-wrapper nav > *,
            .pagination > * {
                margin: 0.25rem;
            }
        }
    </style>

    @stack('head')
</head>
<body class="bg-gray-50 font-sans text-gray-800 custom-scrollbar">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside class="w-64 bg-blue-900 flex flex-col">
            <!-- Logo Section -->
            <div class="flex flex-col items-center justify-center px-0.5 py-0.5 bg-blue-900 border-b border-blue-800">
                <div class="w-44 h-44 flex items-center justify-center mb-0.5">
                    <img src="{{ asset('jcslogo.png') }}" alt="Jeannel's Convenience Store Logo" class="w-full h-full object-contain">
                </div>
                <div class="text-center space-y-1">
                    <p class="text-white text-sm font-semibold leading-tight">Jeannel's Convenience Store</p>
                    <p class="text-xs text-blue-200">Inventory Management Suite</p>
                </div>
            </div>

            <!-- Navigation Menu -->
            <nav class="flex-1 px-4 py-4 space-y-2 overflow-y-auto">
                <a href="{{ route('dashboard') }}" class="relative flex items-center space-x-3 px-4 py-3 rounded-lg {{ Request::routeIs('dashboard') ? 'bg-blue-700 text-white' : 'text-white hover:bg-blue-800' }}">
                    @if(Request::routeIs('dashboard'))
                        <div class="absolute left-0 top-0 bottom-0 w-1 bg-blue-300 rounded-r"></div>
                    @endif
                    <svg class="w-5 h-5 {{ Request::routeIs('dashboard') ? 'text-blue-300' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    <span class="font-medium">Dashboard</span>
                </a>

                <button type="button" onclick="window.openInventoryPopup && window.openInventoryPopup()" class="w-full flex items-center space-x-3 px-4 py-3 rounded-lg text-white hover:bg-blue-800">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                    <span class="font-medium">Inventory</span>
                </button>

                <button type="button" onclick="openInventoryAndAddNew()" class="w-full flex items-center space-x-3 px-4 py-3 rounded-lg bg-green-600 hover:bg-green-700 text-white transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    <span class="font-medium">Add New Product</span>
                </button>

                <button type="button" onclick="window.openUsersPopup && window.openUsersPopup()" class="w-full flex items-center space-x-3 px-4 py-3 rounded-lg text-white hover:bg-blue-800">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                    <span class="font-medium">Users</span>
                </button>

                <button type="button" onclick="openReportsPopup()" class="w-full flex items-center space-x-3 px-4 py-3 rounded-lg text-white hover:bg-blue-800">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                    <span class="font-medium">Reports</span>
                </button>

                <button type="button" onclick="window.openStocksPopup && window.openStocksPopup()" class="w-full flex items-center space-x-3 px-4 py-3 rounded-lg text-white hover:bg-blue-800">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h18M3 7h18M3 11h18M3 15h18M3 19h18"/>
                    </svg>
                    <span class="font-medium">Stocks</span>
                </button>

                <button type="button" onclick="window.openLogsPopup && window.openLogsPopup()" class="w-full flex items-center space-x-3 px-4 py-3 rounded-lg text-white hover:bg-blue-800">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span class="font-medium">Logs</span>
                </button>

                <button type="button" onclick="window.openItemsLogsPopup && window.openItemsLogsPopup()" class="w-full flex items-center space-x-3 px-4 py-3 rounded-lg text-white hover:bg-blue-800">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7h18M3 12h18M3 17h18"/>
                    </svg>
                    <span class="font-medium">Items Logs</span>
                </button>

                <form method="POST" action="{{ route('logout') }}" class="w-full">
                    @csrf
                    <button type="submit" class="w-full flex items-center space-x-3 px-4 py-3 rounded-lg text-white hover:bg-blue-800 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        <span class="font-medium">Logout</span>
                    </button>
                </form>
            </nav>

            <!-- Quick Stats Card -->
            <div class="p-4">
                <div class="bg-white rounded-lg p-4 shadow-sm">
                    <h3 class="text-sm font-bold text-gray-800 mb-3">Quick Stats</h3>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Total Items:</span>
                            <span class="font-semibold text-orange-600">{{ $totalItems ?? 0 }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Low Stock:</span>
                            <span class="font-semibold text-orange-600">{{ $lowStockCount ?? 0 }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Expiring Soon:</span>
                            <span class="font-semibold text-orange-600">{{ $expiringSoonCount ?? 0 }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col overflow-hidden">
            @yield('content')
        </div>
    </div>

    @include('inventory-popup')
    @include('reports-popup')
    @include('stocks-popup')
    @include('users-popup')
    @include('logs-popup')
    @include('items-logs-popup')

    @stack('scripts')

    <script>
        // Function to open inventory popup and then open add new item modal
        function openInventoryAndAddNew() {
            // First, open the inventory popup if the function exists
            if (typeof window.openInventoryPopup === 'function') {
                window.openInventoryPopup();
                // Wait a bit for the popup to open and DOM to be ready, then open the add item modal
                setTimeout(function() {
                    openAddItemModal();
                }, 800);
            } else {
                // If inventory popup function doesn't exist, try to open modal directly
                openAddItemModal();
            }
        }
        
        // Helper function to open the add item modal
        function openAddItemModal() {
            const itemModal = document.getElementById('itemModal');
            if (itemModal) {
                itemModal.classList.remove('hidden');
                itemModal.classList.add('popup-enter');
                const itemModalTitle = document.getElementById('itemModalTitle');
                if (itemModalTitle) itemModalTitle.textContent = 'Add New Item';
                const itemForm = document.getElementById('itemForm');
                if (itemForm) itemForm.reset();
                const itemIdEl = document.getElementById('itemId');
                if (itemIdEl) itemIdEl.value = '';
            } else {
                // If modal doesn't exist, show alert
                alert('Inventory management is not available. Please ensure the inventory popup is loaded.');
            }
        }
        
        // Make functions globally available
        window.openInventoryAndAddNew = openInventoryAndAddNew;
        window.openAddItemModal = openAddItemModal;
    </script>
</body>
</html>



