<?php

namespace App\Filament\Resources\Projects;

use App\Filament\ContentResource;
use App\Filament\Resources\Projects\Pages\ManageProjects;
use App\Models\Project;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;

class ProjectResource extends ContentResource
{
    protected static ?string $model = Project::class;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedBriefcase;

    protected static ?string $modelLabel = 'Portofolio';

    protected static ?string $pluralModelLabel = 'Portofolio';

    protected static ?int $navigationSort = 2;

    protected static function fields(): array
    {
        return [
            TextInput::make('title')->label('Judul')->required(),
            TextInput::make('meta')->label('Keterangan')->placeholder('Web app · Rental and point of sale · 2026'),
            Textarea::make('description')->label('Deskripsi')->rows(3),
            TextInput::make('slug')->label('Alamat halaman')->helperText('Otomatis dari judul. Dipakai di /projects/…')->unique(ignoreRecord: true)->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/')->maxLength(100),
            TagsInput::make('tags')->label('Tag (chip dan filter di beranda)'),
            static::image()->label('Gambar sampul (beranda)'),
            TextInput::make('image_alt')->label('Teks alternatif gambar'),
            TextInput::make('url')->label('Link (opsional)')->url(),
            Repeater::make('gallery')->label('Galeri (halaman detail)')->schema([
                FileUpload::make('image')->label('Gambar')->image()->disk('public')->directory('projects')->required(),
                TextInput::make('caption')->label('Keterangan gambar')->required(),
            ])->itemLabel(fn (array $state) => $state['caption'] ?? null)->addActionLabel('Tambah gambar'),
            Repeater::make('features')->label('Fitur (halaman detail)')->schema([
                TextInput::make('title')->label('Nama fitur')->required(),
                Textarea::make('text')->label('Penjelasan (opsional)')->rows(2),
            ])->itemLabel(fn (array $state) => $state['title'] ?? null)->addActionLabel('Tambah fitur'),
        ];
    }

    protected static function columns(): array
    {
        return [
            ImageColumn::make('image')->disk('public'),
            TextColumn::make('title')->label('Judul')->searchable(),
            TextColumn::make('meta')->label('Keterangan'),
        ];
    }

    public static function getPages(): array
    {
        return ['index' => ManageProjects::route('/')];
    }
}
