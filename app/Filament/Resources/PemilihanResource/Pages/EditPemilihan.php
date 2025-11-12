<?php

namespace App\Filament\Resources\PemilihanResource\Pages;

use App\Filament\Resources\PemilihanResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPemilihan extends EditRecord
{
    protected static string $resource = PemilihanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
