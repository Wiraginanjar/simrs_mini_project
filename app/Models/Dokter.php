<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dokter extends Model
{
    use HasFactory;

    protected $table = 'dokter';

    protected $fillable = [
        'iddokter', 'nama', 'no_sip', 'tgl_berakhir_sip', 'spesialisasi', 'status',
    ];

    protected $casts = [
        'status' => 'boolean',
        'tgl_berakhir_sip' => 'date',
    ];

    public function jadwalPraktek(): HasMany
    {
        return $this->hasMany(JadwalPraktek::class);
    }
}
