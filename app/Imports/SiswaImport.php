<?php

namespace App\Imports;

use App\Models\Siswa;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Database\QueryException;

class SiswaImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            try {
                $tipe = strtolower(trim($row['tipe'] ?? ''));
                $nis = $row['nis'] ?? null;
                $password = $row['password'] ?? null;

                if (!in_array($tipe, ['regular', 'mandiri'])) {
                    continue;
                }

                if ($tipe === 'regular' && empty($password)) {
                    continue;
                }
                if ($tipe === 'mandiri' && empty($nis)) {
                    continue;
                }

                Siswa::firstOrCreate(
                    [
                        'nis' => $tipe === 'mandiri' ? $nis : null,
                        'password' => $tipe === 'regular' ? strtoupper($password) : null,
                    ],
                    [
                        'tipe' => $tipe,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            } catch (QueryException $e) {
                continue;
            } catch (\Throwable $e) {
                continue;
            }
        }
    }
}
