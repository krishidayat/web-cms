<?php

namespace App\Filament\Resources\Studios;

use App\Filament\Resources\Studios\Pages\ManageStudios;
use App\Models\Studio;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use UnitEnum;

class StudioResource extends Resource
{
    protected static ?string $model = Studio::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMusicalNote;

    protected static UnitEnum|string|null $navigationGroup = "Komunitas";

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make("Informasi Studio")
                    ->columns(2)
                    ->schema([
                        TextInput::make("name")->label("Nama Studio")->required(),
                        TextInput::make("slug")->required()->unique(ignoreRecord: true),
                        Select::make("community_id")->relationship("community", "name")->required(),
                        Select::make("station_id")->relationship("station", "name")->required(),
                        TextInput::make("location")->label("Lokasi"),
                        TextInput::make("contact")->label("Kontak"),
                        Textarea::make("description")->columnSpanFull(),
                        FileUpload::make("logo")->image(),
                        Toggle::make("is_active")->default(true),
                    ]),
                Section::make("Produk Media")
                    ->columns(2)
                    ->schema([
                        TextInput::make("community.stream_url")->label("Live Streaming URL")->url(),
                        TextInput::make("youtube_url")->label("YouTube URL")->url(),
                        TextInput::make("spotify_url")->label("Spotify URL")->url(),
                        TextInput::make("website_url")->label("Website URL")->url(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make("name")->label("Studio")->searchable(),
                TextColumn::make("community.name")->label("Komunitas"),
                TextColumn::make("location")->label("Lokasi"),
                TextColumn::make("episodes_count")->counts("episodes")->label("Episode"),
                IconColumn::make("community.stream_url")->label("Live")->boolean(fn($state) => !empty($state)),
                IconColumn::make("youtube_url")->label("YT")->boolean(fn($state) => !empty($state)),
                IconColumn::make("spotify_url")->label("Spotify")->boolean(fn($state) => !empty($state)),
                IconColumn::make("is_active")->boolean(),
            ])
            ->filters([])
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
            "index" => ManageStudios::route("/"),
        ];
    }
}
