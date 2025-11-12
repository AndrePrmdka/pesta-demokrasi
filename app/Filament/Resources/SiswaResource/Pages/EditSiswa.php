<?php

namespace App\Filament\Resources\SiswaResource\Pages;

use App\Filament\Resources\SiswaResource;
use Filament\Resources\Pages\EditRecord;
use Filament\Notifications\Notification;
use Illuminate\Database\QueryException;
use Illuminate\Database\Eloquent\Model;

class EditSiswa extends EditRecord
{
    protected static string $resource = SiswaResource::class;

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        try {
            $record->update($data);
            return $record;
        } catch (QueryException $e) {
            if (str_contains($e->getMessage(), 'Duplicate entry')) {
                Notification::make()
                    ->title('Gagal Menyimpan')
                    ->body('NIS atau Password sudah terdaftar, gunakan nilai unik.')
                    ->danger()
                    ->send();
            } else {
                Notification::make()
                    ->title('Kesalahan Sistem')
                    ->body('Terjadi kesalahan saat memperbarui data siswa.')
                    ->danger()
                    ->send();
            }

            $this->halt();

            return $record;
        }
    }

    protected function afterSave(): void
    {
        // Notification::make()
        //     ->title('Perubahan Disimpan')
        //     ->body('Data siswa berhasil diperbarui.')
        //     ->success()
        //     ->send();
    }
}
