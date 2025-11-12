<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SiswaResource\Pages;
use App\Models\Siswa;
use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Maatwebsite\Excel\Facades\Excel;
use Filament\Resources\Resource;
use Filament\Notifications\Notification;
use App\Exports\SiswaExport;
use App\Imports\SiswaImport;
use Illuminate\Support\Str;
use Illuminate\Database\QueryException;

class SiswaResource extends Resource
{
    protected static ?string $model = Siswa::class;

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';
    protected static ?string $navigationLabel = 'Siswa';
    protected static ?string $pluralModelLabel = 'Daftar Siswa';
    protected static ?string $modelLabel = 'Siswa';
    protected static ?string $navigationGroup = 'Manajemen Data';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Data Siswa')
                ->description('Pastikan data siswa diisi dengan benar.')
                ->schema([
                    Forms\Components\Select::make('tipe')
                        ->label('Tipe Siswa')
                        ->options([
                            'regular' => 'Regular (Login pakai Password)',
                            'mandiri' => 'Mandiri (Login pakai NIS)',
                        ])
                        ->required()
                        ->live(),

                    Forms\Components\TextInput::make('nis')
                        ->label('NIS (untuk Mandiri)')
                        ->maxLength(50)
                        ->visible(fn($get) => $get('tipe') === 'mandiri')
                        ->required(fn($get) => $get('tipe') === 'mandiri')
                        ->placeholder('Contoh: MANDIRI2025001'),

                    Forms\Components\TextInput::make('password')
                        ->label('Password (untuk Regular)')
                        ->maxLength(50)
                        ->visible(fn($get) => $get('tipe') === 'regular')
                        ->required(fn($get) => $get('tipe') === 'regular')
                        ->default(fn() => strtoupper(Str::random(6)))
                        ->placeholder('Contoh: A1B2C3')
                        ->helperText('Password login untuk siswa regular. Dibuat otomatis jika kosong.'),
                ])
                ->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->query(
                static::getEloquentQuery()->latest('created_at')
            )->columns([
                // Tables\Columns\TextColumn::make('id')
                //     ->label('ID')
                //     ->sortable(),

                Tables\Columns\TextColumn::make('no')
                    ->label('No')
                    ->getStateUsing(function ($record, $livewire, $rowLoop) {
                        $perPage = $livewire->getTableRecordsPerPage();
                        $currentPage = $livewire->getTablePage();
                        $index = $rowLoop->iteration;

                        return ($perPage * ($currentPage - 1)) + $index;
                    }),

                Tables\Columns\BadgeColumn::make('tipe')
                    ->label('Tipe')
                    ->colors([
                        'success' => 'regular',
                        'warning' => 'mandiri',
                    ])
                    ->icons([
                        'heroicon-o-key' => 'regular',
                        'heroicon-o-identification' => 'mandiri',
                    ])
                    ->sortable(),

                Tables\Columns\TextColumn::make('nis')
                    ->label('NIS (Mandiri)')
                    ->default('-')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('password')
                    ->label('Password (Regular)')
                    ->default('-')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable(),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('tipe')
                    ->label('Filter Tipe')
                    ->options([
                        'regular' => 'Regular',
                        'mandiri' => 'Mandiri',
                    ]),
            ])
            ->headerActions([
                Tables\Actions\Action::make('export')
                    ->label('Export Excel')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('success')
                    ->action(fn() => Excel::download(new SiswaExport, 'daftar-siswa.xlsx')),

                Tables\Actions\Action::make('import')
                    ->label('Import Excel')
                    ->icon('heroicon-o-arrow-up-tray')
                    ->color('info')
                    ->form([
                        Forms\Components\FileUpload::make('file')
                            ->label('Pilih File Excel')
                            ->required()
                            ->storeFiles(false)
                            ->acceptedFileTypes([
                                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                                'application/vnd.ms-excel',
                            ]),
                        // ->helperText('Format Header harus berisi kolom: tipe, nis, password'),

                        Forms\Components\Placeholder::make('download_template')
                            ->label('Contoh File')
                            ->content(new \Illuminate\Support\HtmlString(
                                '<a href="' . asset('storage/docs/format-excel-siswa.xlsx') . '" 
                    class="text-primary-600 hover:underline font-medium" 
                    target="_self">
                    📥 Download Sample Excel
                </a>'
                            )),
                    ])
                    ->action(function (array $data) {
                        try {
                            Excel::import(new \App\Imports\SiswaImport, $data['file']);

                            Notification::make()
                                ->title('Import berhasil')
                                ->body('Data siswa berhasil ditambahkan dari file Excel.')
                                ->success()
                                ->send();
                        } catch (\Illuminate\Database\QueryException $e) {
                            Notification::make()
                                ->title('Import gagal')
                                ->body('Ada NIS atau Password yang sudah terdaftar. Pastikan tidak ada duplikat.')
                                ->danger()
                                ->send();
                        } catch (\Exception $e) {
                            Notification::make()
                                ->title('Import gagal')
                                ->body('Terjadi kesalahan saat membaca file. Pastikan format Excel sesuai (tipe, nis, password).')
                                ->danger()
                                ->send();
                        }
                    }),

                Tables\Actions\Action::make('generate')
                    ->label('Generate Siswa Regular Massal')
                    ->icon('heroicon-o-sparkles')
                    ->color('warning')
                    ->form([
                        Forms\Components\TextInput::make('jumlah')
                            ->label('Jumlah Siswa')
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(10000)
                            ->required()
                            ->placeholder('Contoh: 2000'),
                    ])
                    ->action(function (array $data) {
                        $jumlah = (int) $data['jumlah'];
                        $records = [];
                        $totalBerhasil = 0;
                        $totalGagal = 0;

                        for ($i = 1; $i <= $jumlah; $i++) {
                            $records[] = [
                                'tipe' => 'regular',
                                'password' => strtoupper(Str::random(6)),
                                'created_at' => now(),
                                'updated_at' => now(),
                            ];

                            if ($i % 500 === 0 || $i === $jumlah) {
                                try {
                                    Siswa::insert($records);
                                    $totalBerhasil += count($records);
                                } catch (QueryException $e) {
                                    $totalGagal += count($records);
                                }
                                $records = [];
                            }
                        }

                        $msg = "Berhasil membuat {$totalBerhasil} siswa regular.";
                        if ($totalGagal > 0) {
                            $msg .= " {$totalGagal} gagal disimpan karena duplikat.";
                        }

                        Notification::make()
                            ->title('Generate Selesai 🚀')
                            ->body($msg)
                            ->success()
                            ->send();
                    }),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->paginationPageOptions([5, 10, 25, 50])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->label('Hapus Terpilih')
                        ->requiresConfirmation()
                        ->color('danger')
                        ->icon('heroicon-o-trash')
                        ->successNotificationTitle('Data siswa terpilih berhasil dihapus.'),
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
            'index' => Pages\ListSiswas::route('/'),
            'create' => Pages\CreateSiswa::route('/create'),
            'edit' => Pages\EditSiswa::route('/{record}/edit'),
        ];
    }
}
