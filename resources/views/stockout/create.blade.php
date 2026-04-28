<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('dashboard') }}" class="text-gray-400 hover:text-gray-600 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <h2 class="font-black text-xl text-gray-800 uppercase italic">
                Record <span class="text-red-600">Stock Out</span>
            </h2>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 bg-yellow-400 flex items-center gap-3">
                <div class="w-8 h-8 bg-black/10 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-red-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-black text-red-900 uppercase text-sm tracking-wider">Wastage / Stock Removal</h3>
                    <p class="text-red-800 text-xs font-medium">Record items removed from inventory</p>
                </div>
            </div>

            <form action="{{ route('stockout.store') }}" method="POST" class="p-6 space-y-5">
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

                {{-- Product Selection --}}
                <div>
                    <label class="block text-xs font-black text-gray-600 uppercase tracking-wider mb-1.5">
                        Select Product <span class="text-red-500">*</span>
                    </label>
                    <select name="product_id" id="product_select"
                            class="w-full rounded-xl border-gray-300 focus:ring-red-600 focus:border-red-600 shadow-sm font-bold"
                            required>
                        <option value="">— Choose a product —</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}"
                                    data-stock="{{ $product->current_quantity }}"
                                    {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                {{ $product->product_name }} — Stock: {{ $product->current_quantity }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Stock Info Banner --}}
                <div id="stock-info" class="hidden p-4 bg-gray-50 rounded-xl border border-gray-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Available Stock</p>
                            <p class="text-2xl font-black text-gray-900" id="available-stock">0</p>
                        </div>
                        <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    {{-- Quantity --}}
                    <div>
                        <label class="block text-xs font-black text-gray-600 uppercase tracking-wider mb-1.5">
                            Quantity to Remove <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="quantity_removed" id="qty_input"
                               min="1" value="{{ old('quantity_removed') }}"
                               class="w-full rounded-xl border-gray-300 focus:ring-red-600 focus:border-red-600 shadow-sm font-black text-lg"
                               placeholder="0"
                               required>
                    </div>

                    {{-- Reason --}}
                    <div>
                        <label class="block text-xs font-black text-gray-600 uppercase tracking-wider mb-1.5">
                            Reason <span class="text-red-500">*</span>
                        </label>
                        <select name="reason"
                                class="w-full rounded-xl border-gray-300 focus:ring-red-600 focus:border-red-600 shadow-sm font-bold"
                                required>
                            <option value="">— Select reason —</option>
                            <option value="expired" {{ old('reason') == 'expired' ? 'selected' : '' }}>🗓 Expired</option>
                            <option value="damaged" {{ old('reason') == 'damaged' ? 'selected' : '' }}>💥 Damaged</option>
                            <option value="spoiled" {{ old('reason') == 'spoiled' ? 'selected' : '' }}>🚫 Spoiled</option>
                        </select>
                    </div>
                </div>

                {{-- Warning if qty exceeds stock --}}
                <div id="qty-warning" class="hidden p-3 bg-red-50 border border-red-200 rounded-xl">
                    <p class="text-xs font-black text-red-700 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 2.502-3V5c0-1.333-.962-3-2.502-3H5.062C3.522 2 2.56 3.667 2.56 5v14c0 1.333.962 3 2.502 3z"/>
                        </svg>
                        Quantity exceeds available stock!
                    </p>
                </div>

                <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                    <a href="{{ route('dashboard') }}"
                       class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-black rounded-xl text-sm uppercase tracking-wider transition">
                        Cancel
                    </a>
                    <button type="submit" id="submit-btn"
                            class="px-8 py-2.5 bg-red-600 hover:bg-red-700 text-white font-black rounded-xl text-sm uppercase tracking-wider shadow-md transition-all duration-200 active:scale-95">
                        Process Stock Out
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const productSelect = document.getElementById('product_select');
        const stockInfo = document.getElementById('stock-info');
        const availableStock = document.getElementById('available-stock');
        const qtyInput = document.getElementById('qty_input');
        const qtyWarning = document.getElementById('qty-warning');

        productSelect.addEventListener('change', function () {
            const selected = this.options[this.selectedIndex];
            const stock = selected.getAttribute('data-stock');
            if (stock !== null && this.value) {
                availableStock.textContent = stock;
                stockInfo.classList.remove('hidden');
                checkQty();
            } else {
                stockInfo.classList.add('hidden');
            }
        });

        qtyInput.addEventListener('input', checkQty);

        function checkQty() {
            const stock = parseInt(availableStock.textContent) || 0;
            const qty = parseInt(qtyInput.value) || 0;
            if (qty > stock && stock > 0) {
                qtyWarning.classList.remove('hidden');
            } else {
                qtyWarning.classList.add('hidden');
            }
        }
    </script>
</x-app-layout>
