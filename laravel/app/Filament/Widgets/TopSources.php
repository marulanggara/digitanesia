<?php

namespace App\Filament\Widgets;

use App\Models\PageView;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class TopSources extends TableWidget
{
    protected static ?int $sort = 4;

    protected static bool $isLazy = false;

    protected int|string|array $columnSpan = 1;

    public function table(Table $table): Table
    {
        return $table
            ->heading('Asal pengunjung (30 hari)')
            ->query(fn () => PageView::where('created_at', '>=', now()->subDays(29)->startOfDay())
                ->selectRaw("min(id) as id, coalesce(referrer, 'Langsung / tidak diketahui') as source, count(*) as views")->groupBy('source')->orderByDesc('views')->limit(5))
            ->defaultKeySort(false)
            ->paginated(false)
            ->columns([TextColumn::make('source')->label('Sumber'), TextColumn::make('views')->label('Dibuka')->alignEnd()])
            ->emptyStateHeading('Belum ada kunjungan');
    }
}
