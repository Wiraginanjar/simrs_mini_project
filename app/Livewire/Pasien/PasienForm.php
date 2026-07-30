<?php

namespace App\Livewire\Pasien;

use App\Models\Pasien;
use Livewire\Component;

class PasienForm extends Component
{
    public ?Pasien $pasien = null;

    public string $nama = '';
    public string $nik = '';
    public string $tanggal_lahir = '';
    public string $alamat = '';
    public string $no_hp = '';

    public function mount(?Pasien $pasien = null): void
    {
        if ($pasien && $pasien->exists) {
            $this->pasien = $pasien;
            $this->nama = $pasien->nama;
            $this->nik = $pasien->nik;
            $this->tanggal_lahir = $pasien->tanggal_lahir->format('Y-m-d');
            $this->alamat = $pasien->alamat;
            $this->no_hp = $pasien->no_hp;
        }
    }

    protected function rules(): array
    {
        $nikRule = 'required|digits:16|unique:pasien,nik';
        if ($this->pasien) {
            $nikRule .= ','.$this->pasien->id;
        }

        return [
            'nama' => 'required|string|max:150',
            'nik' => $nikRule,
            'tanggal_lahir' => 'required|date|before:today',
            'alamat' => 'required|string',
            'no_hp' => 'required|string|max:20',
        ];
    }

    public function simpan()
    {
        $data = $this->validate();

        if ($this->pasien) {
            $this->pasien->update($data);
            session()->flash('success', 'Data pasien berhasil diperbarui.');
        } else {
            Pasien::createWithAutoNoRm($data);
            session()->flash('success', 'Pasien baru berhasil ditambahkan.');
        }

        return redirect()->route('pasien.index');
    }

    public function render()
    {
        return view('livewire.pasien.pasien-form');
    }
}
