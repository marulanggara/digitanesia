<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\ContactMessages\ContactMessageResource;
use App\Models\ContactMessage;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LatestMessages extends TableWidget
{
    protected static ?int $sort = 6;

    protected static bool $isLazy = false;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('Pesan terbaru')
            ->query(fn () => ContactMessage::query()->latest()->limit(5))
            ->paginated(false)
            ->columns([
                TextColumn::make('name')->label('Nama')->weight(fn ($record) => $record->read_at ? null : 'bold'),
                TextColumn::make('email'),
                TextColumn::make('message')->label('Pesan')->limit(60),
                TextColumn::make('created_at')->label('Dikirim')->since(),
            ])
            ->recordUrl(ContactMessageResource::getUrl())
            ->emptyStateHeading('Belum ada pesan');
    }
}
