<?php

namespace App\Filament\Resources\Users\Tables;

use App\Models\User;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Nama')->searchable()->weight('bold'),
                TextColumn::make('email')->label('Email')->searchable(),
                TextColumn::make('username')->label('Username')->searchable(),
                IconColumn::make('email_verified_at')->label('Terverifikasi')->boolean()->state(fn (User $user): bool => $user->hasVerifiedEmail()),
                TextColumn::make('orders_count')->label('Pesanan')->numeric()->counts('orders')->alignEnd(),
                TextColumn::make('created_at')->label('Terdaftar')->date('d M Y')->alignEnd(),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                ViewAction::make()->label('Detail'),
            ]);
    }
}
