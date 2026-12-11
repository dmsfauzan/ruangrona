<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama_produk')
                    ->label('Nama Paket')
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(),
                Textarea::make('deskripsi_produk')
                    ->label('Deskripsi')
                    ->rows(8)
                    ->columnSpanFull(),
                TextInput::make('harga_produk')
                    ->label('Harga (Rp)')
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->prefix('Rp'),
                Toggle::make('is_active')
                    ->label('Aktif')
                    ->default(true)
                    ->required(),
                FileUpload::make('foto_produk')
                    ->label('Foto Paket')
                    ->image()
                    ->disk('public')
                    ->directory('foto_produk')
                    ->maxSize(4096)
                    ->columnSpanFull(),
            ]);
    }
}
