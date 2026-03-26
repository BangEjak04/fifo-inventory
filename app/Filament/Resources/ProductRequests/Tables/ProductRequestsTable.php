<?php

namespace App\Filament\Resources\ProductRequests\Tables;

use App\Models\ProductRequest;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Colors\Color;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProductRequestsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('request_number')
                    ->label(__('product.request.columns.request_number')),
                TextColumn::make('type')
                    ->label(__('product.request.columns.type'))
                    ->badge(),
                TextColumn::make('status')
                    ->label(__('product.request.columns.status'))
                    ->badge(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ActionGroup::make([
                    ViewAction::make(),
                    EditAction::make(),
                    Action::make('process')
                        ->label(__('product.request.actions.process'))
                        ->icon('heroicon-m-arrow-path')
                        ->color(Color::Green)
                        ->url(fn (ProductRequest $record): string => route('filament.app.resources.product-requests.process', $record)),
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
