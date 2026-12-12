<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Models\Order;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->label('Akun Pelanggan')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload(),
                Select::make('product_id')
                    ->label('Paket')
                    ->relationship('product', 'nama_produk')
                    ->searchable()
                    ->preload()
                    ->required(),
                TextInput::make('nama_pelanggan')
                    ->label('Nama Pelanggan')
                    ->required()
                    ->maxLength(255),
                TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->required()
                    ->maxLength(255),
                TextInput::make('telepon')
                    ->label('No. Handphone')
                    ->tel()
                    ->required()
                    ->maxLength(20),
                DatePicker::make('tanggal_booking')
                    ->label('Tanggal Booking')
                    ->required(),
                Select::make('status')
                    ->label('Status')
                    ->options(Order::LABELS)
                    ->default(Order::STATUS_PENDING)
                    ->disabled(fn (?Order $record): bool => in_array($record?->status, [Order::STATUS_COMPLETED, Order::STATUS_CANCELLED], true))
                    ->dehydrateStateUsing(function ($state, ?Order $record): string {
                        if (! $record || $state === $record->status) {
                            return $state;
                        }

                        return Order::canTransitionTo($record->status, $state) ? $state : $record->status;
                    })
                    ->required(),
                FileUpload::make('bukti_pembayaran')
                    ->label('Bukti Pembayaran')
                    ->disk('local')
                    ->directory('uploads/bukti')
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'application/pdf'])
                    ->maxSize(5120)
                    ->downloadable()
                    ->openable()
                    ->columnSpanFull(),
            ]);
    }
}
