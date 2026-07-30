<div class="max-w-xl">
    <h2 class="text-xl font-semibold mb-4">{{ $jadwalPraktek ? 'Edit Jadwal' : 'Jadwal Baru' }}</h2>

    <form wire:submit="simpan" class="space-y-4">
        <div>
            <label class="block mb-1">Poli</label>
            <select wire:model="poli_id" class="border rounded px-3 py-2 w-full">
                <option value="">-- Pilih Poli --</option>
                @foreach ($daftarPoli as $p)
                    <option value="{{ $p->id }}">{{ $p->nama_poli }}</option>
                @endforeach
            </select>
            @error('poli_id') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block mb-1">Dokter</label>
            <select wire:model="dokter_id" class="border rounded px-3 py-2 w-full">
                <option value="">-- Pilih Dokter --</option>
                @foreach ($daftarDokter as $d)
                    <option value="{{ $d->id }}">{{ $d->nama }}</option>
                @endforeach
            </select>
            @error('dokter_id') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block mb-1">Hari</label>
            <select wire:model="hari" class="border rounded px-3 py-2 w-full">
                @foreach ($listHari as $h)
                    <option value="{{ $h }}" class="capitalize">{{ ucfirst($h) }}</option>
                @endforeach
            </select>
        </div>

        <div class="flex gap-4">
            <div class="flex-1">
                <label class="block mb-1">Jam Mulai</label>
                <div class="flex gap-2">
                    <select wire:model="jam_mulai_jam" class="border rounded px-3 py-2 w-full">
                        @foreach ($listJam as $j)
                            <option value="{{ $j }}">{{ $j }}</option>
                        @endforeach
                    </select>
                    <select wire:model="jam_mulai_menit" class="border rounded px-3 py-2 w-full">
                        @foreach ($listMenit as $m)
                            <option value="{{ $m }}">{{ $m }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="flex-1">
                <label class="block mb-1">Jam Selesai</label>
                <div class="flex gap-2">
                    <select wire:model="jam_selesai_jam" class="border rounded px-3 py-2 w-full">
                        @foreach ($listJam as $j)
                            <option value="{{ $j }}">{{ $j }}</option>
                        @endforeach
                    </select>
                    <select wire:model="jam_selesai_menit" class="border rounded px-3 py-2 w-full">
                        @foreach ($listMenit as $m)
                            <option value="{{ $m }}">{{ $m }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
        <p class="text-xs text-gray-400">Format 24 jam, contoh 08:00 s.d. 16:00</p>
        @error('jam_mulai_jam') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        @error('jam_selesai_jam') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror

        <div>
            <label class="block mb-1">Kuota</label>
            <input type="number" wire:model="kuota" min="1" class="border rounded px-3 py-2 w-full">
            @error('kuota') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
        <a href="{{ route('jadwal.index') }}" class="ml-2 text-gray-600">Batal</a>
    </form>
</div>
