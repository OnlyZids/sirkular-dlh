<?php

namespace App\Filament\Resources;

use App\Filament\Resources\WasteCategoryResource\Pages;
use App\Filament\Resources\WasteCategoryResource\RelationManagers;
use App\Models\WasteCategory;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;

class WasteCategoryResource extends Resource
{
    protected static ?string $model = WasteCategory::class;

    protected static ?string $navigationIcon = 'heroicon-o-inbox-arrow-down';
    protected static ?string $navigationGroup = 'Waste';

    protected static ?string $navigationLabel = 'Kategori Sampah';
    protected static ?string $pluralModelLabel = 'Kategori Sampah';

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
               TextInput::make('name')
                ->label('Nama Sampah (Misal: Botol Plastik PET)')
                ->required()
                ->maxLength(255),
                
            TextInput::make('price_per_kg')
                ->label('Harga per Kg (Rp)')
                ->numeric()
                ->required(),

            FileUpload::make('image_path')
                ->label('Foto Jenis Sampah')
                ->image()
                ->directory('waste-categories'), // akan tersimpan di folder storage/app/public/waste-categories

            Textarea::make('description')
                ->label('Deskripsi Singkat')
                ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image_path')
                ->label('Foto'),

            TextColumn::make('name')
                ->label('Jenis Sampah')
                ->searchable(),

            TextColumn::make('price_per_kg')
                ->numeric(
                    decimalPlaces: 0, // Ini buat ngilangin angka .00 di belakang
                    decimalSeparator: ',',
                    thousandsSeparator: '.', // Ini ngubah koma jadi titik buat ribuan
                )
                ->prefix('Rp ') // Tambahin tulisan Rp spasi di depannya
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
            'index' => Pages\ListWasteCategories::route('/'),
            'create' => Pages\CreateWasteCategory::route('/create'),
            'edit' => Pages\EditWasteCategory::route('/{record}/edit'),
        ];
    }
}
