<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RewardResource\Pages;
use App\Filament\Resources\RewardResource\RelationManagers;
use App\Models\Reward;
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
use Filament\Tables\Columns\ImageColumn;
use Filament\Forms\Components\FileUpload;

class RewardResource extends Resource
{
    protected static ?string $model = Reward::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'Reward';

    protected static ?string $navigationLabel = 'Reward';
    protected static ?string $pluralModelLabel = 'Reward';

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
            ->label('Nama Reward (Misal: Beras 1Kg)')
            ->required(),

        Forms\Components\Select::make('type')
            ->label('Jenis Reward')
            ->options([
                'sembako' => 'Sembako',
                'e-money' => 'Saldo E-Money (GoPay/Dana)',
                'cash' => 'Uang Tunai',
            ])
            ->required(),

        Forms\Components\TextInput::make('price_in_rupiah')
            ->label('Nilai Tukar dalam Rupiah')
            ->numeric()
            ->required(),

        Forms\Components\FileUpload::make('image_path')
            ->label('Foto Reward')
            ->disk('public')
            ->directory('rewards')
            ->image(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image_path')
                ->label('Foto')
                ->disk('public'),
                
                Tables\Columns\TextColumn::make('name')
                ->label('Nama Reward')
                ->searchable(),

                Tables\Columns\TextColumn::make('type')
                ->label('Kategori')
                ->badge(),

                Tables\Columns\TextColumn::make('price_in_rupiah')
                ->label('Nilai Tukar')
                ->numeric(
                    decimalPlaces: 0,
                    decimalSeparator: ',',
                    thousandsSeparator: '.',
                )
                ->prefix('Rp ')
                ->sortable(),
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
            'index' => Pages\ListRewards::route('/'),
            'create' => Pages\CreateReward::route('/create'),
            'edit' => Pages\EditReward::route('/{record}/edit'),
        ];
    }
}
