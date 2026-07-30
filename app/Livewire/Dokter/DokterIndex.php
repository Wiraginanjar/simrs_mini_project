<?php

namespace App\Livewire\Dokter;

use App\Models\Dokter;
use Livewire\Component;

class DokterIndex extends Component
{
    public function hapus(int $id): void
    {
        Dokter::findOrFail($id)->delete();
        session()->flash('success', 'Dokter berhasil dihapus.');
    }

    public function render()
    {
        return view('livewire.dokter.dokter-index', [
            'daftarDokter' => Dokter::orderBy('nama')->get(),
        ]);
    }
}
