<?php

namespace App\Filament\Resources\PemilihanResource\Pages;

use App\Filament\Resources\PemilihanResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPemilihans extends ListRecords
{
    protected static string $resource = PemilihanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
