@php($title = "Stocks Recommendations - Jeanel's Store")
@php($page = 'Stocks')
@extends('layouts.app')

@section('content')
    <div class="flex-1 overflow-y-auto bg-gray-50 p-6">
        <div class="max-w-5xl mx-auto space-y-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Stocks & Reorder Suggestions</h1>
                    <p class="text-sm text-gray-500">Access the same AI-assisted recommendations that power the dashboard popup.</p>
                </div>
                <div class="flex flex-col sm:flex-row sm:items-center gap-2">
                    <button id="openStocksPopupBtn" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors flex items-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7h18M3 12h18M3 17h18"/>
                        </svg>
                        <span class="font-medium">Open Stocks Popup</span>
                    </button>
                    <button id="refreshStocksShortcut" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-200 transition-colors">
                        Refresh Recommendations
                    </button>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 space-y-4">
                <h2 class="text-lg font-semibold text-gray-900">How this page works</h2>
                <p class="text-sm text-gray-600">
                    This route gives you a bookmarkable destination for the Stocks popup. Use it whenever you need a dedicated tab or when the dashboard shortcut is unavailable.
                </p>
                <ul class="list-disc pl-6 text-sm text-gray-600 space-y-2">
                    <li>The blue button launches the same popup used on the dashboard sidebar.</li>
                    <li>The gray button refreshes recommendations inside the popup without closing it.</li>
                    <li>If popups are blocked, you can still reach the data through this URL and reload the page.</li>
                </ul>
                <p class="text-sm text-gray-500">
                    Need quick access from the dashboard? The sidebar link now points here, so opening this page will always work even if JavaScript fails to load.
                </p>
            </div>
        </div>
    </div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const openBtn = document.getElementById('openStocksPopupBtn');
    const refreshBtn = document.getElementById('refreshStocksShortcut');

    function openStocksModal(auto = false) {
        if (typeof window.openStocksPopup === 'function') {
            window.openStocksPopup();
        } else if (!auto) {
            alert('Stocks popup is not available. Make sure the dashboard scripts are loaded.');
        } else {
            console.warn('Stocks popup function not found.');
        }
    }

    openBtn?.addEventListener('click', function(event) {
        event.preventDefault();
        openStocksModal();
    });

    refreshBtn?.addEventListener('click', function() {
        if (typeof window.loadStocksRecommendations === 'function') {
            window.loadStocksRecommendations();
        } else {
            openStocksModal();
        }
    });

    // Automatically open the popup shortly after the page loads for convenience
    setTimeout(() => openStocksModal(true), 300);
});
</script>
@endpush
@endsection

