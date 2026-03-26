<?php

namespace App\Filament\Pages;

use App\Enums\RequestStatus;
use App\Models\ProductRequest;
use BackedEnum;
use CodeWithDennis\FilamentLucideIcons\Enums\LucideIcon;
use Filament\Pages\Page;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;

class InvoiceList extends Page implements HasTable
{
    use InteractsWithTable;

    protected string $view = 'filament.pages.invoice-list';

    protected static ?string $slug = 'invoices';

    protected static string|BackedEnum|null $navigationIcon = LucideIcon::ReceiptText;

    public static function getNavigationLabel(): string
    {
        return __('invoice.model.pluralLabel');
    }

    public function getTitle(): string|Htmlable
    {
        return __('invoice.model.label');
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(ProductRequest::where('status', RequestStatus::COMPLETED))
            ->columns([
                TextColumn::make('request_number')
                    ->label(__('invoice.columns.request_number')),
                TextColumn::make('user.name')
                    ->label(__('invoice.columns.created_by')),
            ])
            ->recordUrl(fn (ProductRequest $record) => InvoiceView::getUrl(['record' => $record->id]));
    }
}
