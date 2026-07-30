<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Poli extends Model
{
    use HasFactory;

    protected $table = 'poli';

    protected $fillable = ['kode_poli', 'nama_poli', 'status'];

    protected $casts = ['status' => 'boolean'];

    public function jadwalPraktek(): HasMany
    {
        return $this->hasMany(JadwalPraktek::class);
    }
}
