<?php

namespace App\Livewire\JadwalPraktek;

use App\Models\Dokter;
use App\Models\JadwalPraktek;
use App\Models\Poli;
use Livewire\Component;

class JadwalForm extends Component
{
    public ?JadwalPraktek $jadwalPraktek = null;
    public ?int $poli_id = null;
    public ?int $dokter_id = null;
    public string $hari = 'senin';

    public string $jam_mulai_jam = '08';
    public string $jam_mulai_menit = '00';
    public string $jam_selesai_jam = '09';
    public string $jam_selesai_menit = '00';

    public ?int $kuota = null;

    public array $listHari = ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'minggu'];

    public function mount(?JadwalPraktek $jadwalPraktek = null): void
    {
        if ($jadwalPraktek && $jadwalPraktek->exists) {
            $this->jadwalPraktek = $jadwalPraktek;
            $this->poli_id = $jadwalPraktek->poli_id;
            $this->dokter_id = $jadwalPraktek->dokter_id;
            $this->hari = $jadwalPraktek->hari;

            [$this->jam_mulai_jam, $this->jam_mulai_menit] = explode(':', substr($jadwalPraktek->jam_mulai, 0, 5));
            [$this->jam_selesai_jam, $this->jam_selesai_menit] = explode(':', substr($jadwalPraktek->jam_selesai, 0, 5));

            $this->kuota = $jadwalPraktek->kuota;
        }
    }

    protected function rules(): array
    {
        return [
            'poli_id' => 'required|exists:poli,id',
            'dokter_id' => 'required|exists:dokter,id',
            'hari' => 'required|in:senin,selasa,rabu,kamis,jumat,sabtu,minggu',
            'jam_mulai_jam' => 'required',
            'jam_mulai_menit' => 'required',
            'jam_selesai_jam' => 'required',
            'jam_selesai_menit' => 'required',
            'kuota' => 'required|integer|min:1',
        ];
    }

    public function simpan()
    {
        $this->validate();

        $jamMulai = "{$this->jam_mulai_jam}:{$this->jam_mulai_menit}";
        $jamSelesai = "{$this->jam_selesai_jam}:{$this->jam_selesai_menit}";

        if ($jamSelesai <= $jamMulai) {
            $this->addError('jam_selesai_jam', 'Jam selesai harus setelah jam mulai.');

            return;
        }

        $data = [
            'poli_id' => $this->poli_id,
            'dokter_id' => $this->dokter_id,
            'hari' => $this->hari,
            'jam_mulai' => $jamMulai,
            'jam_selesai' => $jamSelesai,
            'kuota' => $this->kuota,
        ];

        $excludeId = $this->jadwalPraktek?->id;
        if (JadwalPraktek::isBentrok($data['dokter_id'], $data['hari'], $data['jam_mulai'], $data['jam_selesai'], $excludeId)) {
            $this->addError('jam_mulai_jam', 'Jadwal bentrok dengan jadwal praktek dokter ini di hari dan jam yang sama.');

            return;
        }

        if ($this->jadwalPraktek) {
            $this->jadwalPraktek->update($data);
            session()->flash('success', 'Jadwal berhasil diperbarui.');
        } else {
            JadwalPraktek::create($data);
            session()->flash('success', 'Jadwal baru berhasil ditambahkan.');
        }

        return redirect()->route('jadwal.index');
    }

    public function render()
    {
        return view('livewire.jadwal-praktek.jadwal-form', [
            'daftarPoli' => Poli::where('status', true)->orderBy('nama_poli')->get(),
            'daftarDokter' => Dokter::where('status', true)->orderBy('nama')->get(),
            'listJam' => array_map(fn ($h) => str_pad($h, 2, '0', STR_PAD_LEFT), range(0, 23)),
            'listMenit' => ['00', '15', '30', '45'],
        ]);
    }
}
