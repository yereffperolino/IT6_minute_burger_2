<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('dashboard') }}" class="text-gray-400 hover:text-gray-600 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <h2 class="font-black text-xl text-gray-800 uppercase italic">
                Record <span class="text-red-600">Stock In</span>
            </h2>
        </div>
    </x-slot>

    <div class="max-w-3xl mx-auto">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 bg-red-600 flex items-center gap-3">
                <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-black text-white uppercase text-sm tracking-wider">Delivery Entry Form</h3>
                    <p class="text-red-200 text-xs">Record incoming stock from supplier</p>
                </div>
            </div>

            <form action="{{ route('delivery.store') }}" method="POST" class="p-6 space-y-6">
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

                {{-- Section: Supplier Info --}}
                <div>
                    <h4 class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3 flex items-center gap-2">
                        <span class="w-5 h-5 bg-red-600 text-white rounded-full flex items-center justify-center text-[9px] font-black">1</span>
                        Supplier Information
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="md:col-span-3">
                            <label class="block text-xs font-black text-gray-600 uppercase tracking-wider mb-1.5">
                                Supplier Name <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="supplier_name" value="{{ old('supplier_name') }}"
                                   class="w-full rounded-xl border-gray-300 focus:ring-red-600 focus:border-red-600 shadow-sm font-bold"
                                   placeholder="e.g. MB Central Commissary"
                                   required>
                        </div>
                        <div>
                            <label class="block text-xs font-black text-gray-600 uppercase tracking-wider mb-1.5">Phone</label>
                            <input type="text" name="supplier_phone" value="{{ old('supplier_phone') }}"
                                   class="w-full rounded-xl border-gray-300 focus:ring-red-600 focus:border-red-600 shadow-sm font-bold"
                                   placeholder="09XX-XXX-XXXX">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs font-black text-gray-600 uppercase tracking-wider mb-1.5">Email</label>
                            <input type="email" name="supplier_email" value="{{ old('supplier_email') }}"
                                   class="w-full rounded-xl border-gray-300 focus:ring-red-600 focus:border-red-600 shadow-sm font-bold"
                                   placeholder="supplier@example.com">
                        </div>
                    </div>
                </div>

                <hr class="border-gray-100">

                {{-- Section: Delivery Details --}}
                <div>
                    <h4 class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3 flex items-center gap-2">
                        <span class="w-5 h-5 bg-red-600 text-white rounded-full flex items-center justify-center text-[9px] font-black">2</span>
                        Delivery Details
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-black text-gray-600 uppercase tracking-wider mb-1.5">
                                Invoice Number <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="invoice_number" value="{{ old('invoice_number') }}"
                                   class="w-full rounded-xl border-gray-300 focus:ring-red-600 focus:border-red-600 shadow-sm font-bold"
                                   placeholder="e.g. INV-2026-001"
                                   required>
                        </div>
                        <div>
                            <label class="block text-xs font-black text-gray-600 uppercase tracking-wider mb-1.5">
                                Delivery Date <span class="text-red-500">*</span>
                            </label>
                            <input type="date" name="delivery_date" value="{{ old('delivery_date', date('Y-m-d')) }}"
                                   class="w-full rounded-xl border-gray-300 focus:ring-red-600 focus:border-red-600 shadow-sm font-bold"
                                   required>
                        </div>
                    </div>
                </div>

                <hr class="border-gray-100">

                {{-- Section: Product --}}
                <div>
                    <h4 class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3 flex items-center gap-2">
                        <span class="w-5 h-5 bg-red-600 text-white rounded-full flex items-center justify-center text-[9px] font-black">3</span>
                        Product Received
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="md:col-span-3">
                            <label class="block text-xs font-black text-gray-600 uppercase tracking-wider mb-1.5">
                                Select Product <span class="text-red-500">*</span>
                            </label>
                            <select name="product_id" id="product_id"
                                    class="w-full rounded-xl border-gray-300 focus:ring-red-600 focus:border-red-600 shadow-sm font-bold"
                                    required>
                                <option value="">— Choose a product —</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}"
                                            data-cost="{{ $product->unit_cost }}"
                                            {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                        {{ $product->product_name }} (Current: {{ $product->current_quantity }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-black text-gray-600 uppercase tracking-wider mb-1.5">
                                Quantity Received <span class="text-red-500">*</span>
                            </label>
                            <input type="number" min="1" name="quantity_received" value="{{ old('quantity_received') }}"
                                   class="w-full rounded-xl border-gray-300 focus:ring-red-600 focus:border-red-600 shadow-sm font-black text-lg"
                                   placeholder="0"
                                   required>
                        </div>
                        <div>
                            <label class="block text-xs font-black text-gray-600 uppercase tracking-wider mb-1.5">
                                Unit Cost (₱) <span class="text-red-500">*</span>
                            </label>
                            <input type="number" step="0.01" min="0" name="unit_cost" id="unit_cost"
                                   value="{{ old('unit_cost') }}"
                                   class="w-full rounded-xl border-gray-300 focus:ring-red-600 focus:border-red-600 shadow-sm font-bold bg-gray-50"
                                   placeholder="Auto-filled"
                                   required>
                            <p class="text-[10px] text-gray-400 mt-1">Auto-filled from product, editable</p>
                        </div>
                        <div id="total-preview" class="p-4 bg-red-50 rounded-xl border border-red-100 flex flex-col justify-center">
                            <p class="text-[10px] font-black text-red-400 uppercase tracking-widest mb-1">Delivery Total</p>
                            <p class="text-xl font-black text-red-700" id="total-value">₱0.00</p>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                    <a href="{{ route('dashboard') }}"
                       class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-black rounded-xl text-sm uppercase tracking-wider transition">
                        Cancel
                    </a>
                    <button type="submit"
                            class="px-8 py-2.5 bg-red-600 hover:bg-red-700 text-white font-black rounded-xl text-sm uppercase tracking-wider shadow-md transition-all duration-200 active:scale-95">
                        Confirm Delivery
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const productSelect = document.getElementById('product_id');
        const unitCostInput = document.getElementById('unit_cost');
        const totalValue = document.getElementById('total-value');
        const qtyInput = document.querySelector('input[name="quantity_received"]');

        function updateTotal() {
            const qty = parseFloat(qtyInput.value) || 0;
            const cost = parseFloat(unitCostInput.value) || 0;
            totalValue.textContent = '₱' + (qty * cost).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }

        productSelect.addEventListener('change', function () {
            const selected = this.options[this.selectedIndex];
            const cost = selected.getAttribute('data-cost');
            if (cost) {
                unitCostInput.value = parseFloat(cost).toFixed(2);
                updateTotal();
            }
        });

        unitCostInput.addEventListener('input', updateTotal);
        qtyInput.addEventListener('input', updateTotal);
    </script>
</x-app-layout>
