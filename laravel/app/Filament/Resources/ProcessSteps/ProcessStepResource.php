<?php

namespace App\Filament\Resources\ProcessSteps;

use App\Filament\ContentResource;
use App\Filament\Resources\ProcessSteps\Pages\ManageProcessSteps;
use App\Models\ProcessStep;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;

class ProcessStepResource extends ContentResource
{
    protected static ?string $model = ProcessStep::class;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedListBullet;

    // Proses tidak lagi tampil di situs; data tetap ada di database.
    protected static bool $shouldRegisterNavigation = false;

    protected static ?string $modelLabel = 'Tahap Proses';

    protected static ?string $pluralModelLabel = 'Tahap Proses';

    protected static ?int $navigationSort = 3;

    protected static function fields(): array
    {
        return [
            TextInput::make('title')->label('Judul')->required(),
            Textarea::make('description')->label('Deskripsi')->rows(2),
        ];
    }

    protected static function columns(): array
    {
        return [
            TextColumn::make('title')->label('Judul'),
            TextColumn::make('description')->label('Deskripsi')->limit(60),
        ];
    }

    public static function getPages(): array
    {
        return ['index' => ManageProcessSteps::route('/')];
    }
}
