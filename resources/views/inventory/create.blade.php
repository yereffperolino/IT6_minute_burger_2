<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('inventory.index') }}" class="text-gray-400 hover:text-gray-600 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <h2 class="font-black text-xl text-gray-800 uppercase italic">
                Add <span class="text-red-600">New Product</span>
            </h2>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 bg-red-600 flex items-center gap-3">
                <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-black text-white uppercase text-sm tracking-wider">Product Information</h3>
                    <p class="text-red-200 text-xs">Fill in the details below to add a new product</p>
                </div>
            </div>

            <form action="{{ route('inventory.store') }}" method="POST" class="p-6 space-y-5">
                @csrf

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
                    <input type="text" name="product_name" value="{{ old('product_name') }}"
                           class="w-full rounded-xl border-gray-300 focus:ring-red-600 focus:border-red-600 shadow-sm font-bold text-gray-800 placeholder:text-gray-300"
                           placeholder="e.g. Burger Patty Regular"
                           required>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-black text-gray-600 uppercase tracking-wider mb-1.5">
                            Unit Cost (₱) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" step="0.01" min="0" name="unit_cost" value="{{ old('unit_cost') }}"
                               class="w-full rounded-xl border-gray-300 focus:ring-red-600 focus:border-red-600 shadow-sm font-bold"
                               placeholder="0.00"
                               required>
                    </div>
                    <div>
                        <label class="block text-xs font-black text-gray-600 uppercase tracking-wider mb-1.5">
                            Low Stock Threshold <span class="text-red-500">*</span>
                        </label>
                        <input type="number" min="0" name="stock_status" value="{{ old('stock_status', 10) }}"
                               class="w-full rounded-xl border-gray-300 focus:ring-red-600 focus:border-red-600 shadow-sm font-bold"
                               required>
                        <p class="text-[10px] text-gray-400 mt-1">Alert when stock falls below this number</p>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-black text-gray-600 uppercase tracking-wider mb-1.5">
                            Initial Quantity
                        </label>
                        <input type="number" min="0" name="current_quantity" value="{{ old('current_quantity', 0) }}"
                               class="w-full rounded-xl border-gray-300 focus:ring-red-600 focus:border-red-600 shadow-sm font-bold">
                    </div>
                    <div>
                        <label class="block text-xs font-black text-gray-600 uppercase tracking-wider mb-1.5">
                            Expiration Date
                        </label>
                        <input type="date" name="expiration_date" value="{{ old('expiration_date') }}"
                               class="w-full rounded-xl border-gray-300 focus:ring-red-600 focus:border-red-600 shadow-sm font-bold">
                    </div>
                </div>

                <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                    <a href="{{ route('inventory.index') }}"
                       class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-black rounded-xl text-sm uppercase tracking-wider transition">
                        Cancel
                    </a>
                    <button type="submit"
                            class="px-6 py-2.5 bg-red-600 hover:bg-red-700 text-white font-black rounded-xl text-sm uppercase tracking-wider shadow-md transition-all duration-200 active:scale-95">
                        Save Product
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
