<?php

namespace App\Filament\Pages;

use Filament\Auth\Pages\EditProfile as BaseEditProfile;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;

/** Profil: nama dan kata sandi boleh diganti. Email dikunci karena email itulah yang terdaftar di ADMIN_EMAILS. */
class EditProfile extends BaseEditProfile
{
    protected function getEmailFormComponent(): Component
    {
        return TextInput::make('email')
            ->label('Email masuk')
            ->disabled()
            ->dehydrated(false)
            ->helperText('Email masuk tidak bisa diubah di sini.');
    }
}
