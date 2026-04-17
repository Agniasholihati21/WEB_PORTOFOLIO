<?php

namespace App\Filament\Resources\Experiences\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;

class ExperiencesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')->label('User'),
                TextColumn::make('posisi')->label('Posisi'),
                TextColumn::make('nama_organisasi')->label('Nama Organisasi'),
                TextColumn::make('tanggal_mulai')->date(),
                TextColumn::make('tanggal_akhir')->date(),
                TextColumn::make('status')->label('Status'),
                TextColumn::make('deskripsi')->label('Deskripsi'),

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