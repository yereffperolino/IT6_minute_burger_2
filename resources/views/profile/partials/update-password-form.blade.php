<section>
    <header class="mb-6">
        <h2 class="text-lg font-black text-gray-900 uppercase italic">Security Update</h2>
    </header>
    <form method="post" action="{{ route('password.update') }}" class="space-y-6">
        @csrf @method('put')
        <div class="grid grid-cols-1 gap-4">
            <x-text-input name="current_password" type="password" class="rounded-xl" placeholder="Current Password" />
            <x-text-input name="password" type="password" class="rounded-xl" placeholder="New Password" />
            <x-text-input name="password_confirmation" type="password" class="rounded-xl" placeholder="Confirm New Password" />
        </div>
        <button class="bg-yellow-400 text-red-900 px-8 py-2 rounded-xl font-black hover:bg-yellow-500 shadow-lg uppercase transition">Update Password</button>
    </form>
</section>