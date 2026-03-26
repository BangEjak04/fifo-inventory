<?php

namespace App\Filament\Pages;

use App\Models\ProductRequest;
use Filament\Pages\Page;
use Filament\Panel;
use Illuminate\Contracts\Support\Htmlable;

class InvoiceView extends Page
{
    protected string $view = 'filament.pages.invoice-view';

    protected static bool $shouldRegisterNavigation = false;

    public ?ProductRequest $record = null;

    public static function getRoutePath(Panel $panel): string
    {
        return '/invoices/{record}';
    }

    public function getTitle(): string|Htmlable
    {
        return __('invoice.model.label').' #'.$this->record->request_number;
    }
}
