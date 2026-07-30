<div class="max-w-xl">
    <h2 class="text-xl font-semibold mb-4">{{ $user ? 'Edit User' : 'User Baru' }}</h2>

    <form wire:submit="simpan" class="space-y-4">
        <div>
            <label class="block mb-1">Nama</label>
            <input type="text" wire:model="name" class="border rounded px-3 py-2 w-full">
            @error('name') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block mb-1">Email</label>
            <input type="email" wire:model="email" class="border rounded px-3 py-2 w-full">
            @error('email') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block mb-1">Role</label>
            <select wire:model="role" class="border rounded px-3 py-2 w-full">
                <option value="petugas">Petugas</option>
                <option value="admin">Admin</option>
            </select>
            @error('role') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block mb-1">Password {{ $user ? '(kosongkan jika tidak diubah)' : '' }}</label>
            <input type="password" wire:model="password" class="border rounded px-3 py-2 w-full">
            @error('password') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block mb-1">Konfirmasi Password</label>
            <input type="password" wire:model="password_confirmation" class="border rounded px-3 py-2 w-full">
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
        <a href="{{ route('user.index') }}" class="ml-2 text-gray-600">Batal</a>
    </form>
</div>
