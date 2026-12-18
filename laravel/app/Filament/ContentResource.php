<?php

namespace App\Filament;

use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

/** Basis resource konten: urut drag & drop (kolom sort) + aktif/nonaktif. */
abstract class ContentResource extends Resource
{
    protected static string|\UnitEnum|null $navigationGroup = 'Konten';

    abstract protected static function fields(): array;

    abstract protected static function columns(): array;

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(1)->components([...static::fields(), Toggle::make('is_active')->label('Tampilkan')->default(true)]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([...static::columns(), ToggleColumn::make('is_active')->label('Tampil')])
            ->reorderable('sort')
            ->defaultSort('sort')
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([DeleteBulkAction::make()]);
    }

    protected static function image(string $name = 'image', string $dir = 'content'): FileUpload
    {
        return FileUpload::make($name)->label('Gambar')->image()->disk('public')->directory($dir)->imageEditor();
    }
}
