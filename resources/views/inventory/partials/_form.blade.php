<form action="{{ route('inventory.store') }}" method="POST">
    @csrf

    <div class="space-y-6">

        {{-- Item Name + Barcode --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            {{-- Item Name --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Item Name *</label>
                <input 
                    type="text" 
                    id="itemName" 
                    name="name" 
                    required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
            </div>

            {{-- Barcode --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Barcode *</label>
                <input 
                    type="text" 
                    id="itemBarcode" 
                    name="barcode" 
                    required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="Scan or type barcode"
                >

                <div id="itemBarcodeStatus" class="mt-2 text-xs space-y-1 hidden">
                    <div id="itemBarcodeAvailable"
                         class="rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2 text-emerald-700 hidden">
                        Barcode is available. A brand new item will be created.
                    </div>
                </div>

            </div>
        </div>

        {{-- Category --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Category *</label>
                <select 
                    id="itemCategory" 
                    name="category" 
                    required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
                    <option value="">Select Category</option>
                </select>
            </div>
        </div>

        {{-- Cost Price + Selling Price --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            {{-- Cost Price --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Cost Price (₱) *</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500">₱</span>
                    <input 
                        type="number" 
                        id="itemCostPrice" 
                        name="cost_price" 
                        required 
                        min="0" 
                        step="0.01"
                        class="w-full pl-8 pr-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="0.00"
                    >
                </div>
            </div>

            {{-- Selling Price --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Selling Price (₱) *</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500">₱</span>
                    <input 
                        type="number" 
                        id="itemSellingPrice" 
                        name="selling_price" 
                        required 
                        min="0" 
                        step="0.01"
                        class="w-full pl-8 pr-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="0.00"
                    >
                </div>
            </div>

        </div>

        {{-- Stock + Expiration Date --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            {{-- Current Stock --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Current Stock *</label>
                <input 
                    type="number" 
                    id="itemCurrentStock" 
                    name="current_stock" 
                    required 
                    min="0"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="0"
                >
            </div>

            {{-- Expiration --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Expiration Date *</label>
                <input 
                    type="date" 
                    id="itemExpirationDate" 
                    name="expiration_date" 
                    required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
            </div>

        </div>

        {{-- Buttons --}}
        <div class="flex justify-end space-x-3 pt-4 border-t border-gray-200">

            <button 
                type="button" 
                id="cancelItemBtn"
                class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors"
            >
                Cancel
            </button>

            <button 
                type="submit"
                class="px-4 py-2 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition-colors"
            >
                Save Item
            </button>

        </div>
    </div>

</form>
