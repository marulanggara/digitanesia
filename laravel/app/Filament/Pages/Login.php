<?php

namespace App\Filament\Pages;

use Filament\Auth\Pages\Login as BaseLogin;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;

class Login extends BaseLogin
{
    // Kunci tetap 'email': pesan gagal login dan provider memakai nama itu.
    protected function getEmailFormComponent(): Component
    {
        return TextInput::make('email')->label('Email atau username')->required()->autocomplete('username')->autofocus();
    }

    protected function getPasswordFormComponent(): Component
    {
        return parent::getPasswordFormComponent()->label('Password atau PIN');
    }
}
