<?php

namespace Database\Seeders;

use App\Models\Dokter;
use App\Models\Poli;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\User::create([
            'name' => 'Admin',
            'email' => 'admin@simrs.test',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'role' => 'admin',
        ]);

        $poliUmum = Poli::create(['kode_poli' => 'POL-UMUM', 'nama_poli' => 'Poli Umum', 'status' => true]);
        $poliGigi = Poli::create(['kode_poli' => 'POL-GIGI', 'nama_poli' => 'Poli Gigi', 'status' => true]);
        $poliAnak = Poli::create(['kode_poli' => 'POL-ANAK', 'nama_poli' => 'Poli Anak', 'status' => true]);

        Dokter::create([
            'iddokter' => 'DOK-001',
            'nama' => 'dr. Ahmad Fauzi',
            'no_sip' => 'SIP-2024-001',
            'tgl_berakhir_sip' => '2027-12-31',
            'spesialisasi' => 'Umum',
            'status' => true,
        ]);

        Dokter::create([
            'iddokter' => 'DOK-002',
            'nama' => 'drg. Siti Nurhaliza',
            'no_sip' => 'SIP-2024-002',
            'tgl_berakhir_sip' => '2027-06-30',
            'spesialisasi' => 'Gigi',
            'status' => true,
        ]);

        Dokter::create([
            'iddokter' => 'DOK-003',
            'nama' => 'dr. Budi Santoso, Sp.A',
            'no_sip' => 'SIP-2024-003',
            'tgl_berakhir_sip' => '2028-01-15',
            'spesialisasi' => 'Anak',
            'status' => true,
        ]);

        $namaHariIndo = [
            'Monday' => 'senin', 'Tuesday' => 'selasa', 'Wednesday' => 'rabu',
            'Thursday' => 'kamis', 'Friday' => 'jumat', 'Saturday' => 'sabtu', 'Sunday' => 'minggu',
        ];
        $hariIni = $namaHariIndo[now()->format('l')];

        \App\Models\JadwalPraktek::create([
            'poli_id' => $poliUmum->id,
            'dokter_id' => 1,
            'hari' => $hariIni,
            'jam_mulai' => '08:00',
            'jam_selesai' => '12:00',
            'kuota' => 20,
        ]);

        \App\Models\JadwalPraktek::create([
            'poli_id' => $poliGigi->id,
            'dokter_id' => 2,
            'hari' => $hariIni,
            'jam_mulai' => '13:00',
            'jam_selesai' => '16:00',
            'kuota' => 10,
        ]);

        \App\Models\JadwalPraktek::create([
            'poli_id' => $poliAnak->id,
            'dokter_id' => 3,
            'hari' => $hariIni,
            'jam_mulai' => '09:00',
            'jam_selesai' => '11:00',
            'kuota' => 15,
        ]);
    }
}
