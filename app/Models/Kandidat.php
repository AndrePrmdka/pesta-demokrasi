<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kandidat extends Model
{
    use HasFactory;

    protected $table = 'kandidat';

    protected $fillable = [
        'pemilihan_id',
        'foto',
        'nama',
        'no_urut',
        'kelas',
        'visi',
        'misi',
        'pasangan',
        'jargon',
    ];

    protected $casts = [
        'misi' => 'array',
        'pasangan' => 'array',
    ];

    public function pemilihan()
    {
        return $this->belongsTo(Pemilihan::class, 'pemilihan_id');
    }

    public function votes()
    {
        return $this->hasMany(Vote::class, 'kandidat_id');
    }

    public function getJumlahPasanganAttribute(): int
    {
        return is_array($this->pasangan) ? count($this->pasangan) : 0;
    }

    public function getNamaPasanganAttribute(): string
    {
        if (!is_array($this->pasangan) || empty($this->pasangan)) {
            return '-';
        }

        return collect($this->pasangan)
            ->pluck('nama')
            ->filter()
            ->join(', ');
    }
}
