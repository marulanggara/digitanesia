<?php

namespace App\Filament\Widgets;

use App\Models\PageView;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class VisitorStats extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected static bool $isLazy = false;

    protected ?string $heading = 'Pengunjung situs';

    protected ?string $description = 'Dihitung tanpa cookie. Orang yang sama di hari berbeda dihitung sebagai pengunjung baru.';

    protected int|array|null $columns = ['default' => 1, 'sm' => 2, 'xl' => 4];

    protected function getStats(): array
    {
        $month = PageView::visitorsPerDay(now()->subDays(29)->startOfDay());
        $week = array_filter($month, fn ($d) => $d >= now()->subDays(6)->toDateString(), ARRAY_FILTER_USE_KEY);

        return [
            Stat::make('Hari ini', $month[now()->toDateString()] ?? 0)->description('pengunjung'),
            Stat::make('7 hari terakhir', array_sum($week))->description('pengunjung'),
            Stat::make('30 hari terakhir', array_sum($month))->description('pengunjung'),
            Stat::make('Halaman dibuka (30 hari)', PageView::where('created_at', '>=', now()->subDays(29)->startOfDay())->count())
                ->description(PageView::where('created_at', '>=', now()->subDays(29)->startOfDay())->where('device', 'mobile')->count().' dari ponsel'),
        ];
    }
}
