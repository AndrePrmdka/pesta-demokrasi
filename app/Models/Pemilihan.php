<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pemilihan extends Model
{
    use HasFactory;

    protected $table = 'pemilihan';

    protected $fillable = [
        'nama',
        'periode',
        'dibuka_pada',
        'ditutup_pada',
    ];

    protected $casts = [
        'dibuka_pada' => 'datetime',
        'ditutup_pada' => 'datetime',
    ];

    public function kandidat()
    {
        return $this->hasMany(Kandidat::class, 'pemilihan_id');
    }

    public function votes()
    {
        return $this->hasMany(Vote::class, 'pemilihan_id');
    }

    public function isOpen(): bool
    {
        $now = now();
        return $this->dibuka_pada <= $now && $this->ditutup_pada >= $now;
    }

    public function isClosed(): bool
    {
        return now()->greaterThan($this->ditutup_pada);
    }
}
