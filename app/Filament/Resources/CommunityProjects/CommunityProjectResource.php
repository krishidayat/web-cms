<?php

namespace App\Filament\Resources\CommunityProjects;

use App\Filament\Resources\CommunityProjects\Pages\ManageCommunityProjects;
use App\Models\CommunityProject;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CommunityProjectResource extends Resource
{
    protected static ?string $model = CommunityProject::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Forms\Components\TextInput::make('name')->required(),
                \Filament\Forms\Components\Textarea::make('description'),
                \Filament\Forms\Components\Select::make('community_id')->relationship('community', 'name')->required(),
                \Filament\Forms\Components\Select::make('station_id')->relationship('station', 'name')->required(),
                \Filament\Forms\Components\Select::make('type')->options(['content' => 'Konten', 'podcast' => 'Podcast', 'series' => 'Series', 'campaign' => 'Kampanye']),
                \Filament\Forms\Components\Select::make('status')->options(['draft' => 'Draft', 'active' => 'Aktif', 'archived' => 'Arsip']),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\TextColumn::make('name')->searchable(),
                \Filament\Tables\Columns\TextColumn::make('community.name')->label('Komunitas'),
                \Filament\Tables\Columns\TextColumn::make('type')->badge(),
                \Filament\Tables\Columns\TextColumn::make('status')->badge(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageCommunityProjects::route('/'),
        ];
    }
}
