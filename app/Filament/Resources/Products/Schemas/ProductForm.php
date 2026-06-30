<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use App\Models\Category;
use Illuminate\Support\Str;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Components\Utilities\Get;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(3)
                    ->schema([
                        // Left Column (Main Info) - spans 2 columns
                        Grid::make(1)
                            ->schema([
                                Section::make('Product Details')
                                    ->schema([
                                        TextInput::make('name')
                                            ->required()
                                            ->maxLength(255)
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(function (string $operation, $state, Set $set) {
                                                if ($operation === 'create') {
                                                    $set('slug', Str::slug($state));
                                                    $set('meta_title', $state . ' | Buy Online in Nepal');
                                                }
                                            }),

                                        TextInput::make('slug')
                                            ->required()
                                            ->maxLength(255)
                                            ->unique(ignoreRecord: true),

                                        RichEditor::make('description')
                                            ->required()
                                            ->columnSpanFull(),

                                        Textarea::make('short_description')
                                            ->rows(3)
                                            ->columnSpanFull(),
                                    ]),

                                Section::make('Usage & Ingredients')
                                    ->schema([
                                        Textarea::make('how_to_use')
                                            ->rows(4),
                                        Textarea::make('ingredients')
                                            ->rows(4),
                                    ])->columns(2),

                                Section::make('SEO Metadata')
                                    ->description('Configure search engine optimization tags (Non-negotiable SEO Requirements)')
                                    ->schema([
                                        TextInput::make('meta_title')
                                            ->maxLength(255)
                                            ->required(),
                                        Textarea::make('meta_description')
                                            ->rows(3)
                                            ->maxLength(255)
                                            ->required(),
                                    ]),
                            ])
                            ->columnSpan(2),

                        // Right Column (Pricing, Stock, Media, Status) - spans 1 column
                        Grid::make(1)
                            ->schema([
                                Section::make('Pricing & Inventory')
                                    ->schema([
                                        TextInput::make('price')
                                            ->required()
                                            ->numeric()
                                            ->prefix('NPR')
                                            ->disabled(fn () => !auth()->user()->hasPermissionTo('edit_pricing_stock')),

                                        TextInput::make('sale_price')
                                            ->numeric()
                                            ->prefix('NPR')
                                            ->disabled(fn () => !auth()->user()->hasPermissionTo('edit_pricing_stock')),

                                        TextInput::make('stock')
                                            ->required()
                                            ->numeric()
                                            ->default(0)
                                            ->disabled(fn () => !auth()->user()->hasPermissionTo('edit_pricing_stock')),
                                    ]),

                                Section::make('Associations & Attributes')
                                    ->schema([
                                        Select::make('category_id')
                                            ->label('Category')
                                            ->required()
                                            ->options(Category::pluck('name', 'id'))
                                            ->searchable(),

                                        Select::make('skin_type')
                                            ->options([
                                                'all' => 'All Skin Types',
                                                'oily' => 'Oily Skin',
                                                'dry' => 'Dry Skin',
                                                'combination' => 'Combination Skin',
                                                'sensitive' => 'Sensitive Skin',
                                            ])
                                            ->required(),
                                    ]),

                                Section::make('Status Flags')
                                    ->schema([
                                        Toggle::make('is_active')
                                            ->label('Active (Visible in Shop)')
                                            ->default(true),
                                        Toggle::make('is_featured')
                                            ->label('Featured Product')
                                            ->default(false),
                                    ]),

                                Section::make('Media Assets')
                                    ->schema([
                                        FileUpload::make('thumbnail')
                                            ->image()
                                            ->directory('products/thumbnails')
                                            ->required(),

                                        FileUpload::make('gallery')
                                            ->image()
                                            ->multiple()
                                            ->directory('products/gallery')
                                            ->reorderable(),
                                    ]),
                            ])
                            ->columnSpan(1),
                    ]),
            ]);
    }
}
