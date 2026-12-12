<?php

namespace App\Filament\Resources\Orders\Tables;

use App\Models\Order;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->label('#')->prefix('ORD-')->weight('bold')->sortable(),
                TextColumn::make('invoice')->label('Invoice')->searchable(),
                TextColumn::make('nama_pelanggan')->label('Pelanggan')->searchable(),
                TextColumn::make('product.nama_produk')->label('Paket')->placeholder('Tidak tersedia'),
                TextColumn::make('tanggal_booking')->label('Tanggal Booking')->date('d M Y')->sortable(),
                TextColumn::make('payment_method')->label('Metode')
                    ->formatStateUsing(fn (string $state): string => Order::labelMethod($state))
                    ->badge(),
                TextColumn::make('amount_due')->label('Tagihan DP')
                    ->formatStateUsing(fn ($state): string => 'Rp '.number_format((int) $state, 0, ',', '.'))
                    ->alignEnd(),
                IconColumn::make('bukti_pembayaran')->label('Bukti')->icon(fn ($state) => $state ? 'heroicon-o-document-check' : 'heroicon-o-minus-circle')
                    ->color(fn ($state) => $state ? 'success' : 'gray'),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => Order::label($state))
                    ->color(fn (string $state): string => match ($state) {
                        Order::STATUS_CONFIRMED => 'info',
                        Order::STATUS_COMPLETED => 'success',
                        Order::STATUS_CANCELLED, Order::STATUS_EXPIRED => 'danger',
                        default => 'warning',
                    }),
                TextColumn::make('created_at')->label('Dibuat')->dateTime('d M Y H:i')->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('status')->label('Status')->options(Order::LABELS),
                SelectFilter::make('product')->label('Paket')
                    ->relationship('product', 'nama_produk')->searchable()->preload(),
                TernaryFilter::make('bukti_pembayaran')->label('Punya bukti bayar')
                    ->queries(
                        true: fn ($query) => $query->whereNotNull('bukti_pembayaran'),
                        false: fn ($query) => $query->whereNull('bukti_pembayaran'),
                        blank: fn ($query) => $query,
                    ),
            ])
            ->recordActions([
                Action::make('verify-payment')
                    ->label('Verifikasi Bayar')
                    ->icon('heroicon-m-check-badge')
                    ->color('success')
                    ->requiresConfirmation()
                    ->action(fn (Order $record) => $record->update([
                        'amount_paid' => $record->amount_due,
                        'status' => Order::STATUS_CONFIRMED,
                    ]))
                    ->visible(fn (Order $record): bool => $record->hasProof() && $record->status === Order::STATUS_PENDING),
                ViewAction::make()->label('Detail'),
                Action::make('bukti')
                    ->label('Bukti Bayar')
                    ->icon('heroicon-m-receipt-refund')
                    ->url(fn (Order $record): ?string => $record->bukti_pembayaran ? route('orders.payment-proof', $record) : null)
                    ->openUrlInNewTab()
                    ->visible(fn (Order $record): bool => (bool) $record->bukti_pembayaran),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    self::transitionBulkAction('Konfirmasi', Order::STATUS_CONFIRMED, [Order::STATUS_PENDING]),
                    self::transitionBulkAction('Selesaikan', Order::STATUS_COMPLETED, [Order::STATUS_CONFIRMED]),
                    self::transitionBulkAction('Batalkan', Order::STATUS_CANCELLED, [Order::STATUS_PENDING, Order::STATUS_CONFIRMED]),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    /**
     * @param  array<string>  $from
     */
    private static function transitionBulkAction(string $label, string $to, array $from): Action
    {
        return Action::make('transition-'.$to)
            ->label($label)
            ->icon($to === Order::STATUS_CANCELLED ? 'heroicon-m-x-circle' : 'heroicon-m-check-circle')
            ->color($to === Order::STATUS_CANCELLED ? 'danger' : 'success')
            ->requiresConfirmation()
            ->action(fn ($records) => $records
                ->filter(fn (Order $record) => in_array($record->status, $from, true))
                ->each(fn (Order $record) => $record->update(['status' => $to])))
            ->deselectRecordsAfterCompletion();
    }
}
