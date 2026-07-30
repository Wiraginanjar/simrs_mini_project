<?php

namespace App\Livewire\Pasien;

use App\Models\Pasien;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class PasienIndex extends Component
{
    use WithPagination;

    #[Url]
    public string $search = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function hapus(int $id): void
    {
        Pasien::findOrFail($id)->delete();
        session()->flash('success', 'Data pasien berhasil dihapus.');
    }

    public function render()
    {
        $pasien = Pasien::query()
            ->when($this->search, function ($q) {
                $q->where('nama', 'ilike', "%{$this->search}%")
                    ->orWhere('no_rm', 'ilike', "%{$this->search}%")
                    ->orWhere('nik', 'ilike', "%{$this->search}%");
            })
            ->orderBy('id', "asc")
            ->paginate(10);

        return view('livewire.pasien.pasien-index', compact('pasien'));
    }
}
