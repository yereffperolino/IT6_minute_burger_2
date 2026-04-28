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
        <div class="flex items-center gap-3">
            <a href="<?php echo e(route('inventory.index')); ?>" class="text-gray-400 hover:text-gray-600 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <h2 class="font-black text-xl text-gray-800 uppercase italic">
                Product <span class="text-red-600">Details</span>
            </h2>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="max-w-3xl mx-auto space-y-4">

        
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="bg-gradient-to-r from-red-600 to-red-700 px-6 py-6 text-white">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-red-200 text-[10px] font-black uppercase tracking-widest mb-1">Product ID #<?php echo e($product->id); ?></p>
                        <h3 class="text-2xl font-black italic uppercase tracking-tight"><?php echo e($product->product_name); ?></h3>
                    </div>
                    <?php if($product->current_quantity <= $product->stock_status): ?>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white/20 text-white text-[10px] font-black rounded-full uppercase border border-white/30">
                            <span class="w-1.5 h-1.5 bg-yellow-400 rounded-full animate-pulse"></span>
                            Low Stock
                        </span>
                    <?php else: ?>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white/20 text-white text-[10px] font-black rounded-full uppercase border border-white/30">
                            <span class="w-1.5 h-1.5 bg-green-400 rounded-full"></span>
                            Stock OK
                        </span>
                    <?php endif; ?>
                </div>
            </div>

            
            <div class="grid grid-cols-2 md:grid-cols-4 divide-x divide-y md:divide-y-0 divide-gray-100">
                <div class="p-5 text-center">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Current Stock</p>
                    <p class="text-3xl font-black <?php echo e($product->current_quantity <= $product->stock_status ? 'text-red-600' : 'text-gray-900'); ?>">
                        <?php echo e($product->current_quantity); ?>

                    </p>
                    <p class="text-[10px] text-gray-400 mt-1">units</p>
                </div>
                <div class="p-5 text-center">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Threshold</p>
                    <p class="text-3xl font-black text-yellow-500"><?php echo e($product->stock_status); ?></p>
                    <p class="text-[10px] text-gray-400 mt-1">min. units</p>
                </div>
                <div class="p-5 text-center">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Unit Cost</p>
                    <p class="text-2xl font-black text-gray-900">₱<?php echo e(number_format($product->unit_cost, 2)); ?></p>
                    <p class="text-[10px] text-gray-400 mt-1">per unit</p>
                </div>
                <div class="p-5 text-center">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Total Value</p>
                    <p class="text-2xl font-black text-green-600">₱<?php echo e(number_format($product->current_quantity * $product->unit_cost, 2)); ?></p>
                    <p class="text-[10px] text-gray-400 mt-1">in stock</p>
                </div>
            </div>
        </div>

        
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h4 class="font-black text-gray-700 uppercase text-xs tracking-widest mb-4">Additional Information</h4>
            <div class="grid grid-cols-2 gap-4">
                <div class="p-4 bg-gray-50 rounded-xl">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Expiration Date</p>
                    <p class="font-bold text-gray-800">
                        <?php echo e($product->expiration_date ? $product->expiration_date->format('F d, Y') : 'Not set'); ?>

                    </p>
                </div>
                <div class="p-4 bg-gray-50 rounded-xl">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Date Added</p>
                    <p class="font-bold text-gray-800"><?php echo e($product->created_at ? $product->created_at->format('F d, Y') : 'N/A'); ?></p>
                </div>
            </div>
        </div>

        
        <div class="flex items-center justify-between">
            <a href="<?php echo e(route('inventory.index')); ?>"
               class="px-5 py-2.5 bg-white hover:bg-gray-50 text-gray-600 font-black rounded-xl text-sm uppercase tracking-wider shadow-sm border border-gray-200 transition">
                ← Back to List
            </a>
            <div class="flex gap-3">
                <a href="<?php echo e(route('inventory.edit', $product)); ?>"
                   class="px-5 py-2.5 bg-yellow-400 hover:bg-yellow-500 text-red-900 font-black rounded-xl text-sm uppercase tracking-wider shadow-md transition-all duration-200 active:scale-95">
                    Edit Product
                </a>
                <form action="<?php echo e(route('inventory.destroy', $product)); ?>" method="POST"
                      onsubmit="return confirm('Permanently delete this product?')">
                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                    <button type="submit"
                            class="px-5 py-2.5 bg-gray-800 hover:bg-gray-900 text-white font-black rounded-xl text-sm uppercase tracking-wider shadow-md transition-all duration-200 active:scale-95">
                        Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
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
<?php /**PATH C:\Laravel\it6minuteBurger\resources\views/inventory/show.blade.php ENDPATH**/ ?>