<div class="max-w-xl">
    <h2 class="text-xl font-semibold mb-4">{{ $pasien ? 'Edit Pasien' : 'Pasien Baru' }}</h2>

    <form wire:submit="simpan" class="space-y-4">
        <div>
            <label class="block mb-1">Nama</label>
            <input type="text" wire:model="nama" class="border rounded px-3 py-2 w-full">
            @error('nama') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block mb-1">NIK</label>
            <input type="text" wire:model="nik" maxlength="16" class="border rounded px-3 py-2 w-full">
            @error('nik') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block mb-1">Tanggal Lahir</label>
            <input type="date" wire:model="tanggal_lahir" class="border rounded px-3 py-2 w-full">
            @error('tanggal_lahir') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block mb-1">Alamat</label>
            <textarea wire:model="alamat" class="border rounded px-3 py-2 w-full"></textarea>
            @error('alamat') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block mb-1">No HP</label>
            <input type="text" wire:model="no_hp" class="border rounded px-3 py-2 w-full">
            @error('no_hp') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
        <a href="{{ route('pasien.index') }}" class="ml-2 text-gray-600">Batal</a>
    </form>
</div>
