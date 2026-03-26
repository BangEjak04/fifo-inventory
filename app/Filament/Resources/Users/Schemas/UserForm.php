<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Filament\Resources\Users\Pages\CreateUser;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Operation;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make([
                    TextInput::make('name')
                        ->label(__('user.columns.name'))
                        ->required(),
                    TextInput::make('email')
                        ->label(__('user.columns.email'))
                        ->label('Email address')
                        ->email()
                        ->unique(ignoreRecord: true)
                        ->disabledOn(Operation::Edit)
                        ->required(),
                    DateTimePicker::make('email_verified_at')
                        ->label(__('user.columns.email_verified_at'))
                        ->default(now())
                        ->disabledOn(Operation::Edit),
                    TextInput::make('password')
                        ->label(__('user.columns.password'))
                        ->password()
                        ->revealable(true)
                        ->dehydrated(fn ($state) => filled($state))
                        ->required(fn ($livewire) => $livewire instanceof CreateUser),
                    Select::make('roles')
                        ->relationship('roles', 'name')
                        ->multiple()
                        ->preload()
                        ->searchable(),
                ]),
            ])
            ->columns(1);
    }
}
