<?php

namespace App\Filament\Resources\SiswaResource\Pages;

use App\Filament\Resources\SiswaResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;
use Illuminate\Database\QueryException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CreateSiswa extends CreateRecord
{
    protected static string $resource = SiswaResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (($data['tipe'] ?? null) === 'regular' && empty($data['password'])) {
            $data['password'] = strtoupper(Str::random(6));
        }

        return $data;
    }

    protected function handleRecordCreation(array $data): Model
    {
        try {
            return static::getModel()::create($data);
        } catch (QueryException $e) {
            if (str_contains($e->getMessage(), 'Duplicate entry')) {
                Notification::make()
                    ->title('Gagal Menyimpan')
                    ->body('NIS atau Password sudah terdaftar, silakan gunakan nilai unik.')
                    ->danger()
                    ->send();
            } else {
                Notification::make()
                    ->title('Kesalahan Sistem')
                    ->body('Terjadi kesalahan saat menyimpan data siswa.')
                    ->danger()
                    ->send();
            }

            $this->halt();

            return new (static::getModel());
        }
    }

    protected function afterCreate(): void
    {
        // Notification::make()
        //     ->title('Berhasil')
        //     ->body('Siswa baru berhasil ditambahkan.')
        //     ->success()
        //     ->send();
    }
}
