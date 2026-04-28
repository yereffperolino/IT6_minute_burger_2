<x-guest-layout>
    <div class="text-center mb-6">
        <h2 class="text-2xl font-black text-gray-900 uppercase italic">Create <span class="text-red-600">Account</span></h2>
        <p class="mt-1 text-sm text-gray-500 font-medium">Register as a staff member</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        {{-- Name --}}
        <div>
            <label for="name" class="block text-xs font-black text-gray-600 uppercase tracking-wider mb-1.5">Full Name</label>
            <x-text-input id="name"
                          type="text"
                          name="name"
                          :value="old('name')"
                          required
                          autofocus
                          autocomplete="name"
                          placeholder="Juan dela Cruz" />
            <x-input-error :messages="$errors->get('name')" class="mt-1" />
        </div>

        {{-- Email --}}
        <div>
            <label for="email" class="block text-xs font-black text-gray-600 uppercase tracking-wider mb-1.5">Email Address</label>
            <x-text-input id="email"
                          type="email"
                          name="email"
                          :value="old('email')"
                          required
                          autocomplete="email"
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
                          autocomplete="new-password"
                          placeholder="Minimum 8 characters" />
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        {{-- Confirm Password --}}
        <div>
            <label for="password_confirmation" class="block text-xs font-black text-gray-600 uppercase tracking-wider mb-1.5">Confirm Password</label>
            <x-text-input id="password_confirmation"
                          type="password"
                          name="password_confirmation"
                          required
                          autocomplete="new-password"
                          placeholder="Re-enter your password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
        </div>

        {{-- Submit --}}
        <button type="submit"
                class="w-full py-3 bg-red-600 hover:bg-red-700 text-white font-black rounded-xl uppercase tracking-widest text-sm shadow-lg transition-all duration-200 active:scale-95">
            Create Account
        </button>
    </form>

    <div class="mt-6 pt-6 border-t border-gray-100 text-center">
        <p class="text-sm text-gray-500">
            Already have an account?
            <a href="{{ route('login') }}" class="font-black text-red-600 hover:text-red-700 transition">
                Sign in here
            </a>
        </p>
    </div>
</x-guest-layout>
