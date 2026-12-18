<?php

namespace App\Filament\Widgets;

use App\Models\PageView;
use Filament\Widgets\ChartWidget;

class VisitorsChart extends ChartWidget
{
    protected static ?int $sort = 2;

    protected static bool $isLazy = false;

    protected ?string $heading = 'Pengunjung 30 hari terakhir';

    protected ?string $maxHeight = '260px';

    protected int|string|array $columnSpan = 'full';

    protected function getData(): array
    {
        $from = now()->subDays(29)->startOfDay();
        $uniques = PageView::visitorsPerDay($from);
        $views = PageView::where('created_at', '>=', $from)->selectRaw('date(created_at) as d, count(*) as c')->groupBy('d')->pluck('c', 'd');
        $days = collect(range(0, 29))->map(fn ($i) => $from->copy()->addDays($i)->toDateString());

        return [
            'labels' => $days->map(fn ($d) => date('d M', strtotime($d)))->all(),
            'datasets' => [
                ['label' => 'Pengunjung', 'data' => $days->map(fn ($d) => $uniques[$d] ?? 0)->all(), 'borderColor' => '#00bfa6', 'backgroundColor' => '#00bfa61f', 'fill' => true, 'tension' => .3],
                ['label' => 'Halaman dibuka', 'data' => $days->map(fn ($d) => $views[$d] ?? 0)->all(), 'borderColor' => '#0f2a2a', 'borderDash' => [4, 4], 'tension' => .3],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getOptions(): array
    {
        return ['scales' => ['y' => ['beginAtZero' => true, 'ticks' => ['precision' => 0]]]];
    }
}
