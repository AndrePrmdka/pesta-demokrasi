<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KandidatResource\Pages;
use App\Models\Kandidat;
use App\Models\Pemilihan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class KandidatResource extends Resource
{
    protected static ?string $model = Kandidat::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $navigationLabel = 'Kandidat';
    protected static ?string $pluralModelLabel = 'Daftar Kandidat';
    protected static ?string $modelLabel = 'Kandidat';
    protected static ?int $navigationSort = 2;
    protected static ?string $navigationGroup = 'Pemilihan';

    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Data Kandidat')
                ->description('Lengkapi data kandidat utama.')
                ->schema([
                    Forms\Components\FileUpload::make('foto')
                        ->label('Foto Kandidat')
                        ->image()
                        ->imageEditor()
                        ->directory('kandidat-foto')
                        ->required()
                        ->columnSpanFull(),

                    Forms\Components\TextInput::make('nama')
                        ->label('Nama Kandidat')
                        ->required()
                        ->maxLength(255),

                    Forms\Components\TextInput::make('no_urut')
                        ->label('No Urut')
                        ->maxLength(100),

                    Forms\Components\TextInput::make('kelas')
                        ->label('Kelas')
                        ->maxLength(255),

                    Forms\Components\Select::make('pemilihan_id')
                        ->label('Jenis Pemilihan')
                        ->relationship('pemilihan', 'nama')
                        ->required()
                        ->preload()
                        ->searchable(),
                ])
                ->columns(2),

            Forms\Components\Section::make('Visi & Misi')
                ->schema([
                    Forms\Components\Textarea::make('visi')
                        ->label('Visi')
                        ->required()
                        ->rows(3)
                        ->placeholder('Tuliskan visi kandidat')
                        ->columnSpanFull(),

                    Forms\Components\Repeater::make('misi')
                        ->label('Misi')
                        ->schema([
                            Forms\Components\TextInput::make('deskripsi')
                                ->label('Deskripsi Misi')
                                ->required()
                                ->placeholder('Tuliskan misi kandidat'),
                        ])
                        ->minItems(1)
                        ->addActionLabel('Tambah Misi')
                        ->columnSpanFull(),
                ]),

            Forms\Components\Section::make('Pasangan Kandidat (Opsional)')
                ->description('Tambahkan pasangan seperti Wakil Ketua jika ada.')
                ->schema([
                    Forms\Components\Repeater::make('pasangan')
                        ->label('Pasangan')
                        ->schema([
                            Forms\Components\FileUpload::make('foto')
                                ->label('Foto Pasangan')
                                ->image()
                                ->imageEditor()
                                ->directory('kandidat-foto'),

                            Forms\Components\TextInput::make('nama')
                                ->label('Nama Pasangan')
                                ->required()
                                ->maxLength(255),

                            Forms\Components\TextInput::make('no_urut')
                                ->label('No Urut')
                                ->default('Wakil Ketua')
                                ->maxLength(100),

                            Forms\Components\TextInput::make('kelas')
                                ->label('Kelas')
                                ->maxLength(255),
                        ])
                        ->orderable()
                        ->addActionLabel('Tambah Pasangan')
                        ->collapsed(false)
                        ->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->query(
                static::getEloquentQuery()->latest('created_at')
            )
            ->columns([
                Tables\Columns\ImageColumn::make('foto')
                    ->label('Foto')
                    ->circular(),

                Tables\Columns\TextColumn::make('nama')
                    ->label('Nama')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('no_urut')
                    ->label('No Urut')
                    ->sortable()
                    ->badge(),

                Tables\Columns\TextColumn::make('kelas')
                    ->label('Kelas')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('pemilihan.nama')
                    ->label('Pemilihan')
                    ->badge()
                    ->color('primary')
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('pemilihan_id')
                    ->label('Filter Berdasarkan Pemilihan')
                    ->options(Pemilihan::pluck('nama', 'id')->toArray()),
            ])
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
        return [];
    }

    public static function getPages(): array
    {
        return [
            // 'index' => Pages\ListKandidats::route('/'),
            // 'create' => Pages\CreateKandidat::route('/create'),
            // 'edit' => Pages\EditKandidat::route('/{record}/edit'),
        ];
    }
}
