<?php

namespace App\Filament\Resources\Products\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use App\Models\Category;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('thumbnail')
                    ->square()
                    ->size(50),

                TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('category.name')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('price')
                    ->money('NPR')
                    ->sortable(),

                TextColumn::make('sale_price')
                    ->money('NPR')
                    ->sortable()
                    ->placeholder('-'),

                TextColumn::make('stock')
                    ->numeric()
                    ->sortable()
                    ->badge()
                    ->color(fn (int $state): string => match (true) {
                        $state === 0 => 'danger',
                        $state <= 5 => 'warning',
                        default => 'success',
                    }),

                TextColumn::make('skin_type')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => ucfirst($state))
                    ->color(fn (string $state): string => match ($state) {
                        'all' => 'info',
                        'oily' => 'warning',
                        'dry' => 'primary',
                        'combination' => 'success',
                        'sensitive' => 'danger',
                        default => 'gray',
                    }),

                IconColumn::make('is_active')
                    ->boolean()
                    ->label('Active')
                    ->sortable(),

                IconColumn::make('is_featured')
                    ->boolean()
                    ->label('Featured')
                    ->sortable(),

                TextColumn::make('avg_rating')
                    ->label('Rating')
                    ->numeric(1)
                    ->sortable()
                    ->placeholder('0.0'),
            ])
            ->filters([
                SelectFilter::make('category_id')
                    ->label('Category')
                    ->options(Category::pluck('name', 'id')->toArray()),

                SelectFilter::make('skin_type')
                    ->options([
                        'all' => 'All Skin Types',
                        'oily' => 'Oily Skin',
                        'dry' => 'Dry Skin',
                        'combination' => 'Combination Skin',
                        'sensitive' => 'Sensitive Skin',
                    ]),

                TernaryFilter::make('is_active')
                    ->label('Active Status')
                    ->boolean(),

                TernaryFilter::make('is_featured')
                    ->label('Featured Status')
                    ->boolean(),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
