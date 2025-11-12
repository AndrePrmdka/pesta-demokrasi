<?php

namespace App\Filament\Resources\PemilihanResource\RelationManagers;

use Filament\Forms;
use Filament\Tables;
use Filament\Resources\RelationManagers\RelationManager;

class KandidatRelationManager extends RelationManager
{
    protected static string $relationship = 'kandidat';
    protected static ?string $title = 'Daftar Kandidat';

    public function form(Forms\Form $form): Forms\Form
    {
        return $form->schema([
            Forms\Components\FileUpload::make('foto')
                ->label('Foto Kandidat')
                ->directory('kandidat-foto')
                ->columnSpanFull()
                ->image()
                ->imageEditor()
                ->required(),

            Forms\Components\TextInput::make('nama')
                ->label('Nama Kandidat')
                ->required()
                ->maxLength(255),

            Forms\Components\TextInput::make('kelas')
                ->label('Kelas')
                ->placeholder('Contoh: XI IPA 2'),

            Forms\Components\TextInput::make('no_urut')
                ->label('No Urut')
                ->maxLength(255),

            Forms\Components\TextInput::make('jargon')
                ->label('Jargon / Slogan Kandidat')
                ->placeholder('Contoh: Bersama Membangun Sekolah Hebat!')
                ->maxLength(255),

            Forms\Components\Textarea::make('visi')
                ->label('Visi')
                ->columnSpanFull()
                ->rows(3)
                ->required(),

            Forms\Components\Repeater::make('misi')
                ->label('Misi')
                ->schema([
                    Forms\Components\TextInput::make('deskripsi')
                        ->label('Deskripsi')
                        ->placeholder('Tuliskan misi kandidat')
                        ->required(),
                ])
                ->defaultItems(1)
                ->columnSpanFull()
                ->addActionLabel('Tambah Misi'),

            Forms\Components\Repeater::make('pasangan')
                ->label('Pasangan')
                ->columnSpanFull()
                ->schema([
                    Forms\Components\FileUpload::make('foto')
                        ->label('Foto Pasangan')
                        ->required()
                        ->directory('kandidat-foto')
                        ->image(),
                    Forms\Components\TextInput::make('nama')
                        ->label('Nama Pasangan')
                        ->required(),
                    Forms\Components\TextInput::make('kelas')
                        ->label('Kelas')
                        ->nullable(),
                ])
                ->defaultItems(0)
                ->addActionLabel('Tambah Pasangan'),
        ]);
    }

    public function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('foto')
                    ->label('Foto')
                    ->circular(),

                Tables\Columns\TextColumn::make('nama')
                    ->label('Nama Kandidat')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('kelas')
                    ->label('Kelas')
                    ->sortable(),

                Tables\Columns\TextColumn::make('no_urut')
                    ->label('No Urut')
                    ->sortable(),

                Tables\Columns\TextColumn::make('jargon')
                    ->label('Jargon')
                    ->limit(40)
                    ->tooltip(fn($record) => $record->jargon)
                    ->icon('heroicon-o-megaphone')
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y'),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()->label('Tambah Kandidat'),
            ])
            ->actions([
                Tables\Actions\EditAction::make()->label('Edit'),
                Tables\Actions\DeleteAction::make()->label('Hapus'),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make()->label('Hapus Terpilih'),
            ]);
    }
}
