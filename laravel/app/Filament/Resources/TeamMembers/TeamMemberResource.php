<?php

namespace App\Filament\Resources\TeamMembers;

use App\Filament\ContentResource;
use App\Filament\Resources\TeamMembers\Pages\ManageTeamMembers;
use App\Models\TeamMember;
use Filament\Forms\Components\TextInput;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;

class TeamMemberResource extends ContentResource
{
    protected static ?string $model = TeamMember::class;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static ?string $modelLabel = 'Tim';

    protected static ?string $pluralModelLabel = 'Tim';

    protected static ?int $navigationSort = 5;

    protected static function fields(): array
    {
        return [
            TextInput::make('name')->label('Nama')->required(),
            TextInput::make('position')->label('Jabatan'),
            static::image('photo', 'team')->label('Foto')->avatar(),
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
        return ['index' => ManageTeamMembers::route('/')];
    }
}
