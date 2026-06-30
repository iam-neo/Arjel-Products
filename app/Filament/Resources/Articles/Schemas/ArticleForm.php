<?php

namespace App\Filament\Resources\Articles\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Illuminate\Support\Str;
use Filament\Schemas\Components\Utilities\Set;

class ArticleForm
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
                                Section::make('Article Content')
                                    ->schema([
                                        TextInput::make('title')
                                            ->required()
                                            ->maxLength(255)
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(function (string $operation, $state, Set $set) {
                                                if ($operation === 'create') {
                                                    $set('slug', Str::slug($state));
                                                    $set('meta_title', $state . ' | Arjel Learn');
                                                }
                                            }),

                                        TextInput::make('slug')
                                            ->required()
                                            ->maxLength(255)
                                            ->unique(ignoreRecord: true),

                                        Textarea::make('excerpt')
                                            ->rows(3)
                                            ->columnSpanFull(),

                                        RichEditor::make('body')
                                            ->required()
                                            ->columnSpanFull(),
                                    ]),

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

                        // Right Column (Publish status, products link, media)
                        Grid::make(1)
                            ->schema([
                                Section::make('Status & Timing')
                                    ->schema([
                                        Toggle::make('is_published')
                                            ->label('Published')
                                            ->default(false),

                                        DateTimePicker::make('published_at')
                                            ->default(now())
                                            ->required(),
                                    ]),

                                Section::make('Linked Products')
                                    ->description('Link to 1–3 relevant product pages (PRD §3.1.5 Content Hub requirements)')
                                    ->schema([
                                        Select::make('products')
                                            ->multiple()
                                            ->relationship('products', 'name')
                                            ->preload()
                                            ->maxItems(3),
                                    ]),

                                Section::make('Featured Image')
                                    ->schema([
                                        FileUpload::make('featured_image')
                                            ->image()
                                            ->directory('blog'),
                                    ]),
                            ])
                            ->columnSpan(1),
                    ]),
            ]);
    }
}
