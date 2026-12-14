<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RewardRedemptionResource\Pages;
use App\Models\RewardRedemption;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class RewardRedemptionResource extends Resource
{
    protected static ?string $model = RewardRedemption::class;

    protected static ?string $navigationIcon = 'heroicon-o-gift';
    protected static ?string $navigationGroup = 'Reward';
    protected static ?string $navigationLabel = 'Penukaran Reward';
    protected static ?string $pluralModelLabel = 'Penukaran Reward';
    protected static ?int $navigationSort = 2;

    public static function canViewAny(): bool
    {
        return in_array(auth()->user()->role, ['admin', 'admin_dlh', 'admin_bank_sampah'], true);
    }

    // Data dibuat oleh warga lewat situs; admin hanya menandai sudah diambil
    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return false;
    }

    public static function canDelete(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return false;
    }

    public static function form(Form $form): Form
    {
        return $form->schema([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('code')
                    ->label('Kode')
                    ->weight('bold')
                    ->copyable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('user.name')
                    ->label('Warga')
                    ->searchable(),

                Tables\Columns\TextColumn::make('reward_name')
                    ->label('Reward')
                    ->searchable(),

                Tables\Columns\TextColumn::make('amount')
                    ->label('Nilai')
                    ->numeric(decimalPlaces: 0, decimalSeparator: ',', thousandsSeparator: '.')
                    ->prefix('Rp ')
                    ->alignEnd(),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => $state === 'claimed' ? 'Sudah diambil' : 'Menunggu diambil')
                    ->color(fn (string $state): string => $state === 'claimed' ? 'success' : 'warning'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Ditukar')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options(['pending' => 'Menunggu diambil', 'claimed' => 'Sudah diambil']),
            ])
            ->actions([
                Tables\Actions\Action::make('claim')
                    ->label('Tandai sudah diambil')
                    ->icon('heroicon-m-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (RewardRedemption $record): bool => $record->status === 'pending')
                    ->action(function (RewardRedemption $record) {
                        $record->update(['status' => 'claimed', 'claimed_at' => now()]);

                        Notification::make()->title('Reward ditandai sudah diambil')->success()->send();
                    }),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRewardRedemptions::route('/'),
        ];
    }
}
