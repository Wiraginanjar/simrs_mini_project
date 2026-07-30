<?php

namespace App\Livewire\Poli;

use App\Models\Poli;
use Livewire\Component;

class PoliForm extends Component
{
    public ?Poli $poli = null;
    public string $kode_poli = '';
    public string $nama_poli = '';
    public bool $status = true;

    public function mount(?Poli $poli = null): void
    {
        if ($poli && $poli->exists) {
            $this->poli = $poli;
            $this->kode_poli = $poli->kode_poli;
            $this->nama_poli = $poli->nama_poli;
            $this->status = $poli->status;
        }
    }

    protected function rules(): array
    {
        $kodeRule = 'required|string|max:10|unique:poli,kode_poli';
        if ($this->poli) {
            $kodeRule .= ','.$this->poli->id;
        }

        return [
            'kode_poli' => $kodeRule,
            'nama_poli' => 'required|string|max:100',
            'status' => 'boolean',
        ];
    }

    public function simpan()
    {
        $data = $this->validate();

        if ($this->poli) {
            $this->poli->update($data);
            session()->flash('success', 'Poli berhasil diperbarui.');
        } else {
            Poli::create($data);
            session()->flash('success', 'Poli baru berhasil ditambahkan.');
        }

        return redirect()->route('poli.index');
    }

    public function render()
    {
        return view('livewire.poli.poli-form');
    }
}
