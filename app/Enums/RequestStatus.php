<?php

namespace App\Enums;

use Filament\Support\Colors\Color;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;

enum RequestStatus: string implements HasColor, HasLabel
{
    case DRAFT = 'draft';
    case COMPLETED = 'completed';
    case CANCELLED = 'cancelled';

    public function getLabel(): string|Htmlable|null
    {
        return match ($this) {
            self::DRAFT => __('product.request.enums.status.draft'),
            self::COMPLETED => __('product.request.enums.status.completed'),
            self::CANCELLED => __('product.request.enums.status.cancelled')
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::DRAFT => Color::Gray,
            self::COMPLETED => Color::Green,
            self::CANCELLED => Color::Red
        };
    }
}
