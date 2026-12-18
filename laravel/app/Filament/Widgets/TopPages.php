<?php

namespace App\Filament\Widgets;

use App\Models\PageView;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class TopPages extends TableWidget
{
    protected static ?int $sort = 3;

    protected static bool $isLazy = false;

    protected int|string|array $columnSpan = 1;

    public function table(Table $table): Table
    {
        return $table
            ->heading('Halaman terpopuler (30 hari)')
            ->query(fn () => PageView::where('created_at', '>=', now()->subDays(29)->startOfDay())
                ->selectRaw('min(id) as id, path, count(*) as views')->groupBy('path')->orderByDesc('views')->limit(5))
            ->defaultKeySort(false)
            ->paginated(false)
            ->columns([TextColumn::make('path')->label('Halaman'), TextColumn::make('views')->label('Dibuka')->alignEnd()])
            ->emptyStateHeading('Belum ada kunjungan');
    }
}
