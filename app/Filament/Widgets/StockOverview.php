<?php

namespace App\Filament\Widgets;

use App\Enums\RequestStatus;
use App\Enums\RequestType;
use App\Models\ProductInbound;
use App\Models\ProductOutbound;
use App\Models\ProductRequest;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StockOverview extends StatsOverviewWidget
{
    protected ?string $heading = 'Analytics';

    protected ?string $description = 'An overview of some analytics.';

    protected function getStats(): array
    {
        return [
            Stat::make('Sediaan Gudang', ProductInbound::sum('quantity_remaining'))
                ->description('Total stok tersedia')
                ->icon('heroicon-m-cube')
                ->color('success'),
            Stat::make('Stok Masuk', ProductInbound::whereToday('created_at')->sum('quantity_remaining'))
                ->description('Barang masuk hari ini')
                ->icon('heroicon-m-arrow-down-tray')
                ->color('info'),
            Stat::make('Stok Keluar', ProductOutbound::whereToday('created_at')->sum('quantity_out'))
                ->description('Barang keluar hari ini')
                ->icon('heroicon-m-arrow-up-tray')
                ->color('primary'),
            Stat::make('Pesanan Menunggu', ProductRequest::where('type', RequestType::SALE)->where('status', RequestStatus::DRAFT)->count())
                ->description('Menunggu dikonfirmasi')
                ->icon('heroicon-m-clipboard-document-list')
                ->color('warning'),
            Stat::make('Retur Menunggu', ProductRequest::where('type', RequestType::RETURN)->where('status', RequestStatus::DRAFT)->count())
                ->description('Perlu pengecekan kualitas')
                ->icon('heroicon-m-arrow-uturn-left')
                ->color('danger'),
            Stat::make('Disposal Menunggu', ProductRequest::where('type', RequestType::REMOVE)->where('status', RequestStatus::DRAFT)->count())
                ->description('Barang rusak/kadaluwarsa')
                ->icon('heroicon-m-trash')
                ->color('secondary'),
        ];
    }
}
