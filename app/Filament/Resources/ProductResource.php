<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Filament\Resources\ProductResource\RelationManagers;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-bars-4';
    protected static ?string $navigationGroup = 'Transaksi';

    protected static ?string $navigationLabel = 'Produk Jadi';
    protected static ?string $pluralModelLabel = 'Produk Jadi';

    public static function canViewAny(): bool
    {
        $role = auth()->user()->role;
        // Yang bisa lihat menu ini cuma admin, admin_dlh, dan pengrajin
        return in_array($role, ['admin', 'admin_dlh', 'pengrajin', 'admin_bank_sampah']);
    }

    public static function canCreate(): bool
    {
        // DLH dilarang bikin produk
        return auth()->user()->role !== 'admin_dlh';
    }

    public static function canEdit(\Illuminate\Database\Eloquent\Model $record): bool
    {
        // DLH dilarang ngedit produk
        return auth()->user()->role !== 'admin_dlh';
    }

    public static function canDelete(\Illuminate\Database\Eloquent\Model $record): bool
    {
        // DLH dilarang hapus produk
        return auth()->user()->role !== 'admin_dlh';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('user_id')
                ->label('Pemilik Produk (Pengrajin / Bank Sampah)')
                    // Filter biar yang muncul di pilihan cuma Pengrajin, Bank Sampah, atau Admin Utama
                    ->relationship(
                        name: 'user', 
                        titleAttribute: 'name',
                        modifyQueryUsing: fn (Builder $query) => $query->whereIn('role', ['pengrajin', 'admin_bank_sampah', 'admin'])
                    )
                ->searchable()
                ->required(),

            Forms\Components\TextInput::make('title')
                ->label('Nama Produk')
                ->required()
                ->maxLength(255),


            Forms\Components\Select::make('type')
                ->label('Jenis Penjualan')
                ->options([
                    'bahan_baku' => '📦 Bahan Baku (Besi, Plastik Mentah, dll)',
                    'produk_jadi' => '🎨 Produk Jadi (Kerajinan, Vas, Tas, dll)',
                ])
                ->default('produk_jadi')
                ->required(),

            Forms\Components\TextInput::make('price')
                ->label('Harga Jual (Rp)')
                ->numeric()
                ->required(),

            Forms\Components\TextInput::make('stock')
                ->label(fn (Forms\Get $get): string => 
                    $get('type') === 'bahan_baku' ? 'Stok Tersedia (Kg)' : 'Stok Tersedia (Pcs)'
                )
                ->numeric()
                // Biar bisa input koma pakai titik (misal 2.5)
                ->step(0.1) 
                // Jurus sakti: Suffix-nya berubah sesuai pilihan tipe!
                ->suffix(fn (Forms\Get $get): string => 
                    $get('type') === 'bahan_baku' ? 'Kg' : 'Pcs'
                )
                ->required(),

            Forms\Components\FileUpload::make('image_path')
                ->label('Foto Produk')
                ->disk('public')
                ->directory('products')
                ->image()
                ->required(),

            Forms\Components\Textarea::make('description')
                ->label('Deskripsi Produk')
                ->columnSpanFull()
                ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image_path')
                ->disk('public')
                ->label('Foto'),

                Tables\Columns\TextColumn::make('title')
                ->label('Nama Produk')
                ->searchable(),

                Tables\Columns\TextColumn::make('type')
                ->label('Kategori')
                ->badge()
                ->color(fn (string $state): string => match ($state) {
                    'bahan_baku' => 'warning', // Warna kuning buat mentahan
                    'produk_jadi' => 'success', // Warna hijau buat barang jadi
                    default => 'gray',
                })
                ->formatStateUsing(fn (string $state): string => match ($state) {
                    'bahan_baku' => '📦 Bahan Baku',
                    'produk_jadi' => '🎨 Produk Jadi',
                    default => $state,
                }),
                
                Tables\Columns\TextColumn::make('user.name')
                ->label('Pengrajin')
                ->searchable(),

                Tables\Columns\TextColumn::make('price')
                ->label('Harga')
                ->money('IDR')
                ->numeric(
                    decimalPlaces: 0, // Ini buat ngilangin angka .00 di belakang
                    decimalSeparator: ',',
                    thousandsSeparator: '.', // Ini ngubah koma jadi titik buat ribuan
                )
                ->prefix('Rp ')
                ->sortable(),
                Tables\Columns\TextColumn::make('stock')
                ->label('Stok')
                ->formatStateUsing(fn (string $state, $record): string => 
                    $record->type === 'bahan_baku' ? $state . ' Kg' : (int)$state . ' Pcs'
                )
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
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }


}
