<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

class Registrasi extends Model
{
    use HasFactory;

    protected $table = 'registrasi';

    protected $fillable = [
        'no_pendaftaran', 'pasien_id', 'jadwal_praktek_id', 'tanggal_kunjungan', 'no_antrian', 'status',
    ];

    protected $casts = ['tanggal_kunjungan' => 'date'];

    public function pasien(): BelongsTo
    {
        return $this->belongsTo(Pasien::class);
    }

    public function jadwalPraktek(): BelongsTo
    {
        return $this->belongsTo(JadwalPraktek::class);
    }

    public static function daftarkan(int $pasienId, int $jadwalPraktekId, string $tanggal): self
    {
        return DB::transaction(function () use ($pasienId, $jadwalPraktekId, $tanggal) {
            DB::statement('select pg_advisory_xact_lock(hashtext(?))', ['registrasi_harian_'.$tanggal]);

            $jadwal = JadwalPraktek::findOrFail($jadwalPraktekId);

            $sudahDaftar = self::where('pasien_id', $pasienId)
                ->where('jadwal_praktek_id', $jadwalPraktekId)
                ->where('tanggal_kunjungan', $tanggal)
                ->where('status', '!=', 'batal')
                ->exists();

            if ($sudahDaftar) {
                throw new \RuntimeException('Pasien sudah terdaftar pada jadwal dan tanggal ini.');
            }

            $terpakai = self::where('jadwal_praktek_id', $jadwalPraktekId)
                ->where('tanggal_kunjungan', $tanggal)
                ->where('status', '!=', 'batal')
                ->count();

            if ($terpakai >= $jadwal->kuota) {
                throw new \RuntimeException('Kuota jadwal praktek ini sudah penuh.');
            }

            $tanggalObj = \Carbon\Carbon::parse($tanggal);
            $prefix = $tanggalObj->format('ymd');
            $countHariItu = self::where('tanggal_kunjungan', $tanggal)->count();
            $noPendaftaran = $prefix.str_pad((string) ($countHariItu + 1), 4, '0', STR_PAD_LEFT);

            $noAntrian = self::where('tanggal_kunjungan', $tanggal)
                ->whereHas('jadwalPraktek', fn ($q) => $q->where('poli_id', $jadwal->poli_id))
                ->where('status', '!=', 'batal')
                ->count() + 1;

            return self::create([
                'no_pendaftaran' => $noPendaftaran,
                'pasien_id' => $pasienId,
                'jadwal_praktek_id' => $jadwalPraktekId,
                'tanggal_kunjungan' => $tanggal,
                'no_antrian' => $noAntrian,
                'status' => 'menunggu',
            ]);
        });
    }
}
