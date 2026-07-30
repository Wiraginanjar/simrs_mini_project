<?php

namespace App\Livewire\Dashboard;

use App\Models\Poli;
use App\Models\Registrasi;
use Livewire\Component;

class DashboardIndex extends Component
{
    public function render()
    {
        $hariIni = now()->format('Y-m-d');

        $totalKunjunganHariIni = Registrasi::where('tanggal_kunjungan', $hariIni)
            ->where('status', '!=', 'batal')
            ->count();

        $kunjunganPerPoli = Poli::all()->map(function ($poli) use ($hariIni) {
            $poli->kunjungan_hari_ini = Registrasi::where('tanggal_kunjungan', $hariIni)
                ->where('status', '!=', 'batal')
                ->whereHas('jadwalPraktek', fn ($q) => $q->where('poli_id', $poli->id))
                ->count();

            return $poli;
        });

        return view('livewire.dashboard.dashboard-index', compact('totalKunjunganHariIni', 'kunjunganPerPoli'));
    }
}
