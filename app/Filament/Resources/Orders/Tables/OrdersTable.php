<?php

namespace App\Filament\Resources\Orders\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use App\Models\Order;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('order_number')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('customer_name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('customer_phone')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('total')
                    ->money('NPR')
                    ->sortable(),

                TextColumn::make('payment_method')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'esewa' => 'eSewa',
                        'khalti' => 'Khalti',
                        'cod' => 'COD',
                        default => ucfirst($state),
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'esewa' => 'success',
                        'khalti' => 'primary',
                        'cod' => 'warning',
                        default => 'gray',
                    })
                    ->sortable(),

                TextColumn::make('payment_status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => ucfirst($state))
                    ->color(fn (string $state): string => match ($state) {
                        Order::PAYMENT_PAID => 'success',
                        Order::PAYMENT_PENDING => 'warning',
                        Order::PAYMENT_FAILED => 'danger',
                        Order::PAYMENT_REFUNDED => 'info',
                        default => 'gray',
                    })
                    ->sortable(),

                TextColumn::make('order_status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => ucfirst($state))
                    ->color(fn (string $state): string => match ($state) {
                        Order::STATUS_DELIVERED => 'success',
                        Order::STATUS_PENDING => 'warning',
                        Order::STATUS_PROCESSING => 'info',
                        Order::STATUS_SHIPPED => 'primary',
                        Order::STATUS_CANCELLED => 'danger',
                        default => 'gray',
                    })
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Placed At')
                    ->dateTime('M j, Y g:i A')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('order_status')
                    ->options(Order::getStatusOptions()),

                SelectFilter::make('payment_status')
                    ->options(Order::getPaymentStatusOptions()),

                SelectFilter::make('payment_method')
                    ->options(Order::getPaymentMethodOptions()),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
