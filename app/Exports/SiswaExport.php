<?php

namespace App\Exports;

use App\Models\Siswa;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class SiswaExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    /**
     * 🔹 Ambil semua data siswa
     */
    public function collection()
    {
        return Siswa::select('id', 'tipe', 'nis', 'password', 'created_at')->get();
    }

    /**
     * 🔹 Header kolom Excel
     */
    public function headings(): array
    {
        return [
            'ID',
            'Tipe Siswa',
            'NIS (Mandiri)',
            'Password (Regular)',
            'Dibuat Pada',
        ];
    }

    /**
     * 🔹 Format tiap baris data
     */
    public function map($siswa): array
    {
        return [
            $siswa->id,
            strtoupper($siswa->tipe),
            $siswa->tipe === 'mandiri' ? ($siswa->nis ?? '-') : '-',
            $siswa->tipe === 'regular' ? ($siswa->password ?? '-') : '-',
            $siswa->created_at ? $siswa->created_at->format('d M Y H:i') : '-',
        ];
    }
}
