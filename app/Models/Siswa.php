<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    use HasFactory;

    protected $table = 'siswa';

    protected $fillable = [
        'tipe',      // 'regular' atau 'mandiri'
        'nis',       // hanya untuk mandiri
        'password',  // hanya untuk regular
    ];

    public function votes()
    {
        return $this->hasMany(Vote::class, 'siswa_id');
    }

    public function isRegular(): bool
    {
        return $this->tipe === 'regular';
    }

    public function isMandiri(): bool
    {
        return $this->tipe === 'mandiri';
    }
}
