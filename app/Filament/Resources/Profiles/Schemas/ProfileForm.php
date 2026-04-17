<?php

namespace App\Filament\Resources\Profiles\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\DatePicker;

class ProfileForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([ // 

            Select::make('user_id')
                ->label('User')
                ->relationship('user', 'name')
                ->searchable()
                ->required(),

            TextInput::make('username')
                ->label('Username')
                ->required(),

            FileUpload::make('foto_profil')
                ->image()
                ->directory('profile')
                ->disk('public')
                ->visibility('public') 
                ->required(),

            Textarea::make('ringkasan_bio')
                ->label('Ringkasan Bio')
                ->required(),

            Textarea::make('visi_profesional')
                ->label('Visi Profesional')
                ->required(),

            Textarea::make('misi_profesional')
                ->label('Misi Profesional')
                ->required(),

            TextInput::make('location')
                ->label('Lokasi')
                ->required(),

            DatePicker::make('date_of_birth')
                ->label('Tanggal Lahir')
                ->required(),
        ]);
    }
}