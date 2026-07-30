<div class="max-w-xl">
    <h2 class="text-xl font-semibold mb-4">{{ $poli ? 'Edit Poli' : 'Poli Baru' }}</h2>

    <form wire:submit="simpan" class="space-y-4">
        <div>
            <label class="block mb-1">Kode Poli</label>
            <input type="text" wire:model="kode_poli" class="border rounded px-3 py-2 w-full">
            @error('kode_poli') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block mb-1">Nama Poli</label>
            <input type="text" wire:model="nama_poli" class="border rounded px-3 py-2 w-full">
            @error('nama_poli') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="inline-flex items-center">
                <input type="checkbox" wire:model="status" class="mr-2"> Aktif
            </label>
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
        <a href="{{ route('poli.index') }}" class="ml-2 text-gray-600">Batal</a>
    </form>
</div>
