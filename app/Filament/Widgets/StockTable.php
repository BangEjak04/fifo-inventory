<?php

namespace App\Filament\Widgets;

use App\Models\ProductInbound;
use Filament\Actions\BulkActionGroup;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class StockTable extends TableWidget
{
    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                fn (): Builder => ProductInbound::query()
                    ->where('quantity_remaining', '>', 0)
                    ->oldest('created_at')
            )
            ->heading(__('widget.stock.label'))
            ->columns([
                TextColumn::make('product.name')
                    ->label(__('widget.stock.columns.product.name'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('product.type')
                    ->label(__('widget.stock.columns.product.type')),
                TextColumn::make('quantity_remaining')
                    ->label(__('widget.stock.columns.product.quantity_remaining'))
                    ->numeric()
                    ->alignCenter()
                    ->color(fn ($state) => match (true) {
                        $state <= 1 => 'danger',
                        $state <= 20 => 'warning',
                        default => 'success',
                    })
                    ->sortable(),
                TextColumn::make('expired_date')
                    ->date('d M Y')
                    ->color(
                        fn ($state) => match (true) {
                            $state === null => 'gray',
                            $state->isPast() => 'danger',
                            $state->diffInDays(now()) <= 30 => 'warning',
                            default => 'success',
                        }
                    ),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                //
            ])
            ->recordActions([
                //
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    //
                ]),
            ]);
    }
}
