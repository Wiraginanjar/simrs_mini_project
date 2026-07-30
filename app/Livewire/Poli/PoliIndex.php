<?php

namespace App\Livewire\Poli;

use App\Models\Poli;
use Livewire\Component;

class PoliIndex extends Component
{
    public function hapus(int $id): void
    {
        Poli::findOrFail($id)->delete();
        session()->flash('success', 'Poli berhasil dihapus.');
    }

    public function render()
    {
        return view('livewire.poli.poli-index', [
            'daftarPoli' => Poli::orderBy('nama_poli')->get(),
        ]);
    }
}
