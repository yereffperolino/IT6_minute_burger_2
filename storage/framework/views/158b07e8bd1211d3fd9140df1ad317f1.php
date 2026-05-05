<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Minute Burger Inventory</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="bg-yellow-400 flex items-center justify-center min-h-screen">
    <div class="max-w-md w-full bg-white p-10 rounded-3xl shadow-2xl text-center border-t-8 border-red-600">
        <div class="mb-6">
            <h1 class="text-4xl font-black text-red-600 italic tracking-tighter">MINUTE BURGER</h1>
            <p class="text-gray-500 font-bold uppercase tracking-widest text-sm">Stocks Management System</p>
        </div>
        
        <div class="space-y-4 mt-8">
            <?php if(auth()->guard()->check()): ?>
                <a href="<?php echo e(url('/dashboard')); ?>" class="block w-full py-4 bg-red-600 hover:bg-red-700 text-white font-black rounded-xl transition shadow-lg text-lg">ENTER SYSTEM</a>
            <?php else: ?>
                <a href="<?php echo e(route('login')); ?>" class="block w-full py-4 bg-red-600 hover:bg-red-700 text-white font-black rounded-xl transition shadow-lg text-lg uppercase">Staff Log In</a>
                <?php if(Route::has('register')): ?>
                    <a href="<?php echo e(route('register')); ?>" class="block w-full py-4 border-2 border-red-600 text-red-600 font-black rounded-xl hover:bg-red-50 transition uppercase">Register Account</a>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</body>
</html><?php /**PATH C:\Laravel\it6minuteBurger\resources\views\welcome.blade.php ENDPATH**/ ?>