<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PemilihanResource\Pages;
use App\Models\Pemilihan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PemilihanResource extends Resource
{
    protected static ?string $model = Pemilihan::class;

    protected static ?string $navigationLabel = 'Pemilihan';
    protected static ?string $pluralLabel = 'Daftar Pemilihan';
    protected static ?string $label = 'Pemilihan';
    protected static ?string $navigationIcon = 'heroicon-o-trophy';
    protected static ?string $navigationGroup = 'Manajemen Data';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Informasi Pemilihan')
                ->description('Atur detail pemilihan seperti OSIS, IPNU, IPPNU, dll.')
                ->schema([
                    Forms\Components\TextInput::make('nama')
                        ->label('Nama Pemilihan')
                        ->required()
                        ->maxLength(255)
                        ->placeholder('Contoh: Pemilihan Ketua OSIS 2025'),

                    Forms\Components\TextInput::make('periode')
                        ->label('Periode')
                        ->maxLength(255)
                        ->required()
                        ->placeholder('Contoh: 2025/2026'),

                    Forms\Components\DateTimePicker::make('dibuka_pada')
                        ->label('Tanggal Dibuka')
                        ->required()
                        ->seconds(false),

                    Forms\Components\DateTimePicker::make('ditutup_pada')
                        ->label('Tanggal Ditutup')
                        ->required()
                        ->seconds(false),
                ])
                ->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->query(
                static::getEloquentQuery()->latest('created_at')
            )
            ->columns([
                Tables\Columns\TextColumn::make('nama')
                    ->label('Nama Pemilihan')
                    ->searchable()
                    ->sortable()
                    ->icon('heroicon-o-trophy'),

                Tables\Columns\TextColumn::make('periode')
                    ->label('Periode')
                    ->searchable()
                    ->icon('heroicon-o-calendar'),

                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->sortable()
                    ->getStateUsing(function ($record) {
                        if (!$record->dibuka_pada || !$record->ditutup_pada) {
                            return 'Belum Dijadwalkan';
                        }
                        if (now()->lt($record->dibuka_pada)) {
                            return 'Belum Dibuka';
                        }
                        if (now()->between($record->dibuka_pada, $record->ditutup_pada)) {
                            return 'Sedang Berlangsung';
                        }
                        return 'Telah Berakhir';
                    })
                    ->color(function ($record) {
                        if (!$record->dibuka_pada || !$record->ditutup_pada) {
                            return 'gray';
                        }
                        if (now()->lt($record->dibuka_pada)) {
                            return 'warning';
                        }
                        if (now()->between($record->dibuka_pada, $record->ditutup_pada)) {
                            return 'success';
                        }
                        return 'danger';
                    }),

                Tables\Columns\TextColumn::make('dibuka_pada')
                    ->label('Dibuka')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->icon('heroicon-o-clock'),

                Tables\Columns\TextColumn::make('ditutup_pada')
                    ->label('Ditutup')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->icon('heroicon-o-clock'),

                Tables\Columns\TextColumn::make('kandidat_count')
                    ->label('Jumlah Kandidat')
                    ->counts('kandidat')
                    ->badge()
                    ->color('primary')
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat Pada')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Terakhir Diubah')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([])
            ->actions([
                Tables\Actions\ViewAction::make()->label('Lihat'),
                Tables\Actions\EditAction::make()->label('Edit'),
                Tables\Actions\DeleteAction::make()->label('Hapus'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()->label('Hapus Terpilih'),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            \App\Filament\Resources\PemilihanResource\RelationManagers\KandidatRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPemilihans::route('/'),
            'create' => Pages\CreatePemilihan::route('/create'),
            'edit' => Pages\EditPemilihan::route('/{record}/edit'),
        ];
    }

    public static function canCreate(): bool
    {
        return true;
    }
}
