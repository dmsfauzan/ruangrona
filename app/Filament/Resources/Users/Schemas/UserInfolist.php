<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Models\User;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class UserInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('name')->label('Nama'),
                TextEntry::make('username')->label('Username'),
                TextEntry::make('email')->label('Email'),
                TextEntry::make('email_verified_at')
                    ->label('Terverifikasi')
                    ->formatStateUsing(fn (User $user): string => $user->hasVerifiedEmail() ? 'Ya' : 'Belum')
                    ->badge()
                    ->color(fn (User $user): string => $user->hasVerifiedEmail() ? 'success' : 'warning'),
                TextEntry::make('orders_count')->label('Total Pesanan')->formatStateUsing(fn ($state): int => (int) $state)->numeric(),
                TextEntry::make('created_at')->label('Terdaftar')->date('d M Y H:i'),
            ]);
    }
}
