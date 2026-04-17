<?php

namespace App\Filament\Resources\Profiles\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;

class ProfilesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->label('User'),

                TextColumn::make('username')
                    ->label('Username'),

               ImageColumn::make('foto_profil')
                    ->label('Foto profile')
                    ->disk('public')
                    ->circular()
                    ->url(fn ($record) => asset('storage/' . $record->foto_profil)),

                TextColumn::make('visi_profesional') 
                    ->label('Visi profesional')
                    ->limit(30)
                    ->wrap(),

                TextColumn::make('misi_profesional')
                    ->label('Misi_profesional')
                    ->limit(30)
                    ->wrap(),

                TextColumn::make('location')
                    ->label('Location'),

                TextColumn::make('date_of_birth')
                    ->label('Tanggal Lahir')
                    ->date(),
            ])

            ->recordActions([
                EditAction::make(),
            ])

            ->toolbarActions([
                BulkActionGroup::make([
                ]),
            ]);
    }
}