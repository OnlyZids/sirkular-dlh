<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrderResource\Pages;
use App\Filament\Resources\OrderResource\RelationManagers;
use App\Models\Order;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';
    protected static ?string $navigationGroup = 'Transaksi';

    protected static ?string $navigationLabel = 'Pesanan Warga';
    protected static ?string $pluralModelLabel = 'Pesanan Warga';

    public static function canViewAny(): bool
    {
        $role = auth()->user()->role;
        return in_array($role, ['admin', 'admin_dlh', 'pengrajin', 'admin_bank_sampah']);
    }

    public static function canCreate(): bool
    {
        return auth()->user()->role !== 'admin_dlh';
    }

    public static function canEdit(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return auth()->user()->role !== 'admin_dlh';
    }

    public static function canDelete(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return auth()->user()->role !== 'admin_dlh';
    }

    public static function form(Form $form): Form
    {
        return $form
          ->schema([
            // KOTAK 1: DETAIL PESANAN
            Forms\Components\Section::make('Informasi Pesanan')
                ->schema([
                    Forms\Components\Select::make('user_id')
                        ->label('Akun Pembeli')
                        ->relationship('user', 'name')
                        ->searchable()
                        ->required(),

                    Forms\Components\Select::make('product_id')
                        ->label('Produk')
                        ->relationship('product', 'title')
                        ->searchable()
                        ->live()
                        ->required()
                        ->afterStateUpdated(function ($state, Forms\Set $set, Forms\Get $get) {
                            $product = \App\Models\Product::find($state);
                            if ($product) {
                                $set('price_temp', $product->price);
                                $qty = $get('quantity') ?? 1;
                                $set('total_price', $product->price * $qty);
                            } else {
                                $set('price_temp', 0);
                                $set('total_price', 0);
                            }
                        }),

                    Forms\Components\TextInput::make('quantity')
                        ->label('Jumlah (Qty)')
                        ->numeric()
                        ->default(1)
                        ->live(debounce: 500)
                        ->required()
                        ->minValue(1)
                        ->afterStateUpdated(function ($state, Forms\Set $set, Forms\Get $get) {
                            $price = $get('price_temp') ?? 0;
                            $set('total_price', $state * $price);
                        }),

                    Forms\Components\Hidden::make('price_temp'),

                    Forms\Components\TextInput::make('total_price')
                        ->label('Total Bayar (Rp)')
                        ->numeric()
                        ->prefix('Rp')
                        ->readOnly()
                        ->required(),

                    // INI DIA OTAK BAGI HASILNYA BRO!
                    Forms\Components\Select::make('status')
                        ->label('Status Pesanan')
                        ->options([
                            'pending' => '⏳ Pending (Menunggu Pembayaran)',
                            'cod' => '🚚 COD (Bayar ke Kurir)',
                            'paid' => '💳 Paid (Sudah Bayar Online)',
                            'shipped' => '📦 Shipped (Sedang Dikirim)',
                            'completed' => '✅ Completed (Selesai)',
                            'cancelled' => '❌ Cancelled (Dibatalkan)',
                        ])
                        ->default('pending')
                        ->live() // Wajib dihidupkan biar nangkep klik admin
                        ->afterStateUpdated(function ($state, $old, ?\App\Models\Order $record) {
                            // Kalau admin ngubah status dari yang lain jadi 'completed'
                            if ($record && $state === 'completed' && $old !== 'completed') {
                                
                                // Cari produknya
                                $product = \App\Models\Product::find($record->product_id);
                                
                                // Kalau ketemu, cari ID pemiliknya (bisa user_id atau pengrajin_id)
                                if ($product) {
                                    $idPemilik = $product->user_id ?? $product->pengrajin_id;
                                    
                                    if ($idPemilik) {
                                        $pengrajin = \App\Models\User::find($idPemilik);
                                        
                                        // Transfer saldonya otomatis!
                                        if ($pengrajin) {
                                            $pengrajin->increment('wallet_balance', $record->total_price);
                                        }
                                    }
                                }
                            }
                        })
                        ->required(),
                ])->columns(2),

            // KOTAK 2: DETAIL PENGIRIMAN
            Forms\Components\Section::make('Informasi Pengiriman')
                ->schema([
                    Forms\Components\TextInput::make('recipient_name')
                        ->label('Nama Penerima')
                        ->required(),

                    Forms\Components\TextInput::make('phone')
                        ->label('No. WhatsApp / HP')
                        ->tel()
                        ->required(),

                    Forms\Components\TextInput::make('payment_method')
                        ->label('Metode Pembayaran')
                        ->readOnly(),

                    Forms\Components\Textarea::make('address')
                        ->label('Alamat Lengkap')
                        ->columnSpanFull()
                        ->required(),
                ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tanggal')
                    ->date()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('recipient_name')
                    ->label('Penerima')
                    ->searchable(),
                
                Tables\Columns\TextColumn::make('phone')
                    ->label('No. WA')
                    ->searchable(),

                Tables\Columns\TextColumn::make('product.title')
                    ->label('Produk')
                    ->limit(20)
                    ->searchable(),

                Tables\Columns\TextColumn::make('quantity')
                    ->label('Qty')
                    ->alignCenter(),

                Tables\Columns\TextColumn::make('total_price')
                    ->label('Total Bayar')
                    ->money('IDR')
                    ->numeric(decimalPlaces: 0, decimalSeparator: ',', thousandsSeparator: '.')
                    ->prefix('Rp ')
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('payment_method')
                    ->label('Tipe Bayar')
                    ->badge()
                    ->color('gray'),

                Tables\Columns\TextColumn::make('address')
                    ->label('Alamat')
                    ->limit(30),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'cod' => 'warning',
                        'paid' => 'info',
                        'shipped' => 'primary',
                        'completed' => 'success',
                        'cancelled' => 'danger',
                        default => 'secondary',
                    }),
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
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
            'create' => Pages\CreateOrder::route('/create'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
        ];
    }
}