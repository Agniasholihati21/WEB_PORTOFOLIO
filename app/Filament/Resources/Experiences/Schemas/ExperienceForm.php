<?php

namespace App\Filament\Resources\Experiences\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;

class ExperienceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([

            Select::make('user_id')
                ->label('User')
                ->relationship('user', 'name')
                ->searchable()
                ->required(),

            TextInput::make('posisi')
                ->label('Posisi')
                ->required(),

            TextInput::make('nama_organisasi')
                ->label('Nama Organisasi')
                ->required(),

            DatePicker::make('tanggal_mulai')
                ->label('Tanggal Mulai')
                ->required(),

            DatePicker::make('tanggal_akhir')
                ->label('Tanggal Akhir'),

            Select::make('status')
                ->label('Status')
                ->options([
                    'ongoing' => 'Masih Berjalan',
                    'selesai' => 'Selesai',
                ])
                ->required(),

            Textarea::make('deskripsi')
                ->label('Deskripsi')
                ->required(),
        ]);
    }
}