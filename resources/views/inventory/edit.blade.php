<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('inventory.index') }}" class="text-gray-400 hover:text-gray-600 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <h2 class="font-black text-xl text-gray-800 uppercase italic">
                Edit <span class="text-red-600">Product</span>
            </h2>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 bg-yellow-400 flex items-center gap-3">
                <div class="w-8 h-8 bg-black/10 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-red-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-black text-red-900 uppercase text-sm tracking-wider">Editing: {{ $product->product_name }}</h3>
                    <p class="text-red-800 text-xs font-medium">Product ID #{{ $product->id }}</p>
                </div>
            </div>

            <form action="{{ route('inventory.update', $product) }}" method="POST" class="p-6 space-y-5">
                @csrf @method('PUT')

                {{-- Validation Errors --}}
                @if($errors->any())
                    <div class="p-4 bg-red-50 border border-red-200 rounded-xl">
                        <p class="text-xs font-black text-red-700 uppercase mb-2">Please fix the following errors:</p>
                        <ul class="list-disc list-inside space-y-1">
                            @foreach($errors->all() as $error)
                                <li class="text-xs text-red-600 font-medium">{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div>
                    <label class="block text-xs font-black text-gray-600 uppercase tracking-wider mb-1.5">
                        Product Name <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="product_name" value="{{ old('product_name', $product->product_name) }}"
                           class="w-full rounded-xl border-gray-300 focus:ring-red-600 focus:border-red-600 shadow-sm font-bold text-gray-800"
                           required>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-black text-gray-600 uppercase tracking-wider mb-1.5">
                            Unit Cost (₱) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" step="0.01" min="0" name="unit_cost" value="{{ old('unit_cost', $product->unit_cost) }}"
                               class="w-full rounded-xl border-gray-300 focus:ring-red-600 focus:border-red-600 shadow-sm font-bold"
                               required>
                    </div>
                    <div>
                        <label class="block text-xs font-black text-gray-600 uppercase tracking-wider mb-1.5">
                            Low Stock Threshold <span class="text-red-500">*</span>
                        </label>
                        <input type="number" min="0" name="stock_status" value="{{ old('stock_status', $product->stock_status) }}"
                               class="w-full rounded-xl border-gray-300 focus:ring-red-600 focus:border-red-600 shadow-sm font-bold"
                               required>
                        <p class="text-[10px] text-gray-400 mt-1">Alert when stock falls below this number</p>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-black text-gray-600 uppercase tracking-wider mb-1.5">
                            Current Quantity <span class="text-red-500">*</span>
                        </label>
                        <input type="number" min="0" name="current_quantity" value="{{ old('current_quantity', $product->current_quantity) }}"
                               class="w-full rounded-xl border-gray-300 focus:ring-red-600 focus:border-red-600 shadow-sm font-bold"
                               required>
                    </div>
                    <div>
                        <label class="block text-xs font-black text-gray-600 uppercase tracking-wider mb-1.5">
                            Expiration Date
                        </label>
                        <input type="date" name="expiration_date"
                               value="{{ old('expiration_date', $product->expiration_date ? $product->expiration_date->format('Y-m-d') : '') }}"
                               class="w-full rounded-xl border-gray-300 focus:ring-red-600 focus:border-red-600 shadow-sm font-bold">
                    </div>
                </div>

                <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                    <a href="{{ route('inventory.show', $product) }}"
                       class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-black rounded-xl text-sm uppercase tracking-wider transition">
                        Cancel
                    </a>
                    <button type="submit"
                            class="px-6 py-2.5 bg-red-600 hover:bg-red-700 text-white font-black rounded-xl text-sm uppercase tracking-wider shadow-md transition-all duration-200 active:scale-95">
                        Update Product
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
