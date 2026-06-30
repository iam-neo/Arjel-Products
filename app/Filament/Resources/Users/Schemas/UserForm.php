<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Illuminate\Support\Facades\Hash;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(3)
                    ->schema([
                        // Left Column (Name, Email, Password)
                        Grid::make(1)
                            ->schema([
                                Section::make('User Account')
                                    ->schema([
                                        TextInput::make('name')
                                            ->required()
                                            ->maxLength(255),

                                        TextInput::make('email')
                                            ->email()
                                            ->required()
                                            ->maxLength(255)
                                            ->unique(ignoreRecord: true),

                                        TextInput::make('password')
                                            ->password()
                                            ->maxLength(255)
                                            ->dehydrated(fn ($state) => filled($state))
                                            ->dehydrateStateUsing(fn ($state) => Hash::make($state))
                                            ->required(fn (string $operation): bool => $operation === 'create'),
                                    ]),
                            ])
                            ->columnSpan(2),

                        // Right Column (Roles)
                        Grid::make(1)
                            ->schema([
                                Section::make('Access Control')
                                    ->description('Assign administrative roles and permissions (PRD §3.2.1)')
                                    ->schema([
                                        Select::make('roles')
                                            ->relationship('roles', 'name')
                                            ->preload()
                                            ->required()
                                            ->label('Assigned Role'),
                                    ]),
                            ])
                            ->columnSpan(1),
                    ]),
            ]);
    }
}
