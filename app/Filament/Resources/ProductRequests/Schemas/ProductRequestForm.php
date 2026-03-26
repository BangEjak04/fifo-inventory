<?php

namespace App\Filament\Resources\ProductRequests\Schemas;

use App\Enums\RequestStatus;
use App\Enums\RequestType;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Operation;

class ProductRequestForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make([
                    Select::make('type')
                        ->label(__('product.request.columns.type'))
                        ->options(RequestType::class)
                        ->default(RequestType::SALE)
                        ->native(false),
                    Select::make('status')
                        ->label(__('product.request.columns.status'))
                        ->options(RequestStatus::class)
                        ->disabledOn(Operation::Create)
                        ->default(RequestStatus::DRAFT)
                        ->native(false),
                    Textarea::make('notes')
                        ->label(__('product.request.columns.notes'))
                        ->columnSpanFull(),
                    Repeater::make('items')
                        ->label(__('product.request.columns.items'))
                        ->relationship()
                        ->schema([
                            Select::make('product_id')
                                ->label(__('product.columns.name'))
                                ->relationship('product', 'name')
                                ->searchable()
                                ->preload()
                                ->distinct()
                                ->required(),
                            TextInput::make('quantity_requested')
                                ->label(__('product.request.columns.quantity_requested'))
                                ->numeric()
                                ->required()
                                ->default(1)
                                ->minValue(1),
                        ])
                        ->minItems(1)
                        ->columns(2)
                        ->columnSpanFull()
                        ->required(),
                ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }
}
