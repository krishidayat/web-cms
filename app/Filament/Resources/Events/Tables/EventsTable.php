<?php

namespace App\Filament\Resources\Events\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\BooleanColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class EventsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('featured_image')
                    ->square()
                    ->toggleable(),
                TextColumn::make('station.name')
                    ->searchable(),
                TextColumn::make('event_date')
                    ->label('Tanggal')
                    ->date()
                    ->sortable(),
                TextColumn::make('title')
                    ->searchable(),
                TextColumn::make('location')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('organizer')
                    ->label('Bidang')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('type')
                    ->badge(),
                BooleanColumn::make('is_published')
                    ->label('Published')
                    ->boolean()
                    ->toggleable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('event_date', 'desc')
            ->filters([])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
