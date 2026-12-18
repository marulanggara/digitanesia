<?php

namespace App\Filament\Resources\Testimonials;

use App\Filament\ContentResource;
use App\Filament\Resources\Testimonials\Pages\ManageTestimonials;
use App\Models\Testimonial;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;

class TestimonialResource extends ContentResource
{
    protected static ?string $model = Testimonial::class;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedChatBubbleLeftRight;

    protected static ?string $modelLabel = 'Testimoni';

    protected static ?string $pluralModelLabel = 'Testimoni';

    protected static ?int $navigationSort = 4;

    protected static function fields(): array
    {
        return [
            TextInput::make('name')->label('Nama')->required(),
            TextInput::make('position')->label('Jabatan / perusahaan'),
            Textarea::make('quote')->label('Testimoni')->required()->rows(3),
            static::image('photo', 'testimonials')->label('Foto')->avatar(),
        ];
    }

    protected static function columns(): array
    {
        return [
            ImageColumn::make('photo')->disk('public')->circular(),
            TextColumn::make('name')->label('Nama')->searchable(),
            TextColumn::make('position')->label('Jabatan'),
        ];
    }

    public static function getPages(): array
    {
        return ['index' => ManageTestimonials::route('/')];
    }
}
