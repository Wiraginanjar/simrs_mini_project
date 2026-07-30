<?php

namespace App\Livewire\Registrasi;

use App\Models\Registrasi;
use Livewire\Component;
use Livewire\WithPagination;

class RegistrasiIndex extends Component
{
    use WithPagination;

    public string $tanggal = '';

    public function mount(): void
    {
        $this->tanggal = now()->format('Y-m-d');
    }

    public function updatingTanggal(): void
    {
        $this->resetPage();
    }

    public function ubahStatus(int $id, string $status): void
    {
        Registrasi::findOrFail($id)->update(['status' => $status]);
    }

    public function render()
    {
        $registrasi = Registrasi::with(['pasien', 'jadwalPraktek.poli', 'jadwalPraktek.dokter'])
            ->when($this->tanggal, fn ($q) => $q->where('tanggal_kunjungan', $this->tanggal))
            ->orderBy('no_antrian')
            ->paginate(15);

        return view('livewire.registrasi.registrasi-index', compact('registrasi'));
    }
}
