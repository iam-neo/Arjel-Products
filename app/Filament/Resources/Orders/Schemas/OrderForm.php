<?php

namespace App\Filament\Resources\Orders\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Placeholder;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use App\Models\Order;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(3)
                    ->schema([
                        // Left Column: Order Info & Items (spans 2 columns)
                        Grid::make(1)
                            ->schema([
                                Section::make('Order Information')
                                    ->schema([
                                        TextInput::make('order_number')
                                            ->disabled()
                                            ->dehydrated()
                                            ->required(),

                                        TextInput::make('payment_method')
                                            ->disabled()
                                            ->dehydrated()
                                            ->formatStateUsing(fn (string $state): string => match ($state) {
                                                'esewa' => 'eSewa Wallet',
                                                'khalti' => 'Khalti Wallet',
                                                'cod' => 'Cash on Delivery (COD)',
                                                default => ucfirst($state),
                                            }),

                                        TextInput::make('payment_reference')
                                            ->label('Payment Reference / TXN ID')
                                            ->disabled(fn () => !auth()->user()->hasRole('owner')) // Only owner can edit payment reference
                                            ->dehydrated(),
                                    ])->columns(3),

                                Section::make('Order Items')
                                    ->schema([
                                        Repeater::make('items')
                                            ->relationship()
                                            ->schema([
                                                TextInput::make('product_name')
                                                    ->label('Product')
                                                    ->disabled()
                                                    ->dehydrated(),
                                                TextInput::make('price')
                                                    ->label('Price')
                                                    ->numeric()
                                                    ->prefix('NPR')
                                                    ->disabled()
                                                    ->dehydrated(),
                                                TextInput::make('quantity')
                                                    ->label('Quantity')
                                                    ->numeric()
                                                    ->disabled()
                                                    ->dehydrated(),
                                                TextInput::make('line_total')
                                                    ->label('Line Total')
                                                    ->numeric()
                                                    ->prefix('NPR')
                                                    ->disabled()
                                                    ->dehydrated(),
                                            ])
                                            ->columns(4)
                                            ->disabled() // Makes the entire repeater read-only
                                            ->dehydrated()
                                            ->addable(false)
                                            ->deletable(false)
                                            ->reorderable(false),
                                    ]),

                                Section::make('Customer & Shipping Details')
                                    ->schema([
                                        TextInput::make('customer_name')
                                            ->disabled()
                                            ->dehydrated(),
                                        TextInput::make('customer_phone')
                                            ->disabled()
                                            ->dehydrated(),
                                        TextInput::make('customer_email')
                                            ->disabled()
                                            ->dehydrated()
                                            ->placeholder('Not provided'),
                                        TextInput::make('city')
                                            ->disabled()
                                            ->dehydrated(),
                                        Textarea::make('shipping_address')
                                            ->disabled()
                                            ->dehydrated()
                                            ->columnSpanFull(),
                                        Textarea::make('notes')
                                            ->label('Customer Notes')
                                            ->disabled()
                                            ->dehydrated()
                                            ->columnSpanFull(),
                                    ])->columns(2),
                            ])
                            ->columnSpan(2),

                        // Right Column: Order Status & Totals (spans 1 column)
                        Grid::make(1)
                            ->schema([
                                Section::make('Order & Payment Status')
                                    ->description('Update order progress and payment status (RBAC restricted)')
                                    ->schema([
                                        Select::make('order_status')
                                            ->label('Order Status')
                                            ->options(Order::getStatusOptions())
                                            ->required()
                                            ->disabled(fn () => !auth()->user()->hasAnyRole(['owner', 'order_fulfillment'])),

                                        Select::make('payment_status')
                                            ->label('Payment Status')
                                            ->options(Order::getPaymentStatusOptions())
                                            ->required()
                                            ->disabled(fn () => !auth()->user()->hasAnyRole(['owner', 'order_fulfillment'])),
                                    ]),

                                Section::make('Order Totals')
                                    ->schema([
                                        TextInput::make('subtotal')
                                            ->numeric()
                                            ->prefix('NPR')
                                            ->disabled()
                                            ->dehydrated(),

                                        TextInput::make('shipping_fee')
                                            ->numeric()
                                            ->prefix('NPR')
                                            ->disabled(fn () => !auth()->user()->hasRole('owner')) // Only owner can edit shipping fee
                                            ->live()
                                            ->afterStateUpdated(function ($state, $get, $set) {
                                                $subtotal = floatval($get('subtotal'));
                                                $fee = floatval($state);
                                                $set('total', number_format($subtotal + $fee, 2, '.', ''));
                                            }),

                                        TextInput::make('total')
                                            ->numeric()
                                            ->prefix('NPR')
                                            ->disabled()
                                            ->dehydrated(),
                                    ]),
                            ])
                            ->columnSpan(1),
                    ]),
            ]);
    }
}
