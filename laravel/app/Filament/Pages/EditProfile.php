<?php

namespace App\Filament\Pages;

use Filament\Auth\Pages\EditProfile as BaseEditProfile;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class EditProfile extends BaseEditProfile
{
    public function form(Schema $schema): Schema
    {
        return $schema->components([
            $this->getNameFormComponent(),
            $this->getEmailFormComponent(),
            TextInput::make('username')->label('Username')->autocomplete('username')->alphaDash()->maxLength(50)->unique(ignoreRecord: true)
                ->helperText('Boleh dipakai untuk login selain email.'),
            $this->getPasswordFormComponent(),
            $this->getPasswordConfirmationFormComponent(),
            TextInput::make('pin')->label('PIN')->password()->revealable()->regex('/^\d{8}$/')->length(8)->inputMode('numeric')->autocomplete('off')
                ->validationMessages(['regex' => 'PIN harus 8 angka.'])
                ->helperText('8 angka, bisa dipakai login sebagai pengganti password. Kosongkan jika tidak ingin mengubah.')
                ->dehydrated(fn (?string $state) => filled($state)),
            $this->getCurrentPasswordFormComponent(),
        ]);
    }

    // Mengubah PIN sama sensitifnya dengan password, jadi minta password saat ini.
    protected function getCurrentPasswordFormComponent(): Component
    {
        return parent::getCurrentPasswordFormComponent()
            ->visible(fn (Get $get): bool => filled($get('password')) || filled($get('pin')) || ($get('email') !== $this->getUser()->getAttributeValue('email')));
    }
}
