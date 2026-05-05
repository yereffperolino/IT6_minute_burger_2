<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
        <title>Minute Burger | Inventory System</title>
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    </head>
    <body class="font-sans antialiased bg-gray-100">
        <div class="min-h-screen flex">

            
            <aside class="w-64 bg-[#1A1A1A] text-white flex-shrink-0 hidden lg:flex flex-col shadow-2xl">
                
                <div class="px-6 py-5 bg-red-600 flex items-center gap-3">
                    <div class="w-9 h-9 bg-yellow-400 rounded-lg flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-red-700" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 14H9V8h2v8zm4 0h-2V8h2v8z"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-lg font-black italic tracking-tighter leading-none">MINUTE BURGER</h1>
                        <p class="text-[10px] font-bold text-yellow-300 uppercase tracking-widest">Inventory System</p>
                    </div>
                </div>

                
                <nav class="flex-1 px-3 py-5 space-y-1 overflow-y-auto">
                    <p class="px-3 text-[9px] font-black text-gray-500 uppercase tracking-widest mb-2">Main Menu</p>

                    <a href="<?php echo e(route('dashboard')); ?>"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-bold text-sm transition-all duration-150
                              <?php echo e(request()->routeIs('dashboard') ? 'bg-red-600 text-white shadow-lg' : 'text-gray-300 hover:bg-white/10 hover:text-white'); ?>">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        Dashboard
                    </a>

                    <p class="px-3 text-[9px] font-black text-gray-500 uppercase tracking-widest mt-4 mb-2">Inventory</p>

                    <a href="<?php echo e(route('delivery.create')); ?>"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-bold text-sm transition-all duration-150
                              <?php echo e(request()->routeIs('delivery.*') ? 'bg-red-600 text-white shadow-lg' : 'text-gray-300 hover:bg-white/10 hover:text-white'); ?>">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Stock In
                    </a>

                    <a href="<?php echo e(route('stockout.create')); ?>"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-bold text-sm transition-all duration-150
                              <?php echo e(request()->routeIs('stockout.*') ? 'bg-red-600 text-white shadow-lg' : 'text-gray-300 hover:bg-white/10 hover:text-white'); ?>">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        Stock Out
                    </a>

                    <a href="<?php echo e(route('inventory.index')); ?>"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-bold text-sm transition-all duration-150
                              <?php echo e(request()->routeIs('inventory.*') ? 'bg-red-600 text-white shadow-lg' : 'text-gray-300 hover:bg-white/10 hover:text-white'); ?>">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                        Products
                    </a>

                    <a href="<?php echo e(route('suppliers.index')); ?>"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-bold text-sm transition-all duration-150
                              <?php echo e(request()->routeIs('suppliers.*') ? 'bg-red-600 text-white shadow-lg' : 'text-gray-300 hover:bg-white/10 hover:text-white'); ?>">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        Suppliers
                    </a>
                </nav>

                
                <div class="p-4 border-t border-white/10">
                    <a href="<?php echo e(route('profile.edit')); ?>"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-bold text-sm text-gray-300 hover:bg-white/10 hover:text-white transition-all duration-150
                              <?php echo e(request()->routeIs('profile.*') ? 'bg-white/10 text-white' : ''); ?>">
                        <div class="w-8 h-8 bg-yellow-400 rounded-full flex items-center justify-center flex-shrink-0">
                            <span class="text-red-700 font-black text-xs"><?php echo e(strtoupper(substr(auth()->user()->name ?? 'U', 0, 1))); ?></span>
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-black text-white truncate"><?php echo e(auth()->user()->name ?? 'Staff'); ?></p>
                            <p class="text-[10px] text-gray-400 truncate">My Profile</p>
                        </div>
                    </a>
                </div>
            </aside>

            
            <div class="flex-1 flex flex-col min-w-0">

                
                <header class="bg-white shadow-sm h-16 flex items-center justify-between px-6 border-b border-gray-200 flex-shrink-0">
                    
                    <div class="flex items-center gap-4">
                        <button id="mobile-menu-btn" class="lg:hidden p-2 rounded-lg text-gray-500 hover:bg-gray-100 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </button>
                        <?php if(isset($header)): ?>
                            <div class="hidden lg:block"><?php echo e($header); ?></div>
                        <?php endif; ?>
                        <div class="lg:hidden font-black text-red-600 italic text-lg">MINUTE BURGER</div>
                    </div>

                    <div class="flex items-center gap-3">
                        <span class="hidden sm:block text-xs font-bold text-gray-400 uppercase tracking-widest">Sta. Maria Branch</span>
                        <form method="POST" action="<?php echo e(route('logout')); ?>">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="flex items-center gap-2 bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-xs font-black uppercase tracking-wider transition shadow-md">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                </svg>
                                Logout
                            </button>
                        </form>
                    </div>
                </header>

                
                <?php if(isset($header)): ?>
                    <div class="bg-white border-b border-gray-100 px-6 py-4 lg:hidden">
                        <?php echo e($header); ?>

                    </div>
                <?php endif; ?>

                
                <?php if(session('success')): ?>
                    <div class="mx-6 mt-4 flex items-center gap-3 p-4 bg-green-50 border border-green-200 rounded-xl text-green-800 font-bold text-sm shadow-sm" id="flash-success">
                        <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <?php echo e(session('success')); ?>

                        <button onclick="document.getElementById('flash-success').remove()" class="ml-auto text-green-400 hover:text-green-600">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                <?php endif; ?>

                <?php if(session('error')): ?>
                    <div class="mx-6 mt-4 flex items-center gap-3 p-4 bg-red-50 border border-red-200 rounded-xl text-red-800 font-bold text-sm shadow-sm" id="flash-error">
                        <svg class="w-5 h-5 text-red-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <?php echo e(session('error')); ?>

                        <button onclick="document.getElementById('flash-error').remove()" class="ml-auto text-red-400 hover:text-red-600">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                <?php endif; ?>

                
                <main class="flex-1 p-6 overflow-auto">
                    <?php echo e($slot); ?>

                </main>
            </div>
        </div>

        
        <div id="mobile-overlay" class="fixed inset-0 bg-black/50 z-40 hidden lg:hidden" onclick="closeMobileMenu()"></div>
        <aside id="mobile-sidebar" class="fixed inset-y-0 left-0 w-64 bg-[#1A1A1A] text-white z-50 transform -translate-x-full transition-transform duration-300 lg:hidden flex flex-col shadow-2xl">
            <div class="px-6 py-5 bg-red-600 flex items-center justify-between">
                <div>
                    <h1 class="text-lg font-black italic tracking-tighter">MINUTE BURGER</h1>
                    <p class="text-[10px] font-bold text-yellow-300 uppercase tracking-widest">Inventory System</p>
                </div>
                <button onclick="closeMobileMenu()" class="text-white/70 hover:text-white">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <nav class="flex-1 px-3 py-5 space-y-1">
                <a href="<?php echo e(route('dashboard')); ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-bold text-sm text-gray-300 hover:bg-white/10 hover:text-white transition">Dashboard</a>
                <a href="<?php echo e(route('delivery.create')); ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-bold text-sm text-gray-300 hover:bg-white/10 hover:text-white transition">Stock In</a>
                <a href="<?php echo e(route('stockout.create')); ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-bold text-sm text-gray-300 hover:bg-white/10 hover:text-white transition">Stock Out</a>
                <a href="<?php echo e(route('inventory.index')); ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-bold text-sm text-gray-300 hover:bg-white/10 hover:text-white transition">Products</a>
                <a href="<?php echo e(route('suppliers.index')); ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-bold text-sm text-gray-300 hover:bg-white/10 hover:text-white transition">Suppliers</a>
                <a href="<?php echo e(route('profile.edit')); ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-bold text-sm text-gray-300 hover:bg-white/10 hover:text-white transition">My Profile</a>
            </nav>
        </aside>

        <script>
            function closeMobileMenu() {
                document.getElementById('mobile-sidebar').classList.add('-translate-x-full');
                document.getElementById('mobile-overlay').classList.add('hidden');
            }
            document.getElementById('mobile-menu-btn')?.addEventListener('click', function() {
                document.getElementById('mobile-sidebar').classList.remove('-translate-x-full');
                document.getElementById('mobile-overlay').classList.remove('hidden');
            });
        </script>
    </body>
</html>
<?php /**PATH C:\Laravel\it6minuteBurger\resources\views\layouts\app.blade.php ENDPATH**/ ?>