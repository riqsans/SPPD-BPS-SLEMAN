<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Hash;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    // Mengatur ikon navigasi untuk menu pengguna
    protected static ?string $navigationIcon = 'heroicon-o-users';

    // Mengelompokkan menu di bawah 'Manajemen Pengguna'
    protected static ?string $navigationGroup = 'Manajemen Pengguna';

    /**
     * Membatasi akses hanya untuk pengguna dengan role 'admin'
     * Bagian dari fitur keamanan SPPD BPS Sleman
     */
    public static function canAccess(): bool
    {
        return auth()->user()->hasRole('admin');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // Input untuk nama lengkap pengguna
                Forms\Components\TextInput::make('name')
                    ->label('Nama')
                    ->required()
                    ->maxLength(255),
                
                // Input untuk email pengguna
                Forms\Components\TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->required()
                    ->maxLength(255),

                // Input password, dienkripsi otomatis dan hanya wajib saat pembuatan
                Forms\Components\TextInput::make('password')
                    ->label('Password')
                    ->password()
                    ->required(fn (string $context): bool => $context === 'create')
                    ->dehydrated(fn ($state) => filled($state))
                    ->dehydrateStateUsing(fn ($state) => Hash::make($state)),

                // Input Nomor Induk Pegawai (NIP), harus unik di tabel users
                Forms\Components\TextInput::make('nip')
                    ->label('NIP')
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),

                // Input jabatan pegawai BPS
                Forms\Components\TextInput::make('jabatan')
                    ->label('Jabatan')
                    ->maxLength(255),

                // Input pangkat dan golongan pegawai
                Forms\Components\TextInput::make('pangkat_golongan')
                    ->label('Pangkat/Golongan')
                    ->maxLength(255),

                // Input unit kerja, dengan default value BPS Sleman
                Forms\Components\TextInput::make('unit_kerja')
                    ->label('Unit Kerja')
                    ->default('BPS Kabupaten Sleman')
                    ->maxLength(255),

                // Pilihan role menggunakan relasi spatie permission
                Forms\Components\Select::make('roles')
                    ->label('Role')
                    ->relationship('roles', 'name')
                    ->multiple()
                    ->preload(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                // Menampilkan nama di tabel
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                
                // Menampilkan email di tabel
                Tables\Columns\TextColumn::make('email')
                    ->searchable(),

                // Menampilkan NIP di tabel
                Tables\Columns\TextColumn::make('nip')
                    ->searchable(),

                // Menampilkan roles pengguna dalam bentuk badge (Spatie permission)
                Tables\Columns\TextColumn::make('roles.name')
                    ->badge()
                    ->label('Roles')
                    ->searchable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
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
