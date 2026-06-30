<?php

namespace App\Filament\Resources\Reviews\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;

class ReviewForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(3)
                    ->schema([
                        // Left Column (Core Review Info - Read-only)
                        Grid::make(1)
                            ->schema([
                                Section::make('Review Details')
                                    ->schema([
                                        Select::make('product_id')
                                            ->relationship('product', 'name')
                                            ->required()
                                            ->disabled()
                                            ->dehydrated(),

                                        TextInput::make('customer_name')
                                            ->required()
                                            ->disabled()
                                            ->dehydrated(),

                                        TextInput::make('rating')
                                            ->required()
                                            ->disabled()
                                            ->dehydrated()
                                            ->suffix('Stars'),

                                        Textarea::make('comment')
                                            ->rows(5)
                                            ->disabled()
                                            ->dehydrated()
                                            ->columnSpanFull(),
                                    ])->columns(3),
                            ])
                            ->columnSpan(2),

                        // Right Column (Moderation Status)
                        Grid::make(1)
                            ->schema([
                                Section::make('Moderation')
                                    ->description('Approve or reject customer review to display on PDP')
                                    ->schema([
                                        Toggle::make('is_approved')
                                            ->label('Approved (Visible on Site)')
                                            ->default(false),
                                    ]),
                            ])
                            ->columnSpan(1),
                    ]),
            ]);
    }
}
