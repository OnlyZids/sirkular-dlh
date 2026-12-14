<?php

namespace App\Filament\Resources;

use Illuminate\Support\Facades\Hash;
use App\Filament\Resources\UserResource\Pages;
use App\Filament\Resources\UserResource\RelationManagers;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-circle';
    protected static ?string $navigationGroup = 'User Management';

    protected static ?string $navigationLabel = 'User';
    protected static ?string $pluralModelLabel = 'User';

    public static function canViewAny(): bool
    {
        $role = auth()->user()->role;
        // Cuma Bos besar yang boleh kelola master data
        return in_array($role, ['admin', 'admin_dlh']);
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                ->label('Nama Lengkap')
                ->required()
                ->maxLength(255),

            Forms\Components\TextInput::make('email')
                ->label('Email')
                ->email()
                ->required()
                ->maxLength(255),

            Forms\Components\TextInput::make('password')
                ->label('Password')
                ->password()
                ->dehydrateStateUsing(fn ($state) => Hash::make($state))
                ->dehydrated(fn ($state) => filled($state))
                ->required(fn (string $context): bool => $context === 'create'),

            Forms\Components\TextInput::make('phone')
                ->label('Nomor HP/WhatsApp')
                ->tel()
                ->maxLength(255),

            Forms\Components\Textarea::make('address')
                ->label('Alamat Lengkap')
                ->columnSpanFull(),

            Forms\Components\Select::make('role')
                ->label('Hak Akses (Role)')
                ->options([
                    'admin' => 'Super Admin',
                    'warga' => 'Warga (Penabung Sampah)',
                    'pengrajin' => 'Pengrajin (Penjual Daur Ulang)',
                    'admin_bank_sampah' => 'Admin Bank Sampah',
                    'admin_dlh' => 'Admin Dinas Lingkungan Hidup',
                ])
                ->default('warga')
                ->native(false)
                ->searchable()
                ->required(),

            Forms\Components\TextInput::make('wallet_balance')
                ->label('Saldo Dompet (Rp)')
                ->numeric()
                ->default(0)
                ->readOnly(), // Saldo cuma bisa nambah dari transaksi, biar aman
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
            Tables\Columns\TextColumn::make('name')->label('Nama')->searchable(),
            Tables\Columns\TextColumn::make('email')->label('Email')->searchable(),
            Tables\Columns\TextColumn::make('role')
                ->label('Role')
                ->badge()
                ->color(fn (string $state): string => match ($state) {
                    'admin','admin_dlh' => 'danger',
                    'admin_bank_sampah' => 'warning',
                    'pengrajin' => 'info',
                    'warga' => 'success',
                }),
            Tables\Columns\TextColumn::make('wallet_balance')
                ->label('Saldo Dompet')
                ->money('IDR')
                ->numeric(
                    decimalPlaces: 0, // Ini buat ngilangin angka .00 di belakang
                    decimalSeparator: ',',
                    thousandsSeparator: '.', // Ini ngubah koma jadi titik buat ribuan
                )
                ->prefix('Rp ') // Tambahin tulisan Rp spasi di depannya
                ->sortable(),
        ])
        ->filters([
            Tables\Filters\SelectFilter::make('role')
                ->options([
                    'warga' => 'Warga',
                    'pengrajin' => 'Pengrajin',
                    'admin_bank_sampah' => 'Admin Bank Sampah',
                    'admin_dlh' => 'Admin DLH',
                ]),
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
