<?php

namespace App\Livewire\JadwalPraktek;

use App\Models\JadwalPraktek;
use Livewire\Component;

class JadwalIndex extends Component
{
    public function hapus(int $id): void
    {
        JadwalPraktek::findOrFail($id)->delete();
        session()->flash('success', 'Jadwal berhasil dihapus.');
    }

    public function render()
    {
        return view('livewire.jadwal-praktek.jadwal-index', [
            'daftarJadwal' => JadwalPraktek::with(['poli', 'dokter'])
                ->orderBy('hari')->orderBy('jam_mulai')->get(),
        ]);
    }
}
