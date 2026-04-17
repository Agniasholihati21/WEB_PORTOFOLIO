<?php

namespace App\Filament\Resources\Projects\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([

            Select::make('user_id')
                ->label('User')
                ->relationship('user', 'name')
                ->searchable()
                ->required(),

            TextInput::make('project_title')
                ->label('project_title')
                ->required(),

            TextInput::make('project_type')
                ->label('project_type')
                ->required(),

            DatePicker::make('tanggal_mulai')
                ->label('tanggal Mulai')
                ->required(),

            DatePicker::make('tanggal_akhir')
                ->label('tanggal Akhir'),

            Textarea::make('deskripsi')
                ->label('deskripsi')
                ->required(),
        ]);
    }
}