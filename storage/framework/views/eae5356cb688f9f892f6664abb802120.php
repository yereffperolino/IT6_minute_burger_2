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
            <a href="<?php echo e(route('dashboard')); ?>" class="text-gray-400 hover:text-gray-600 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <h2 class="font-black text-xl text-gray-800 uppercase italic">
                Record <span class="text-red-600">Stock Out</span>
            </h2>
        </div>
     <?php $__env->endSlot(); ?>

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
                    <p class="text-red-800 text-xs font-medium">FIFO — earliest expiry batch is pre-selected</p>
                </div>
            </div>

            <form action="<?php echo e(route('stockout.store')); ?>" method="POST" class="p-6 space-y-5">
                <?php echo csrf_field(); ?>

                <?php if($errors->any()): ?>
                    <div class="p-4 bg-red-50 border border-red-200 rounded-xl">
                        <p class="text-xs font-black text-red-700 uppercase mb-2">Please fix the following errors:</p>
                        <ul class="list-disc list-inside space-y-1">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li class="text-xs text-red-600 font-medium"><?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                <?php endif; ?>

                
                <div>
                    <label class="block text-xs font-black text-gray-600 uppercase tracking-wider mb-1.5">
                        Select Product <span class="text-red-500">*</span>
                    </label>
                    <select id="product_select" name="product_id"
                            class="w-full rounded-xl border-gray-300 focus:ring-red-600 focus:border-red-600 shadow-sm font-bold"
                            required>
                        <option value="">— Choose a product —</option>
                        <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($product->product_id); ?>"
                                    <?php echo e(old('product_id') == $product->product_id ? 'selected' : ''); ?>>
                                <?php echo e($product->product_name); ?>

                                <?php if($product->unit_type): ?> (<?php echo e($product->unit_type); ?>) <?php endif; ?>
                                — <?php echo e($product->total_quantity); ?> in stock
                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                
                <div id="batch-section" class="hidden">
                    <label class="block text-xs font-black text-gray-600 uppercase tracking-wider mb-1.5">
                        Batch <span class="text-red-500">*</span>
                        <span class="text-[9px] text-gray-400 normal-case font-medium ml-1">— earliest expiry shown first (FIFO)</span>
                    </label>

                    <div id="batch-loading" class="hidden py-3 text-center text-xs text-gray-400 font-bold animate-pulse">
                        Loading batches…
                    </div>

                    <div id="batch-cards" class="space-y-2"></div>
                    <input type="hidden" name="delivery_detail_id" id="delivery_detail_id" value="<?php echo e(old('delivery_detail_id')); ?>">
                </div>

                
                <div id="qty-section" class="hidden">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-black text-gray-600 uppercase tracking-wider mb-1.5">
                                Quantity to Remove <span class="text-red-500">*</span>
                            </label>
                            <input type="number" name="quantity_removed" id="qty_input"
                                   min="1" value="<?php echo e(old('quantity_removed')); ?>"
                                   class="w-full rounded-xl border-gray-300 focus:ring-red-600 focus:border-red-600 shadow-sm font-black text-lg"
                                   placeholder="0" required>
                            <p class="text-[10px] text-gray-400 mt-1">
                                Available in batch: <span id="batch-available" class="font-black text-gray-700">—</span>
                            </p>
                        </div>

                        
                        <div>
                            <label class="block text-xs font-black text-gray-600 uppercase tracking-wider mb-1.5">
                                Reason <span class="text-red-500">*</span>
                            </label>
                            <select name="reason"
                                    class="w-full rounded-xl border-gray-300 focus:ring-red-600 focus:border-red-600 shadow-sm font-bold"
                                    required>
                                <option value="">— Select reason —</option>
                                <option value="expired"  <?php echo e(old('reason') == 'expired'  ? 'selected' : ''); ?>>🗓 Expired</option>
                                <option value="damaged"  <?php echo e(old('reason') == 'damaged'  ? 'selected' : ''); ?>>💥 Damaged</option>
                                <option value="spoiled"  <?php echo e(old('reason') == 'spoiled'  ? 'selected' : ''); ?>>🚫 Spoiled</option>
                            </select>
                        </div>
                    </div>

                    
                    <div id="qty-warning" class="hidden mt-3 p-3 bg-red-50 border border-red-200 rounded-xl">
                        <p class="text-xs font-black text-red-700 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Quantity exceeds available stock in this batch!
                        </p>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                    <a href="<?php echo e(route('dashboard')); ?>"
                       class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-black rounded-xl text-sm uppercase tracking-wider transition">
                        Cancel
                    </a>
                    <button type="submit" id="submit-btn"
                            class="px-8 py-2.5 bg-red-600 hover:bg-red-700 text-white font-black rounded-xl text-sm uppercase tracking-wider shadow-md transition-all duration-200 active:scale-95 disabled:opacity-40 disabled:cursor-not-allowed"
                            disabled>
                        Process Stock Out
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const batchesUrl = '<?php echo e(url("/stockout/batches")); ?>';
        let selectedBatchStock = 0;

        document.getElementById('product_select').addEventListener('change', function () {
            const productId = this.value;
            const batchSection = document.getElementById('batch-section');
            const qtySection   = document.getElementById('qty-section');
            const submitBtn    = document.getElementById('submit-btn');

            if (!productId) {
                batchSection.classList.add('hidden');
                qtySection.classList.add('hidden');
                submitBtn.disabled = true;
                return;
            }

            batchSection.classList.remove('hidden');
            document.getElementById('batch-loading').classList.remove('hidden');
            document.getElementById('batch-cards').innerHTML = '';
            document.getElementById('delivery_detail_id').value = '';
            qtySection.classList.add('hidden');
            submitBtn.disabled = true;

            fetch(`${batchesUrl}/${productId}`)
                .then(r => r.json())
                .then(batches => {
                    document.getElementById('batch-loading').classList.add('hidden');
                    const container = document.getElementById('batch-cards');

                    if (!batches.length) {
                        container.innerHTML = '<p class="text-xs text-gray-400 font-bold italic p-3">No active batches found.</p>';
                        return;
                    }

                    batches.forEach((b, i) => {
                        const isExpired  = b.is_expired;
                        const expiryText = b.expiration_date
                            ? (isExpired ? `⚠ Expired: ${b.expiration_date}` : `Expires: ${b.expiration_date}`)
                            : 'No expiry date';

                        const card = document.createElement('label');
                        card.className = 'batch-card flex items-start gap-3 p-3 rounded-xl border-2 cursor-pointer transition ' +
                            (i === 0 ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-gray-50 hover:border-gray-300');
                        card.innerHTML = `
                            <input type="radio" name="_batch_radio" value="${b.id}" class="mt-1 accent-red-600" ${i === 0 ? 'checked' : ''}>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2 flex-wrap mb-1">
                                    ${i === 0 ? '<span class="text-[9px] font-black bg-red-600 text-white px-2 py-0.5 rounded-full uppercase">FIFO — Use First</span>' : ''}
                                    ${isExpired ? '<span class="text-[9px] font-black bg-orange-500 text-white px-2 py-0.5 rounded-full uppercase">Expired</span>' : ''}
                                </div>
                                <p class="text-xs font-black text-gray-700">Invoice: ${b.invoice} · ${b.delivery_date}</p>
                                <p class="text-xs font-medium text-gray-500">${expiryText}</p>
                            </div>
                            <div class="text-right flex-shrink-0">
                                <p class="text-lg font-black text-gray-900">${b.remaining_stock}</p>
                                <p class="text-[10px] text-gray-400 uppercase font-bold">remaining</p>
                            </div>`;

                        card.addEventListener('click', () => selectBatch(b));
                        container.appendChild(card);
                    });

                    // Auto-select first batch (FIFO)
                    selectBatch(batches[0]);
                })
                .catch(() => {
                    document.getElementById('batch-loading').classList.add('hidden');
                    document.getElementById('batch-cards').innerHTML =
                        '<p class="text-xs text-red-500 font-bold p-3">Failed to load batches. Please try again.</p>';
                });
        });

        function selectBatch(batch) {
            document.getElementById('delivery_detail_id').value = batch.id;
            selectedBatchStock = batch.remaining_stock;
            document.getElementById('batch-available').textContent = batch.remaining_stock;

            document.querySelectorAll('.batch-card').forEach(c => {
                const radio = c.querySelector('input[type=radio]');
                if (radio && radio.value == batch.id) {
                    c.classList.add('border-red-400', 'bg-red-50');
                    c.classList.remove('border-gray-200', 'bg-gray-50');
                    radio.checked = true;
                } else {
                    c.classList.remove('border-red-400', 'bg-red-50');
                    c.classList.add('border-gray-200', 'bg-gray-50');
                }
            });

            document.getElementById('qty-section').classList.remove('hidden');
            document.getElementById('submit-btn').disabled = false;
            checkQty();
        }

        document.getElementById('qty_input')?.addEventListener('input', checkQty);

        function checkQty() {
            const qty     = parseInt(document.getElementById('qty_input').value) || 0;
            const warning = document.getElementById('qty-warning');
            warning.classList.toggle('hidden', !(qty > selectedBatchStock && selectedBatchStock > 0));
        }
    </script>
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
<?php /**PATH C:\Laravel\it6minuteBurger\resources\views\stockout\create.blade.php ENDPATH**/ ?>