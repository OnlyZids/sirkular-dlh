<?php

namespace App\Filament\Resources;

use App\Filament\Resources\WasteBankResource\Pages;
use App\Filament\Resources\WasteBankResource\RelationManagers;
use App\Models\WasteBank;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Repeater;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;


class WasteBankResource extends Resource
{
    protected static ?string $model = WasteBank::class;

    protected static ?string $navigationIcon = 'heroicon-o-inbox-stack';
    protected static ?string $navigationGroup = 'Waste';

    protected static ?string $navigationLabel = 'Bank Sampah';
    protected static ?string $pluralModelLabel = 'Bank Sampah';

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
            Forms\Components\Select::make('admin_id')
                ->label('Pilih Admin yang Menjaga')
                ->relationship('admin', 'name')
            
                ->relationship(
                    name: 'admin', 
                    titleAttribute: 'name',
                    modifyQueryUsing: fn (Builder $query) => $query->where('role', 'admin_bank_sampah')
                )
                ->searchable()
                ->required(),
            Forms\Components\TextInput::make('name')
                ->label('Nama Bank Sampah (Misal: BS Tunas Harapan)')
                ->required()
                ->maxLength(255),

            Forms\Components\Textarea::make('address')
                ->label('Alamat Lengkap')
                ->required()
                ->columnSpanFull(),

            // Tiga Input Baru & Modifikasi di Bawah Ini
            Forms\Components\TextInput::make('latitude')
                ->label('Latitude (Titik Koordinat Y, contoh: -7.9135)')
                ->maxLength(255),

            Forms\Components\TextInput::make('longitude')
                ->label('Longitude (Titik Koordinat X, contoh: 113.8222)')
                ->maxLength(255),

            Forms\Components\TextInput::make('operating_hours')
                ->label('Jam Operasional (Misal: Senin-Jumat 08.00-15.00)')
                ->maxLength(255),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Nama Bank Sampah')->searchable(),
                Tables\Columns\TextColumn::make('admin.name')->label('Nama Admin'),
                Tables\Columns\TextColumn::make('address')->label('Alamat')->limit(50),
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
            'index' => Pages\ListWasteBanks::route('/'),
            'create' => Pages\CreateWasteBank::route('/create'),
            'edit' => Pages\EditWasteBank::route('/{record}/edit'),
        ];
    }
}
