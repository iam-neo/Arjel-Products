<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseStatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Order;
use App\Models\Product;

class StatsOverviewWidget extends BaseStatsOverviewWidget
{
    protected function getStats(): array
    {
        $stats = [];
        $user = auth()->user();

        if (!$user) {
            return [];
        }

        // 1. Revenue (Owner only)
        if ($user->hasRole('owner')) {
            $revenue = Order::where('payment_status', Order::PAYMENT_PAID)->sum('total');
            $stats[] = Stat::make('Total Revenue', 'NPR ' . number_format($revenue, 2))
                ->description('Sum of all completed orders')
                ->descriptionIcon('heroicon-m-currency-rupee')
                ->color('success');
        }

        // 2. Total Orders (Owner and Order Fulfillment/Support)
        if ($user->hasAnyRole(['owner', 'order_fulfillment', 'support_staff'])) {
            $ordersCount = Order::count();
            $pendingOrders = Order::where('order_status', Order::STATUS_PENDING)->count();
            $stats[] = Stat::make('Total Orders', $ordersCount)
                ->description($pendingOrders . ' pending orders')
                ->descriptionIcon('heroicon-m-shopping-cart')
                ->color($pendingOrders > 0 ? 'warning' : 'info');
        }

        // 3. Low Stock Alerts (Owner, Content Manager)
        if ($user->hasAnyRole(['owner', 'content_manager'])) {
            $lowStockCount = Product::where('stock', '<=', 5)->count();
            $stats[] = Stat::make('Low Stock Products', $lowStockCount)
                ->description('Products with stock level <= 5')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color($lowStockCount > 0 ? 'danger' : 'success');
        }

        return $stats;
    }
}
