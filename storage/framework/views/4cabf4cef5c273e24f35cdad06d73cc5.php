<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Minute Burger | Staff Access</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="font-sans text-gray-900 antialiased min-h-screen bg-gradient-to-br from-red-600 via-red-700 to-red-900 flex flex-col items-center justify-center p-4">

    
    <div class="text-center mb-8">
        <a href="/" class="inline-block">
            <div class="flex items-center justify-center gap-3 mb-2">
                <div class="w-12 h-12 bg-yellow-400 rounded-2xl flex items-center justify-center shadow-xl">
                    <svg class="w-7 h-7 text-red-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
                <h1 class="text-4xl font-black italic tracking-tighter text-white drop-shadow-lg">MINUTE BURGER</h1>
            </div>
            <p class="text-yellow-300 font-bold text-xs uppercase tracking-[0.3em]">Inventory Management System</p>
        </a>
    </div>

    
    <div class="w-full max-w-md bg-white rounded-3xl shadow-2xl overflow-hidden">
        <div class="h-1.5 bg-gradient-to-r from-yellow-400 via-yellow-300 to-yellow-400"></div>
        <div class="p-8">
            <?php echo e($slot); ?>

        </div>
    </div>

    <p class="mt-6 text-red-200 font-bold text-xs uppercase tracking-widest">© <?php echo e(date('Y')); ?> Minute Burger · All Rights Reserved</p>
</body>
</html>
<?php /**PATH C:\Laravel\it6minuteBurger\resources\views\layouts\guest.blade.php ENDPATH**/ ?>