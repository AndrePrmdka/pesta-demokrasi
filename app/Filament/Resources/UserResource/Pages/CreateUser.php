<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;
use Illuminate\Database\QueryException;
use Illuminate\Database\Eloquent\Model;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        try {
            return static::getModel()::create($data);
        } catch (QueryException $e) {
            if (str_contains($e->getMessage(), 'Duplicate entry')) {
                Notification::make()
                    ->title('Gagal Menyimpan')
                    ->body('Email sudah terdaftar, silakan gunakan email lain.')
                    ->danger()
                    ->send();
            } else {
                Notification::make()
                    ->title('Kesalahan Sistem')
                    ->body('Terjadi kesalahan saat menyimpan data.')
                    ->danger()
                    ->send();
            }

            $this->halt();

            return new (static::getModel());
        }
    }
}
