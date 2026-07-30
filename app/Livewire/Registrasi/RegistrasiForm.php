<?php

namespace App\Livewire\Registrasi;

use App\Models\JadwalPraktek;
use App\Models\Pasien;
use App\Models\Registrasi;
use Livewire\Component;

class RegistrasiForm extends Component
{
    public string $tanggal;
    public string $searchPasien = '';
    public ?int $pasienId = null;
    public ?string $pasienNamaTerpilih = null;
    public ?int $jadwalId = null;
    public ?Registrasi $hasilRegistrasi = null;

    protected array $namaHariIndo = [
        'Monday' => 'senin', 'Tuesday' => 'selasa', 'Wednesday' => 'rabu',
        'Thursday' => 'kamis', 'Friday' => 'jumat', 'Saturday' => 'sabtu', 'Sunday' => 'minggu',
    ];

    public function mount(): void
    {
        $this->tanggal = now()->format('Y-m-d');
    }

    public function updatedTanggal(): void
    {
        $this->jadwalId = null;
    }

    public function pilihPasien(int $id, string $nama): void
    {
        $this->pasienId = $id;
        $this->pasienNamaTerpilih = $nama;
        $this->searchPasien = '';
    }

    public function getHasilPasienProperty()
    {
        if (strlen($this->searchPasien) < 2) {
            return collect();
        }

        return Pasien::query()
            ->where('nama', 'ilike', "%{$this->searchPasien}%")
            ->orWhere('no_rm', 'ilike', "%{$this->searchPasien}%")
            ->limit(8)
            ->get();
    }

    public function getJadwalTersediaProperty()
    {
        $hari = $this->namaHariIndo[\Carbon\Carbon::parse($this->tanggal)->format('l')];

        return JadwalPraktek::with(['poli', 'dokter'])
            ->where('hari', $hari)
            ->get()
            ->map(function ($jadwal) {
                $jadwal->sisa_kuota = $jadwal->sisaKuota($this->tanggal);

                return $jadwal;
            });
    }

    public function daftarkan(): void
    {
        $this->validate([
            'pasienId' => 'required|exists:pasien,id',
            'jadwalId' => 'required|exists:jadwal_praktek,id',
            'tanggal' => 'required|date',
        ], [], [
            'pasienId' => 'pasien',
            'jadwalId' => 'jadwal praktek',
        ]);

        try {
            $this->hasilRegistrasi = Registrasi::daftarkan($this->pasienId, $this->jadwalId, $this->tanggal);
            session()->flash('success', 'Registrasi berhasil! No pendaftaran: '.$this->hasilRegistrasi->no_pendaftaran);

            $this->pasienId = null;
            $this->pasienNamaTerpilih = null;
            $this->jadwalId = null;
        } catch (\RuntimeException $e) {
            $this->addError('jadwalId', $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.registrasi.registrasi-form', [
            'hasilPasien' => $this->hasilPasien,
            'jadwalTersedia' => $this->jadwalTersedia,
        ]);
    }
}
