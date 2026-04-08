@php($title = 'Users - Jeanel\'s Store')
@php($page = 'Users')
@extends('layouts.app')

@section('content')
    <!-- Top Navigation Bar -->
    <header class="bg-white border-b border-gray-200 px-6 py-4 mb-6">
        <div class="flex items-center justify-between">
            <h2 class="text-2xl font-bold text-gray-800">Users Management</h2>
            <div class="flex items-center space-x-4">
                <a href="{{ route('inventory.create') }}" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors flex items-center space-x-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    <span class="font-medium">Add New Product</span>
                </a>
            </div>
        </div>
    </header>

    <div class="bg-white border border-gray-200 rounded-lg p-8">
        <p class="text-gray-600">This is a placeholder for the Users management page.</p>
    </div>

    @include('inventory-popup')
@endsection


