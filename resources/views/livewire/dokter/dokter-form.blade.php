<div class="max-w-xl">
    <h2 class="text-xl font-semibold mb-4">{{ $dokter ? 'Edit Dokter' : 'Dokter Baru' }}</h2>

    <form wire:submit="simpan" class="space-y-4">
        <div>
            <label class="block mb-1">ID Dokter</label>
            <input type="text" wire:model="iddokter" class="border rounded px-3 py-2 w-full">
            @error('iddokter') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block mb-1">Nama</label>
            <input type="text" wire:model="nama" class="border rounded px-3 py-2 w-full">
            @error('nama') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block mb-1">No SIP</label>
            <input type="text" wire:model="no_sip" class="border rounded px-3 py-2 w-full">
            @error('no_sip') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block mb-1">Tanggal Berakhir SIP</label>
            <input type="date" wire:model="tgl_berakhir_sip" class="border rounded px-3 py-2 w-full">
            @error('tgl_berakhir_sip') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block mb-1">Spesialisasi</label>
            <input type="text" wire:model="spesialisasi" class="border rounded px-3 py-2 w-full">
            @error('spesialisasi') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="inline-flex items-center">
                <input type="checkbox" wire:model="status" class="mr-2"> Aktif
            </label>
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
        <a href="{{ route('dokter.index') }}" class="ml-2 text-gray-600">Batal</a>
    </form>
</div>
