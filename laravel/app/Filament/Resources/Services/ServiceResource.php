<?php

namespace App\Filament\Resources\Services;

use App\Filament\ContentResource;
use App\Filament\Resources\Services\Pages\ManageServices;
use App\Models\Service;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;

class ServiceResource extends ContentResource
{
    protected static ?string $model = Service::class;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedWrenchScrewdriver;

    protected static ?string $modelLabel = 'Layanan';

    protected static ?string $pluralModelLabel = 'Layanan';

    protected static ?int $navigationSort = 1;

    protected static function fields(): array
    {
        return [
            TextInput::make('title')->label('Judul')->required(),
            Textarea::make('description')->label('Deskripsi')->rows(3),
            static::image(),
        ];
    }

    protected static function columns(): array
    {
        return [
            ImageColumn::make('image')->disk('public'),
            TextColumn::make('title')->label('Judul')->searchable(),
        ];
    }

    public static function getPages(): array
    {
        return ['index' => ManageServices::route('/')];
    }
}
