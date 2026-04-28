<x-guest-layout>
    <div class="text-center mb-6">
        <h2 class="text-2xl font-black text-gray-900 uppercase italic">Staff <span class="text-red-600">Login</span></h2>
        <p class="mt-1 text-sm text-gray-500 font-medium">Sign in to access the inventory system</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        {{-- Email --}}
        <div>
            <label for="email" class="block text-xs font-black text-gray-600 uppercase tracking-wider mb-1.5">Email Address</label>
            <x-text-input id="email"
                          type="email"
                          name="email"
                          :value="old('email')"
                          required
                          autofocus
                          autocomplete="username"
                          placeholder="staff@minuteburger.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        {{-- Password --}}
        <div>
            <label for="password" class="block text-xs font-black text-gray-600 uppercase tracking-wider mb-1.5">Password</label>
            <x-text-input id="password"
                          type="password"
                          name="password"
                          required
                          autocomplete="current-password"
                          placeholder="Enter your password" />
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        {{-- Remember & Forgot --}}
        <div class="flex items-center justify-between">
            <label for="remember_me" class="flex items-center gap-2 cursor-pointer">
                <input id="remember_me" type="checkbox" name="remember"
                       class="w-4 h-4 rounded border-gray-300 text-red-600 focus:ring-red-500">
                <span class="text-sm text-gray-600 font-medium">Remember me</span>
            </label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-sm font-bold text-red-600 hover:text-red-700 transition">
                    Forgot password?
                </a>
            @endif
        </div>

        {{-- Submit --}}
        <button type="submit"
                class="w-full py-3 bg-red-600 hover:bg-red-700 text-white font-black rounded-xl uppercase tracking-widest text-sm shadow-lg transition-all duration-200 active:scale-95">
            Sign In
        </button>
    </form>

    @if (Route::has('register'))
        <div class="mt-6 pt-6 border-t border-gray-100 text-center">
            <p class="text-sm text-gray-500">
                No account yet?
                <a href="{{ route('register') }}" class="font-black text-red-600 hover:text-red-700 transition">
                    Register here
                </a>
            </p>
        </div>
    @endif
</x-guest-layout>
