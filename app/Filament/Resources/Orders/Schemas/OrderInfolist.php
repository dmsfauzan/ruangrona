<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Models\Order;
use Filament\Actions\Action;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OrderInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Ringkasan Pesanan')
                    ->columns(2)
                    ->components([
                        TextEntry::make('id')->label('Nomor Order')->prefix('ORD-'),
                        TextEntry::make('status')
                            ->label('Status')
                            ->badge()
                            ->formatStateUsing(fn (string $state): string => match ($state) {
                                Order::STATUS_CONFIRMED => 'Dikonfirmasi',
                                Order::STATUS_COMPLETED => 'Selesai',
                                Order::STATUS_CANCELLED => 'Dibatalkan',
                                default => 'Menunggu Konfirmasi',
                            })
                            ->color(fn (string $state): string => match ($state) {
                                Order::STATUS_CONFIRMED => 'info',
                                Order::STATUS_COMPLETED => 'success',
                                Order::STATUS_CANCELLED => 'danger',
                                default => 'warning',
                            }),
                        TextEntry::make('product.nama_produk')->label('Paket')->placeholder('Tidak tersedia'),
                        TextEntry::make('product.harga_produk')->label('Harga Paket')
                            ->formatStateUsing(fn ($state): string => $state ? 'Rp '.number_format((int) $state, 0, ',', '.') : '-'),
                        TextEntry::make('tanggal_booking')->label('Tanggal Booking')->date('d M Y'),
                        TextEntry::make('created_at')->label('Dibuat')->dateTime('d M Y H:i'),
                    ]),
                Section::make('Data Pemesan')
                    ->columns(2)
                    ->components([
                        TextEntry::make('nama_pelanggan')->label('Nama'),
                        TextEntry::make('email')->label('Email'),
                        TextEntry::make('telepon')->label('No. Handphone'),
                    ]),
                Section::make('Bukti Pembayaran')
                    ->components([
                        TextEntry::make('bukti_pembayaran')
                            ->label('')
                            ->placeholder('Belum ada bukti pembayaran')
                            ->formatStateUsing(fn ($state): string => $state ? 'Tersedia' : 'Tidak tersedia')
                            ->badge()
                            ->color(fn ($state): string => $state ? 'success' : 'gray')
                            ->suffixAction(
                                fn (Order $record) => $record->bukti_pembayaran
                                    ? Action::make('lihat-bukti')
                                        ->label('Buka bukti')
                                        ->icon('heroicon-m-arrow-top-right-on-square')
                                        ->url(route('orders.payment-proof', $record))
                                        ->openUrlInNewTab()
                                    : null
                            ),
                    ]),
            ]);
    }
}
