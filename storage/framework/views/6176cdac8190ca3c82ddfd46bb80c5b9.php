<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('header', null, []); ?> 
        <h2 class="font-black text-xl text-gray-800 uppercase italic leading-tight">
            Inventory <span class="text-red-600">Dashboard</span>
        </h2>
     <?php $__env->endSlot(); ?>

    
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

        <div class="bg-white rounded-2xl p-5 shadow-sm border-b-4 border-red-600 hover:-translate-y-1 transition-transform duration-200">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Total Products</p>
                    <p class="text-3xl font-black text-gray-900"><?php echo e($totalProducts); ?></p>
                </div>
                <div class="w-10 h-10 bg-red-100 rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
            </div>
            <p class="text-xs text-gray-400 font-medium mt-2">Items in masterlist</p>
        </div>

        <div class="bg-white rounded-2xl p-5 shadow-sm border-b-4 border-yellow-400 hover:-translate-y-1 transition-transform duration-200">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Low Stock</p>
                    <p class="text-3xl font-black <?php echo e($lowStockCount > 0 ? 'text-red-600' : 'text-gray-900'); ?>"><?php echo e($lowStockCount); ?></p>
                </div>
                <div class="w-10 h-10 bg-yellow-100 rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 2.502-3V5c0-1.333-.962-3-2.502-3H5.062C3.522 2 2.56 3.667 2.56 5v14c0 1.333.962 3 2.502 3z"/>
                    </svg>
                </div>
            </div>
            <p class="text-xs text-gray-400 font-medium mt-2">Below min level</p>
        </div>

        <div class="bg-white rounded-2xl p-5 shadow-sm border-b-4 border-green-500 hover:-translate-y-1 transition-transform duration-200">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Inventory Value</p>
                    <p class="text-2xl font-black text-gray-900">₱<?php echo e(number_format($totalValue, 0)); ?></p>
                </div>
                <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
            <p class="text-xs text-gray-400 font-medium mt-2">Remaining batch value</p>
        </div>

        <div class="bg-white rounded-2xl p-5 shadow-sm border-b-4 border-gray-400 hover:-translate-y-1 transition-transform duration-200">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Wastage Today</p>
                    <p class="text-3xl font-black text-gray-900"><?php echo e($wastageToday); ?></p>
                </div>
                <div class="w-10 h-10 bg-gray-100 rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                </div>
            </div>
            <p class="text-xs text-gray-400 font-medium mt-2">Units removed today</p>
        </div>
    </div>

    
    <div class="flex flex-wrap gap-3 mb-6">
        <a href="<?php echo e(route('delivery.create')); ?>"
           class="inline-flex items-center gap-2 px-5 py-2.5 bg-red-600 hover:bg-red-700 text-white font-black rounded-xl text-sm uppercase tracking-wider shadow-md transition-all duration-200 active:scale-95">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Record Stock In
        </a>
        <a href="<?php echo e(route('stockout.create')); ?>"
           class="inline-flex items-center gap-2 px-5 py-2.5 bg-yellow-400 hover:bg-yellow-500 text-red-900 font-black rounded-xl text-sm uppercase tracking-wider shadow-md transition-all duration-200 active:scale-95">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
            </svg>
            Record Wastage
        </a>
        <a href="<?php echo e(route('inventory.create')); ?>"
           class="inline-flex items-center gap-2 px-5 py-2.5 bg-white hover:bg-gray-50 text-gray-700 font-black rounded-xl text-sm uppercase tracking-wider shadow-md border border-gray-200 transition-all duration-200 active:scale-95">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Add Product
        </a>
    </div>

    
    
    <?php if($expirationAlerts->isNotEmpty()): ?>
    <div class="mb-6 bg-white rounded-2xl shadow-sm border border-orange-200 overflow-hidden">
        <div class="px-6 py-4 bg-orange-50 border-b border-orange-200 flex items-center gap-2">
            <svg class="w-5 h-5 text-orange-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <h3 class="font-black text-orange-800 text-sm uppercase tracking-wider">
                Expiration Alerts — <?php echo e($expirationAlerts->count()); ?> batch<?php echo e($expirationAlerts->count() != 1 ? 'es' : ''); ?>

            </h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead>
                    <tr class="bg-orange-50 border-b border-orange-100">
                        <th class="px-5 py-3 text-left text-[10px] font-black text-orange-700 uppercase tracking-widest">Product</th>
                        <th class="px-5 py-3 text-center text-[10px] font-black text-orange-700 uppercase tracking-widest">Expiry Date</th>
                        <th class="px-5 py-3 text-center text-[10px] font-black text-orange-700 uppercase tracking-widest">Days Left</th>
                        <th class="px-5 py-3 text-center text-[10px] font-black text-orange-700 uppercase tracking-widest">Remaining Stock</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-orange-50">
                    <?php $__currentLoopData = $expirationAlerts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $alert): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="hover:bg-orange-50 transition-colors">
                        <td class="px-5 py-3 font-black text-sm text-gray-900 uppercase">
                            <?php echo e($alert->Product_Name ?? '—'); ?>

                        </td>
                        <td class="px-5 py-3 text-center">
                            <?php $expiry = \Carbon\Carbon::parse($alert->Expiration_Date); ?>
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-black uppercase border
                                <?php echo e($expiry->isPast() ? 'bg-red-100 text-red-700 border-red-200' : 'bg-orange-100 text-orange-700 border-orange-200'); ?>">
                                <?php echo e($expiry->format('M d, Y')); ?>

                            </span>
                        </td>
                        <td class="px-5 py-3 text-center font-black text-sm
                            <?php echo e(($alert->Days_Left ?? 1) < 0 ? 'text-red-600' : 'text-orange-600'); ?>">
                            <?php echo e(isset($alert->Days_Left)
                                ? ($alert->Days_Left < 0 ? 'Expired' : $alert->Days_Left . 'd left')
                                : '—'); ?>

                        </td>
                        <td class="px-5 py-3 text-center font-black text-sm text-gray-800">
                            <?php echo e($alert->Remaining_Stock ?? '—'); ?>

                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>

    
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-6">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <h3 class="font-black text-gray-800 uppercase text-sm tracking-wider">Current Inventory</h3>
            <a href="<?php echo e(route('inventory.index')); ?>" class="text-xs font-black text-red-600 hover:text-red-700 uppercase tracking-wider transition">
                View All →
            </a>
        </div>

        <?php if($lowStockCount > 0): ?>
            <div class="mx-6 mt-4 flex items-center gap-2 p-3 bg-red-50 border border-red-200 rounded-xl text-red-700 text-xs font-bold">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                ⚠ <?php echo e($lowStockCount); ?> product(s) are below the minimum stock level. Restock soon!
            </div>
        <?php endif; ?>

        <div class="overflow-x-auto mt-2">
            <table class="min-w-full">
                <thead>
                    <tr class="bg-gray-800 text-white">
                        <th class="px-6 py-3 text-left text-[10px] font-black uppercase tracking-widest">Product</th>
                        <th class="px-6 py-3 text-left text-[10px] font-black uppercase tracking-widest">Category</th>
                        <th class="px-6 py-3 text-center text-[10px] font-black uppercase tracking-widest">Total Stock</th>
                        <th class="px-6 py-3 text-center text-[10px] font-black uppercase tracking-widest">Min Level</th>
                        <th class="px-6 py-3 text-center text-[10px] font-black uppercase tracking-widest">Status</th>
                        <th class="px-6 py-3 text-right text-[10px] font-black uppercase tracking-widest">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-yellow-50 transition-colors duration-100">
                        <td class="px-6 py-3.5">
                            <span class="font-black text-sm text-gray-900 uppercase"><?php echo e($product->product_name); ?></span>
                            <?php if($product->unit_type): ?>
                                <span class="text-[10px] text-gray-400 font-medium ml-1">(<?php echo e($product->unit_type); ?>)</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-3.5 text-xs font-medium text-gray-500">
                            <?php echo e($product->category ?? '—'); ?>

                        </td>
                        <td class="px-6 py-3.5 text-center font-black text-lg
                            <?php echo e($product->total_quantity <= $product->min_stock_level ? 'text-red-600' : 'text-gray-800'); ?>">
                            <?php echo e($product->total_quantity); ?>

                        </td>
                        <td class="px-6 py-3.5 text-center text-sm font-bold text-gray-500">
                            <?php echo e($product->min_stock_level); ?>

                        </td>
                        <td class="px-6 py-3.5 text-center">
                            <?php if($product->total_quantity <= $product->min_stock_level): ?>
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-red-100 text-red-700 text-[10px] font-black rounded-full uppercase border border-red-200">
                                    <span class="w-1.5 h-1.5 bg-red-500 rounded-full animate-pulse"></span>
                                    Low Stock
                                </span>
                            <?php else: ?>
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-green-100 text-green-700 text-[10px] font-black rounded-full uppercase border border-green-200">
                                    <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span>
                                    Normal
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-3.5 text-right">
                            <a href="<?php echo e(route('inventory.show', $product)); ?>"
                               class="inline-flex items-center gap-1 px-3 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-black rounded-lg uppercase transition">
                                View
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center">
                            <p class="font-bold uppercase text-sm text-gray-400">No products in inventory</p>
                            <a href="<?php echo e(route('inventory.create')); ?>" class="text-red-600 font-black text-xs uppercase hover:underline">Add your first product →</a>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    
    
    <?php if($inventoryHistory->isNotEmpty()): ?>
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-6">
        <div class="px-6 py-4 border-b border-gray-100">
            <h3 class="font-black text-gray-800 uppercase text-sm tracking-wider">Recent Inventory History</h3>
            <p class="text-[10px] text-gray-400 mt-0.5">Latest 10 deliveries — view_inventory_history</p>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead>
                    <tr class="bg-gray-800 text-white">
                        <th class="px-5 py-3 text-left text-[10px] font-black uppercase tracking-widest">Product</th>
                        <th class="px-5 py-3 text-left text-[10px] font-black uppercase tracking-widest">Supplier</th>
                        <th class="px-5 py-3 text-center text-[10px] font-black uppercase tracking-widest">Qty Received</th>
                        <th class="px-5 py-3 text-center text-[10px] font-black uppercase tracking-widest">Remaining</th>
                        <th class="px-5 py-3 text-center text-[10px] font-black uppercase tracking-widest">Expiry</th>
                        <th class="px-5 py-3 text-center text-[10px] font-black uppercase tracking-widest">Delivery Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php $__currentLoopData = $inventoryHistory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-5 py-3 font-black text-sm text-gray-900 uppercase">
                            <?php echo e($row->Product_Name ?? '—'); ?>

                        </td>
                        <td class="px-5 py-3 text-xs font-medium text-gray-600">
                            <?php echo e($row->Supplier_Name ?? '—'); ?>

                        </td>
                        <td class="px-5 py-3 text-center font-bold text-sm text-gray-700">
                            <?php echo e($row->Quantity_Received ?? '—'); ?>

                        </td>
                        <td class="px-5 py-3 text-center font-black text-sm
                            <?php echo e(($row->Remaining_Stock ?? 0) == 0 ? 'text-gray-400' : 'text-gray-900'); ?>">
                            <?php echo e($row->Remaining_Stock ?? '—'); ?>

                        </td>
                        <td class="px-5 py-3 text-center text-xs font-bold text-gray-600">
                            <?php echo e($row->Expiration_Date ? \Carbon\Carbon::parse($row->Expiration_Date)->format('M d, Y') : '—'); ?>

                        </td>
                        <td class="px-5 py-3 text-center text-xs font-bold text-gray-600">
                            <?php echo e($row->Delivery_Date ? \Carbon\Carbon::parse($row->Delivery_Date)->format('M d, Y') : '—'); ?>

                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>

    
    
    <?php if($wastageHistory->isNotEmpty()): ?>
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100">
            <h3 class="font-black text-gray-800 uppercase text-sm tracking-wider">Today's Wastage</h3>
            <p class="text-[10px] text-gray-400 mt-0.5">view_wastage_tracking</p>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead>
                    <tr class="bg-gray-800 text-white">
                        <th class="px-5 py-3 text-left text-[10px] font-black uppercase tracking-widest">Product</th>
                        <th class="px-5 py-3 text-left text-[10px] font-black uppercase tracking-widest">Authorized By</th>
                        <th class="px-5 py-3 text-center text-[10px] font-black uppercase tracking-widest">Qty Removed</th>
                        <th class="px-5 py-3 text-center text-[10px] font-black uppercase tracking-widest">Reason</th>
                        <th class="px-5 py-3 text-center text-[10px] font-black uppercase tracking-widest">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php $__currentLoopData = $wastageHistory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-5 py-3 font-black text-sm text-gray-900 uppercase">
                            <?php echo e($row->Product_Name ?? '—'); ?>

                        </td>
                        <td class="px-5 py-3 text-xs font-medium text-gray-600">
                            <?php echo e($row->Authorized_By ?? '—'); ?>

                        </td>
                        <td class="px-5 py-3 text-center font-black text-sm text-red-600">
                            -<?php echo e($row->Quantity_Removed ?? 0); ?>

                        </td>
                        <td class="px-5 py-3 text-center">
                            <?php $reason = strtolower($row->Reason ?? ''); ?>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-black uppercase
                                <?php echo e($reason === 'expired' ? 'bg-orange-100 text-orange-700' :
                                   ($reason === 'damaged' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700')); ?>">
                                <?php echo e($row->Reason ?? '—'); ?>

                            </span>
                        </td>
                        <td class="px-5 py-3 text-center text-xs font-bold text-gray-600">
                            <?php echo e($row->Date_removed ? \Carbon\Carbon::parse($row->Date_removed)->format('M d, Y') : '—'); ?>

                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>

 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php /**PATH C:\Laravel\it6minuteBurger\resources\views/dashboard.blade.php ENDPATH**/ ?>