<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TransactionResource\Pages;
use App\Filament\Resources\TransactionResource\RelationManagers;
use App\Models\Transaction;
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
use Filament\Forms\Get;
use Filament\Forms\Set;
use App\Models\WasteCategory;

class TransactionResource extends Resource
{
    protected static ?string $model = Transaction::class;

    protected static ?string $navigationIcon = 'heroicon-o-arrow-up-right';
    protected static ?string $navigationGroup = 'Transaksi';

    protected static ?string $navigationLabel = 'Setoran Warga';
    protected static ?string $pluralModelLabel = 'Setoran Warga';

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


    public static function canViewAny(): bool
    {
        $role = auth()->user()->role;
        // Yang bisa lihat menu setor sampah cuma bos dan admin bank sampah
        return in_array($role, ['admin', 'admin_dlh', 'admin_bank_sampah']);
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Data Transaksi')
                ->schema([
                    TextInput::make('transaction_code')
                        ->label('Kode Transaksi')
                        ->default('TRX-' . strtoupper(uniqid())) // Bikin kode otomatis
                        ->readOnly()
                        ->required(),
                        
                    Select::make('user_id')
                        ->label('Nama Warga')
                        ->relationship('user', 'name') // Otomatis narik data dari tabel users
                        ->searchable()
                        ->required(),

                    Select::make('waste_bank_id')
                        ->label('Lokasi Bank Sampah')
                        ->relationship('wasteBank', 'name')
                        ->required(),

                    Select::make('status')
                        ->options([
                            'pending' => 'Pending (Belum Disetor)',
                            'verified' => 'Verified (Sedang Ditimbang)',
                            'completed' => 'Completed (Selesai/Saldo Masuk)',
                        ])
                        ->default('pending')
                        ->required(),
                ])->columns(2),

            // BAGIAN 2: Detail Sampah (Ini yang ngisi tabel transaction_details!)
            Forms\Components\Section::make('Detail Sampah yang Disetor')
                ->schema([
                    Repeater::make('transactionDetails')
                    ->relationship('transactionDetails')
                        ->schema([
                            Select::make('waste_category_id') // Jenis Sampah
                                ->label('Jenis Sampah')
                                ->options(WasteCategory::query()->pluck('name', 'id'))
                                ->required()
                                ->live() 
                                ->afterStateUpdated(function (Get $get, Set $set, $state) {
                                    $hargaPerKg = WasteCategory::find($state)?->price_per_kg ?? 0;
                                    $berat = (float) $get('weight_kg') ?? 0; // UBAH JADI weight_kg
                                    $subtotal = $berat * $hargaPerKg;
                                    $set('subtotal_price', $subtotal); // UBAH JADI subtotal_price

                                    $items = $get('../../transactionDetails') ?? [];
                                    $totalBerat = 0;
                                    $totalUang = 0;
                                    foreach ($items as $item) {
                                        $totalBerat += (float) ($item['weight_kg'] ?? 0);
                                        $totalUang += (float) ($item['subtotal_price'] ?? 0);
                                    }
                                    $set('../../total_weight', $totalBerat);
                                    $set('../../total_value', $totalUang);
                                }),

                            TextInput::make('weight_kg') // UBAH JADI weight_kg
                                ->label('Berat (Kg)')
                                ->numeric()
                                ->required()
                                ->live(onBlur: true) 
                                ->afterStateUpdated(function (Get $get, Set $set, $state) {
                                    $hargaPerKg = WasteCategory::find($get('waste_category_id'))?->price_per_kg ?? 0;
                                    $berat = (float) $state ?? 0;
                                    $subtotal = $berat * $hargaPerKg;
                                    $set('subtotal_price', $subtotal); // UBAH JADI subtotal_price

                                    $items = $get('../../transactionDetails') ?? [];
                                    $totalBerat = 0;
                                    $totalUang = 0;
                                    foreach ($items as $item) {
                                        $totalBerat += (float) ($item['weight_kg'] ?? 0);
                                        $totalUang += (float) ($item['subtotal_price'] ?? 0);
                                    }
                                    $set('../../total_weight', $totalBerat);
                                    $set('../../total_value', $totalUang);
                                }),

                            TextInput::make('subtotal_price') // UBAH JADI subtotal_price
                                ->label('Subtotal Harga (Rp)')
                                ->numeric()
                                ->readOnly(),
                        ])
                        ->live() 
                        ->afterStateUpdated(function (Get $get, Set $set) {
                            $details = $get('transactionDetails') ?? [];
                            $totalBerat = 0;
                            $totalUang = 0;

                            foreach ($details as $item) {
                                $totalBerat += (float) ($item['weight_kg'] ?? 0); // UBAH JADI weight_kg
                                $totalUang += (float) ($item['subtotal_price'] ?? 0); // UBAH JADI subtotal_price
                            }

                            $set('total_weight', $totalBerat); 
                            $set('total_value', $totalUang);   
                        }),
                ]),
                        
            // BAGIAN 3: Total Akhir
            Forms\Components\Section::make('Total')
                ->schema([
                    TextInput::make('total_weight')
                        ->label('Total Keseluruhan Berat (Kg)')
                        ->numeric()
                        ->readOnly(),

                    TextInput::make('total_value')
                        ->label('Total Uang Didapat (Rp)')
                        ->numeric()
                        ->readOnly(),
                ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('transaction_code')
                ->label('Kode TRX')
                ->searchable(),
                
            TextColumn::make('user.name')
                ->label('Warga')
                ->searchable(),
                
            TextColumn::make('wasteBank.name')
                ->label('Bank Sampah'),

            TextColumn::make('total_weight')
                ->label('Total (Kg)')
                ->suffix(' kg'),

            TextColumn::make('total_value')
                ->label('Total (Rp)')
                 ->money('IDR')
                ->numeric(
                    decimalPlaces: 0, // Ini buat ngilangin angka .00 di belakang
                    decimalSeparator: ',',
                    thousandsSeparator: '.', // Ini ngubah koma jadi titik buat ribuan
                )
                ->prefix('Rp ') // Tambahin tulisan Rp spasi di depannya
                ->sortable(),

            TextColumn::make('status')
                ->badge()
                ->color(fn (string $state): string => match ($state) {
                    'pending' => 'warning',
                    'verified' => 'info',
                    'completed' => 'success',
                }),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\ViewAction::make(),
                Tables\Actions\DeleteAction::make(),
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
            'index' => Pages\ListTransactions::route('/'),
            'create' => Pages\CreateTransaction::route('/create'),
            'edit' => Pages\EditTransaction::route('/{record}/edit'),
        ];
    }
}
