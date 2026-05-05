<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('inventory.index') }}" class="text-gray-400 hover:text-gray-600 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <h2 class="font-black text-xl text-gray-800 uppercase italic">
                Product <span class="text-red-600">Details</span>
            </h2>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto space-y-4">

        {{-- Header Card --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="bg-gradient-to-r from-red-600 to-red-700 px-6 py-6 text-white">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-red-200 text-[10px] font-black uppercase tracking-widest mb-1">Product ID #{{ $product->id }}</p>
                        <h3 class="text-2xl font-black italic uppercase tracking-tight">{{ $product->product_name }}</h3>
                    </div>
                    @if($product->is_low_stock)
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white/20 text-white text-[10px] font-black rounded-full uppercase border border-white/30">
                            <span class="w-1.5 h-1.5 bg-yellow-400 rounded-full animate-pulse"></span>
                            Low Stock
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white/20 text-white text-[10px] font-black rounded-full uppercase border border-white/30">
                            <span class="w-1.5 h-1.5 bg-green-400 rounded-full"></span>
                            Stock OK
                        </span>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-3 divide-x divide-gray-100">
                <div class="p-5 text-center">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Total Stock</p>
                    <p class="text-3xl font-black {{ $product->is_low_stock ? 'text-red-600' : 'text-gray-900' }}">
                        {{ $product->total_quantity }}
                    </p>
                    <p class="text-[10px] text-gray-400 mt-1">units across all batches</p>
                </div>
                <div class="p-5 text-center">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Min Level</p>
                    <p class="text-3xl font-black text-yellow-500">{{ $product->min_stock_level }}</p>
                    <p class="text-[10px] text-gray-400 mt-1">alert threshold</p>
                </div>
                <div class="p-5 text-center">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Active Batches</p>
                    <p class="text-3xl font-black text-blue-600">{{ $batches->count() }}</p>
                    <p class="text-[10px] text-gray-400 mt-1">with remaining stock</p>
                </div>
            </div>
        </div>

        {{-- Active Batches (FIFO order) --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h4 class="font-black text-gray-800 uppercase text-sm tracking-wider">Active Batches</h4>
                <span class="text-[10px] text-gray-400 font-bold uppercase">Sorted by earliest expiry (FIFO)</span>
            </div>
            @if($batches->isEmpty())
                <div class="p-8 text-center text-gray-400">
                    <p class="font-bold text-sm">No active batches. Record a delivery to add stock.</p>
                    <a href="{{ route('delivery.create') }}"
                       class="mt-3 inline-flex items-center gap-2 px-4 py-2 bg-red-600 text-white font-black rounded-xl text-xs uppercase shadow-md hover:bg-red-700 transition">
                        Record Stock In
                    </a>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-100">
                                <th class="px-5 py-3 text-left text-[10px] font-black text-gray-500 uppercase tracking-widest">FIFO</th>
                                <th class="px-5 py-3 text-left text-[10px] font-black text-gray-500 uppercase tracking-widest">Invoice</th>
                                <th class="px-5 py-3 text-left text-[10px] font-black text-gray-500 uppercase tracking-widest">Supplier</th>
                                <th class="px-5 py-3 text-center text-[10px] font-black text-gray-500 uppercase tracking-widest">Received</th>
                                <th class="px-5 py-3 text-center text-[10px] font-black text-gray-500 uppercase tracking-widest">Remaining</th>
                                <th class="px-5 py-3 text-center text-[10px] font-black text-gray-500 uppercase tracking-widest">Unit Cost</th>
                                <th class="px-5 py-3 text-center text-[10px] font-black text-gray-500 uppercase tracking-widest">Expiry Date</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach($batches as $i => $batch)
                            <tr class="{{ $i === 0 ? 'bg-red-50' : 'hover:bg-gray-50' }} transition-colors">
                                <td class="px-5 py-3">
                                    @if($i === 0)
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-red-600 text-white text-[9px] font-black rounded-full uppercase">
                                            Use First
                                        </span>
                                    @else
                                        <span class="text-xs text-gray-400 font-bold">#{{ $i + 1 }}</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3 text-xs font-bold text-gray-700">
                                    {{ $batch->deliveryHeader->invoice_number ?? '—' }}
                                </td>
                                <td class="px-5 py-3 text-xs font-medium text-gray-600">
                                    {{ $batch->deliveryHeader->supplier->name ?? '—' }}
                                </td>
                                <td class="px-5 py-3 text-center text-sm font-bold text-gray-700">
                                    {{ $batch->quantity_received }}
                                </td>
                                <td class="px-5 py-3 text-center font-black text-sm
                                    {{ $batch->remaining_stock < ($batch->quantity_received * 0.2) ? 'text-red-600' : 'text-gray-900' }}">
                                    {{ $batch->remaining_stock }}
                                </td>
                                <td class="px-5 py-3 text-center text-sm font-bold text-gray-600">
                                    ₱{{ number_format($batch->unit_cost, 2) }}
                                </td>
                                <td class="px-5 py-3 text-center">
                                    @if($batch->expiration_date)
                                        @if($batch->is_expired)
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-orange-100 text-orange-700 text-[10px] font-black rounded-full uppercase border border-orange-200">
                                                ⚠ {{ $batch->expiration_date->format('M d, Y') }}
                                            </span>
                                        @elseif($batch->expiration_date->diffInDays(now()) <= 7)
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-yellow-100 text-yellow-700 text-[10px] font-black rounded-full uppercase border border-yellow-200">
                                                {{ $batch->expiration_date->format('M d, Y') }}
                                            </span>
                                        @else
                                            <span class="text-xs font-bold text-gray-600">{{ $batch->expiration_date->format('M d, Y') }}</span>
                                        @endif
                                    @else
                                        <span class="text-xs text-gray-400">—</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        {{-- Recent Stock-Out History --}}
        @if($stockOuts->isNotEmpty())
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100">
                <h4 class="font-black text-gray-800 uppercase text-sm tracking-wider">Recent Stock-Out History</h4>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100">
                            <th class="px-5 py-3 text-left text-[10px] font-black text-gray-500 uppercase tracking-widest">Date</th>
                            <th class="px-5 py-3 text-left text-[10px] font-black text-gray-500 uppercase tracking-widest">Batch / Invoice</th>
                            <th class="px-5 py-3 text-center text-[10px] font-black text-gray-500 uppercase tracking-widest">Qty Removed</th>
                            <th class="px-5 py-3 text-center text-[10px] font-black text-gray-500 uppercase tracking-widest">Reason</th>
                            <th class="px-5 py-3 text-left text-[10px] font-black text-gray-500 uppercase tracking-widest">Staff</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($stockOuts as $so)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-5 py-3 text-xs font-bold text-gray-600">
                                {{ $so->created_at ? $so->created_at->format('M d, Y') : '—' }}
                            </td>
                            <td class="px-5 py-3 text-xs font-medium text-gray-600">
                                {{ $so->batch->deliveryHeader->invoice_number ?? '—' }}
                            </td>
                            <td class="px-5 py-3 text-center font-black text-sm text-red-600">
                                -{{ $so->quantity_removed }}
                            </td>
                            <td class="px-5 py-3 text-center">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-black uppercase
                                    {{ $so->reason === 'expired' ? 'bg-orange-100 text-orange-700' :
                                       ($so->reason === 'damaged' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">
                                    {{ $so->reason }}
                                </span>
                            </td>
                            <td class="px-5 py-3 text-xs font-medium text-gray-600">
                                {{ $so->staff->full_name ?? '—' }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        {{-- Actions --}}
        <div class="flex items-center justify-between">
            <a href="{{ route('inventory.index') }}"
               class="px-5 py-2.5 bg-white hover:bg-gray-50 text-gray-600 font-black rounded-xl text-sm uppercase tracking-wider shadow-sm border border-gray-200 transition">
                ← Back to List
            </a>
            <div class="flex gap-3">
                <a href="{{ route('inventory.edit', $product) }}"
                   class="px-5 py-2.5 bg-yellow-400 hover:bg-yellow-500 text-red-900 font-black rounded-xl text-sm uppercase tracking-wider shadow-md transition-all duration-200 active:scale-95">
                    Edit Product
                </a>
                <form action="{{ route('inventory.destroy', $product) }}" method="POST"
                      onsubmit="return confirm('Permanently delete this product?')">
                    @csrf @method('DELETE')
                    <button type="submit"
                            class="px-5 py-2.5 bg-gray-800 hover:bg-gray-900 text-white font-black rounded-xl text-sm uppercase tracking-wider shadow-md transition-all duration-200 active:scale-95">
                        Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
