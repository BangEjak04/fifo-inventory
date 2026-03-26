<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Enums\ProductType;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make([
                    TextInput::make('name')
                        ->label(__('product.columns.name'))
                        ->required()
                        ->maxLength(255),
                    TextInput::make('code')
                        ->label(__('product.columns.code'))
                        ->required()
                        ->unique(ignoreRecord: true),
                    Select::make('type')
                        ->label(__('product.columns.type'))
                        ->options(ProductType::class)
                        ->required(),
                    TextInput::make('min_stock')
                        ->label(__('product.columns.min_stock'))
                        ->numeric()
                        ->minValue(1)
                        ->required(),
                    Toggle::make('is_active')
                        ->label(__('product.columns.is_active'))
                        ->default(true)
                        ->inline(false),
                ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }
}
