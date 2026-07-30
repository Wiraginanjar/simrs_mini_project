<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JadwalPraktek extends Model
{
    use HasFactory;

    protected $table = 'jadwal_praktek';

    protected $fillable = ['poli_id', 'dokter_id', 'hari', 'jam_mulai', 'jam_selesai', 'kuota'];

    public function poli(): BelongsTo
    {
        return $this->belongsTo(Poli::class);
    }

    public function dokter(): BelongsTo
    {
        return $this->belongsTo(Dokter::class);
    }

    public function registrasi(): HasMany
    {
        return $this->hasMany(Registrasi::class);
    }

    public static function isBentrok(int $dokterId, string $hari, string $jamMulai, string $jamSelesai, ?int $excludeId = null): bool
    {
        return self::where('dokter_id', $dokterId)
            ->where('hari', $hari)
            ->when($excludeId, fn ($q) => $q->where('id', '!=', $excludeId))
            ->where('jam_mulai', '<', $jamSelesai)
            ->where('jam_selesai', '>', $jamMulai)
            ->exists();
    }


    public function sisaKuota(string $tanggal): int
    {
        $terpakai = $this->registrasi()
            ->where('tanggal_kunjungan', $tanggal)
            ->where('status', '!=', 'batal')
            ->count();

        return max(0, $this->kuota - $terpakai);
    }
}
