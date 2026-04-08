<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Settings - Jeanel's Store</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 font-sans text-gray-800">
    <div class="flex h-screen">
        <div class="w-72 bg-white shadow-lg">
            <div class="flex items-center justify-center h-20 bg-gray-800">
                <h1 class="text-white text-xl font-bold">Jeanel's Store</h1>
            </div>
            <nav class="mt-8 px-6 space-y-2">
                <a href="{{ route('dashboard') }}" class="block px-4 py-3 hover:bg-gray-50 rounded-lg">Dashboard</a>
                <a href="{{ route('inventory.index') }}" class="block px-4 py-3 hover:bg-gray-50 rounded-lg">Inventory</a>
                <a href="{{ route('users.index') }}" class="block px-4 py-3 hover:bg-gray-50 rounded-lg">Users</a>
                <a href="{{ route('reports.index') }}" class="block px-4 py-3 hover:bg-gray-50 rounded-lg">Reports</a>
                <a href="{{ route('settings.index') }}" class="block px-4 py-3 bg-blue-50 border-l-4 border-blue-600 rounded-r-lg font-semibold text-blue-700">Settings</a>
            </nav>
        </div>
        <div class="flex-1 overflow-hidden">
            <header class="bg-white shadow-sm border-b border-gray-200">
                <div class="px-8 py-6 flex items-center justify-between">
                    <h2 class="text-2xl font-bold text-gray-800">Settings</h2>
                </div>
            </header>
            <main class="p-8">
                <div class="bg-white border border-gray-200 rounded-lg p-8">
                    <p class="text-gray-600">This is a placeholder for the Settings page.</p>
                </div>
            </main>
        </div>
    </div>
</body>
</html>


