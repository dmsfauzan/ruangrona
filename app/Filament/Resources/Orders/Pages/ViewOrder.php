<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Filament\Resources\Orders\OrderResource;
use App\Models\Order;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewOrder extends ViewRecord
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ...array_map(
                fn (string $to): Action => Action::make('to-'.$to)
                    ->label(match ($to) {
                        Order::STATUS_CONFIRMED => 'Konfirmasi',
                        Order::STATUS_COMPLETED => 'Selesaikan',
                        default => 'Batalkan',
                    })
                    ->color($to === Order::STATUS_CANCELLED ? 'danger' : 'success')
                    ->icon($to === Order::STATUS_CANCELLED ? 'heroicon-m-x-circle' : 'heroicon-m-check-circle')
                    ->requiresConfirmation()
                    ->action(fn (Order $record) => $record->update(['status' => $to]))
                    ->visible(fn (Order $record): bool => Order::canTransitionTo($record->status, $to)),
                array_keys(Order::allowedTransitions($this->record->status)),
            ),
            EditAction::make(),
            DeleteAction::make(),
        ];
    }
}
