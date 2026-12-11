<?php

namespace App\Filament\Resources\Orders\Tables;

use App\Models\Order;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('#')
                    ->sortable(),
                TextColumn::make('product.nama_produk')
                    ->label('Paket')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('nama_pelanggan')
                    ->label('Nama')
                    ->searchable(),
                TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('telepon')
                    ->label('No. HP')
                    ->searchable(),
                TextColumn::make('tanggal_booking')
                    ->label('Tanggal Booking')
                    ->date('d M Y')
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn ($state) => match ($state) {
                        Order::STATUS_CONFIRMED => 'Dikonfirmasi',
                        Order::STATUS_COMPLETED => 'Selesai',
                        Order::STATUS_CANCELLED => 'Dibatalkan',
                        default => 'Menunggu Konfirmasi',
                    })
                    ->color(fn ($state) => match ($state) {
                        Order::STATUS_COMPLETED => 'success',
                        Order::STATUS_CONFIRMED => 'info',
                        Order::STATUS_CANCELLED => 'danger',
                        default => 'warning',
                    }),
                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        Order::STATUS_PENDING => 'Menunggu Konfirmasi',
                        Order::STATUS_CONFIRMED => 'Dikonfirmasi',
                        Order::STATUS_COMPLETED => 'Selesai',
                        Order::STATUS_CANCELLED => 'Dibatalkan',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
