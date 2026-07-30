<?php

namespace App\Livewire\Dokter;

use App\Models\Dokter;
use Livewire\Component;

class DokterForm extends Component
{
    public ?Dokter $dokter = null;
    public string $iddokter = '';
    public string $nama = '';
    public string $no_sip = '';
    public string $tgl_berakhir_sip = '';
    public string $spesialisasi = '';
    public bool $status = true;

    public function mount(?Dokter $dokter = null): void
    {
        if ($dokter && $dokter->exists) {
            $this->dokter = $dokter;
            $this->iddokter = $dokter->iddokter;
            $this->nama = $dokter->nama;
            $this->no_sip = $dokter->no_sip;
            $this->tgl_berakhir_sip = $dokter->tgl_berakhir_sip->format('Y-m-d');
            $this->spesialisasi = $dokter->spesialisasi;
            $this->status = $dokter->status;
        }
    }

    protected function rules(): array
    {
        $idRule = 'required|string|max:20|unique:dokter,iddokter';
        $sipRule = 'required|string|max:50|unique:dokter,no_sip';
        if ($this->dokter) {
            $idRule .= ','.$this->dokter->id;
            $sipRule .= ','.$this->dokter->id;
        }

        return [
            'iddokter' => $idRule,
            'nama' => 'required|string|max:150',
            'no_sip' => $sipRule,
            'tgl_berakhir_sip' => 'required|date',
            'spesialisasi' => 'required|string|max:100',
            'status' => 'boolean',
        ];
    }

    public function simpan()
    {
        $data = $this->validate();

        if ($this->dokter) {
            $this->dokter->update($data);
            session()->flash('success', 'Data dokter berhasil diperbarui.');
        } else {
            Dokter::create($data);
            session()->flash('success', 'Dokter baru berhasil ditambahkan.');
        }

        return redirect()->route('dokter.index');
    }

    public function render()
    {
        return view('livewire.dokter.dokter-form');
    }
}
