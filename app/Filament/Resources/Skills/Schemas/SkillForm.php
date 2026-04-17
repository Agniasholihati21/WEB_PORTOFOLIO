<?php

namespace App\Filament\Resources\Skills\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;

class SkillForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([

            Select::make('user_id')
                ->label('User')
                ->relationship('user', 'name')
                ->searchable()
                ->required(),

            TextInput::make('nama_skill')
                ->label('Nama Skill')
                ->required(),

            Select::make('tingkat_kemampuan')
                ->label('Tingkat Kemampuan')
                ->options([
                    'BEGINNER' => 'Beginner',
                    'INTERMEDIATE' => 'Intermediate',
                    'ADVANCED' => 'Advanced',
                    'EXPERT' => 'Expert',
                ])
                ->required(),

            TextInput::make('kategori')
                ->label('Kategori')
                ->required(),
        ]);
    }
}