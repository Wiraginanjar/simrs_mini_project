<div class="min-h-screen flex items-center justify-center bg-gray-50">
    <div class="bg-white shadow rounded p-8 w-full max-w-sm">
        <h1 class="text-xl font-semibold mb-1 text-center">SIMRS Sederhana</h1>
        <p class="text-gray-500 text-sm mb-6 text-center">Masuk ke sistem</p>

        <form wire:submit="login" class="space-y-4">
            <div>
                <label class="block mb-1 text-sm">Email</label>
                <input type="email" wire:model="email" class="border rounded px-3 py-2 w-full" autofocus>
                @error('email') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block mb-1 text-sm">Password</label>
                <input type="password" wire:model="password" class="border rounded px-3 py-2 w-full">
                @error('password') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </div>

            <label class="flex items-center text-sm">
                <input type="checkbox" wire:model="remember" class="mr-2"> Ingat saya
            </label>

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded w-full">Login</button>
        </form>

        <p class="text-center text-sm text-gray-500 mt-4">
            <a href="{{ route('home') }}" class="text-blue-600">&larr; Kembali ke Beranda</a>
        </p>
    </div>
</div>
