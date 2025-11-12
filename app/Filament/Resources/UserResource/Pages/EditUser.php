<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use App\Models\User;
use Filament\Notifications\Notification;
use Illuminate\Database\QueryException;
use Illuminate\Database\Eloquent\Model;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->visible(fn() => User::count() > 1),
        ];
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        try {
            $record->update($data);
            return $record;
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

            return $record;
        }
    }
}
