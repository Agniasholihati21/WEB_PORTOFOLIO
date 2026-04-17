<?php

namespace App\Filament\Resources\Contacts\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;

class ContactForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([

            Select::make('user_id')
                ->label('User')
                ->relationship('user', 'name')
                ->searchable()
                ->required(),

            Select::make('jenis_kontak')
                ->label('Jenis Kontak')
                ->options([
                    'INSTAGRAM' => 'Instagram',
                    'EMAIL' => 'Email',
                    'WHATSAPP' => 'WhatsApp',
                ])
                ->required(),

            TextInput::make('kontak')
                ->label('Kontak')
                ->placeholder('Masukkan username / email / nomor')
                ->required(),
        ]);
    }
}