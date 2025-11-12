<?php

namespace App\Filament\Resources;

use Filament\Forms;
use App\Models\User;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Notifications\Notification;
use App\Filament\Resources\UserResource\Pages;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-user';
    protected static ?string $navigationLabel = 'Admin';
    protected static ?string $pluralModelLabel = 'Daftar Admin';
    protected static ?string $modelLabel = 'Admin';
    protected static ?string $navigationGroup = 'Manajemen Data';
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Data Pengguna')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Nama Lengkap')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Masukkan nama pengguna'),

                        Forms\Components\TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->required()
                            ->maxLength(255)
                            ->placeholder('contoh: user@domain.com'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Keamanan')
                    ->schema([
                        Forms\Components\TextInput::make('password')
                            ->label('Password')
                            ->password()
                            ->helperText('Kosongkan jika tidak ingin mengubah password')
                            ->required(fn(string $context): bool => $context === 'create')
                            ->maxLength(255)
                            ->columnSpanFull()
                            ->dehydrateStateUsing(fn($state) => !empty($state) ? bcrypt($state) : null)
                            ->dehydrated(fn($state) => filled($state)),

                        // Forms\Components\DateTimePicker::make('email_verified_at')
                        //     ->label('Email Terverifikasi Pada')
                        //     ->default(now())
                        //     ->helperText('Tanggal dan waktu email diverifikasi.')
                        //     ->nullable()
                        //     ->columnSpanFull(),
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
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable()
                    ->icon('heroicon-o-user'),

                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->sortable()
                    ->icon('heroicon-o-envelope'),

                // Tables\Columns\TextColumn::make('email_verified_at')
                //     ->label('Email Diverifikasi')
                //     ->dateTime('d M Y H:i')
                //     ->sortable()
                //     ->placeholder('Belum diverifikasi'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([])
            ->actions([
                Tables\Actions\ViewAction::make()->label('Lihat'),
                Tables\Actions\EditAction::make()->label('Edit'),
                Tables\Actions\DeleteAction::make()
                    ->label('Hapus')
                    ->visible(fn($record) => User::count() > 1)
                    ->disabled(fn($record) => User::count() <= 1),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->label('Hapus Terpilih')
                        ->requiresConfirmation()
                        ->visible(fn() => User::count() > 1)
                        ->disabled(fn() => User::count() <= 1)
                        ->action(function ($records, $livewire) {
                            $total = User::count();
                            $akanDihapus = $records->count();

                            if ($total - $akanDihapus < 1) {
                                Notification::make()
                                    ->title('Tidak dapat menghapus semua admin')
                                    ->body('Minimal harus ada satu admin yang tersisa.')
                                    ->danger()
                                    ->send();

                                return;
                            }

                            $records->each->delete();

                            Notification::make()
                                ->title('Admin terpilih berhasil dihapus.')
                                ->success()
                                ->send();

                            $livewire->resetTable();
                        }),
                ])
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
