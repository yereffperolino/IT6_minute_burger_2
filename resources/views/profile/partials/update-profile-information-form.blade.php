<section>
    <header class="mb-6">
        <h2 class="text-lg font-black text-gray-900 uppercase italic">Update Staff Details</h2>
    </header>

    <form method="post" action="{{ route('profile.update') }}" class="space-y-6">
        @csrf @method('patch')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <x-input-label for="name" value="Staff Full Name" class="font-bold uppercase text-xs" />
                <x-text-input id="name" name="name" type="text" class="mt-1 block w-full rounded-xl border-gray-300 focus:border-red-600 focus:ring-red-600" :value="old('name', $user->name)" required />
            </div>
            <div>
                <x-input-label for="email" value="Work Email" class="font-bold uppercase text-xs" />
                <x-text-input id="email" name="email" type="email" class="mt-1 block w-full rounded-xl border-gray-300 focus:border-red-600 focus:ring-red-600" :value="old('email', $user->email)" required />
            </div>
        </div>

        <div class="flex items-center gap-4">
            <button class="bg-red-600 text-white px-8 py-2 rounded-xl font-black hover:bg-red-700 shadow-lg uppercase transition">Save Info</button>
        </div>
    </form>
</section>