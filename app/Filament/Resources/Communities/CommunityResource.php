<?php

namespace App\Filament\Resources\Communities;

use App\Filament\Resources\Communities\Pages\ManageCommunities;
use App\Models\Community;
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

class CommunityResource extends Resource
{
    protected static ?string $model = Community::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make("name")->required(),
                Textarea::make("description"),
                FileUpload::make("cover_image")->image(),
                FileUpload::make("logo")->image()->disk("public")->directory("community-logos"),
                Select::make("station_id")->relationship("station", "name")->required(),
                Toggle::make("is_active"),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make("name")->searchable(),
                TextColumn::make("studios_count")->counts("studios")->label("Studio"),
                TextColumn::make("approved_members_count")->counts("approvedMembers")->label("Anggota"),
                TextColumn::make("projects_count")->counts("projects")->label("Proyek"),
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
            "index" => ManageCommunities::route("/"),
        ];
    }
}
