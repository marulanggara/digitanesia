<?php

namespace App\Filament\Resources\ContactMessages;

use App\Filament\Resources\ContactMessages\Pages\ManageContactMessages;
use App\Models\ContactMessage;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ContactMessageResource extends Resource
{
    protected static ?string $model = ContactMessage::class;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedEnvelope;

    protected static ?string $modelLabel = 'Pesan Masuk';

    protected static ?string $pluralModelLabel = 'Pesan Masuk';

    public static function getNavigationBadge(): ?string
    {
        return ContactMessage::whereNull('read_at')->count() ?: null;
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextEntry::make('name')->label('Nama'),
            TextEntry::make('email')->copyable(),
            TextEntry::make('phone')->label('Telepon')->placeholder('-'),
            TextEntry::make('company_name')->label('Perusahaan')->placeholder('-'),
            TextEntry::make('job_title')->label('Jabatan')->placeholder('-'),
            TextEntry::make('timeline')->label('Timeline')->placeholder('-'),
            TextEntry::make('created_at')->label('Dikirim')->dateTime('d M Y H:i'),
            TextEntry::make('message')->label('Pesan')->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                IconColumn::make('read_at')->label('')->boolean()->getStateUsing(fn ($record) => ! $record->read_at)
                    ->trueIcon(Heroicon::Envelope)->falseIcon(Heroicon::OutlinedEnvelopeOpen),
                TextColumn::make('name')->label('Nama')->searchable(),
                TextColumn::make('email')->searchable(),
                TextColumn::make('company_name')->label('Perusahaan'),
                TextColumn::make('created_at')->label('Dikirim')->since()->sortable(),
            ])
            ->recordActions([
                // Membuka pesan = menandainya sudah dibaca.
                ViewAction::make()->mutateRecordDataUsing(function (array $data, $record) {
                    $record->read_at ?? $record->update(['read_at' => now()]);

                    return $data;
                }),
                Action::make('toggleRead')
                    ->label(fn ($record) => $record->read_at ? 'Tandai belum dibaca' : 'Tandai dibaca')
                    ->icon(fn ($record) => $record->read_at ? Heroicon::OutlinedEnvelope : Heroicon::OutlinedEnvelopeOpen)
                    ->action(fn ($record) => $record->update(['read_at' => $record->read_at ? null : now()])),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkAction::make('markRead')->label('Tandai dibaca')->icon(Heroicon::OutlinedEnvelopeOpen)->deselectRecordsAfterCompletion()
                    ->action(fn ($records) => $records->each(fn ($r) => $r->read_at ?? $r->update(['read_at' => now()]))),
                DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageContactMessages::route('/')];
    }
}
