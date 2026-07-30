<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Pasien extends Model
{
    use HasFactory;

    protected $table = 'pasien';

    protected $fillable = ['no_rm', 'nama', 'nik', 'tanggal_lahir', 'alamat', 'no_hp'];

    protected $casts = ['tanggal_lahir' => 'date'];

    public function registrasi(): HasMany
    {
        return $this->hasMany(Registrasi::class);
    }

    public static function createWithAutoNoRm(array $data): self
    {
        return DB::transaction(function () use ($data) {
            $last = self::lockForUpdate()->orderByDesc('no_rm')->value('no_rm');
            $next = $last ? ((int) $last) + 1 : 1;
            $data['no_rm'] = str_pad((string) $next, 8, '0', STR_PAD_LEFT);

            return self::create($data);
        });
    }
}
