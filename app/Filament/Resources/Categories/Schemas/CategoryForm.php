<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Illuminate\Support\Str;
use Filament\Schemas\Components\Utilities\Set;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(3)
                    ->schema([
                        // Left Column (Core info)
                        Grid::make(1)
                            ->schema([
                                Section::make('Category General Info')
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

                                        Textarea::make('description')
                                            ->rows(4)
                                            ->columnSpanFull(),
                                    ]),

                                Section::make('SEO Metadata')
                                    ->description('SEO-first requirements per PRD §1.2 & §3.2.1')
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

                        // Right Column (Attributes, Sorting, Media)
                        Grid::make(1)
                            ->schema([
                                Section::make('Status & Sort')
                                    ->schema([
                                        Toggle::make('is_active')
                                            ->label('Active Status')
                                            ->default(true),

                                        TextInput::make('sort_order')
                                            ->numeric()
                                            ->default(0)
                                            ->required(),
                                    ]),

                                Section::make('Media Assets')
                                    ->schema([
                                        FileUpload::make('image')
                                            ->image()
                                            ->directory('categories'),
                                    ]),
                            ])
                            ->columnSpan(1),
                    ]),
            ]);
    }
}
