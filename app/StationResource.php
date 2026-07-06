<?php
// app/Filament/Resources/StationResource.php
namespace App\Filament\Resources;

use App\Filament\Resources\StationResource\Pages;
use App\Models\Station;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Support\Colors\Color;

class StationResource extends Resource
{
    protected static ?string $model = Station::class;
    protected static ?string $navigationIcon = 'heroicon-o-radio';
    protected static ?string $navigationLabel = 'Station Radio';
    protected static ?string $navigationGroup = 'Radio Management';
    protected static ?int $navigationSort = 1;
    protected static ?bool $shouldRegisterNavigation = false;
    protected static ?string $modelLabel = 'Station';
    protected static ?string $pluralModelLabel = 'Stations';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Informasi Station')
                ->schema([
                    Forms\Components\TextInput::make('name')
                        ->label('Nama Station')
                        ->required()
                        ->maxLength(100)
                        ->placeholder('KbrBaik Jakarta'),

                    Forms\Components\TextInput::make('slug')
                        ->label('Slug (URL)')
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->maxLength(50)
                        ->placeholder('jakarta')
                        ->helperText('Dipakai untuk mount point dan URL stream'),

                    Forms\Components\TextInput::make('city')
                        ->label('Kota')
                        ->required()
                        ->maxLength(100),

                    Forms\Components\Textarea::make('description')
                        ->label('Deskripsi')
                        ->rows(2),

                    Forms\Components\TextInput::make('genre')
                        ->label('Genre')
                        ->default('Christian'),

                    Forms\Components\FileUpload::make('logo_path')
                        ->label('Logo Station')
                        ->image()
                        ->directory('station-logos')
                        ->maxSize(2048),
                ])->columns(2),

            Forms\Components\Section::make('Konfigurasi Streaming')
                ->schema([
                    Forms\Components\TextInput::make('mount_point')
                        ->label('Mount Point Icecast')
                        ->required()
                        ->placeholder('/live/jakarta')
                        ->helperText('Harus sesuai icecast.xml'),

                    Forms\Components\TextInput::make('harbor_port')
                        ->label('Harbor Port (Live Input)')
                        ->numeric()
                        ->required()
                        ->placeholder('9002')
                        ->helperText('Port untuk DJ connect via Butt/Mixxx'),

                    Forms\Components\TextInput::make('stream_url')
                        ->label('URL Stream Publik')
                        ->url()
                        ->placeholder('https://kbrbaik.live/stream/live/jakarta'),

                    Forms\Components\TextInput::make('max_listeners')
                        ->label('Max Pendengar')
                        ->numeric()
                        ->default(50),
                ])->columns(2),

            Forms\Components\Section::make('Status')
                ->schema([
                    Forms\Components\Toggle::make('is_active')
                        ->label('Station Aktif')
                        ->default(true),

                    Forms\Components\Toggle::make('is_live')
                        ->label('Sedang Live Input')
                        ->disabled()
                        ->helperText('Diupdate otomatis oleh sistem'),
                ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('logo_path')
                    ->label('')
                    ->circular()
                    ->defaultImageUrl(fn($record) => 'https://ui-avatars.com/api/?name='.$record->slug.'&background=1D9E75&color=fff')
                    ->size(36),

                Tables\Columns\TextColumn::make('name')
                    ->label('Station')
                    ->searchable()
                    ->sortable()
                    ->weight('medium'),

                Tables\Columns\TextColumn::make('city')
                    ->label('Kota')
                    ->badge()
                    ->color('gray'),

                Tables\Columns\TextColumn::make('mount_point')
                    ->label('Mount Point')
                    ->fontFamily('mono')
                    ->size('sm')
                    ->color('gray'),

                Tables\Columns\TextColumn::make('harbor_port')
                    ->label('Live Port')
                    ->fontFamily('mono')
                    ->size('sm'),

                Tables\Columns\TextColumn::make('listener_count')
                    ->label('Pendengar')
                    ->numeric()
                    ->sortable()
                    ->badge()
                    ->color(fn($state) => $state > 0 ? 'success' : 'gray'),

                Tables\Columns\IconColumn::make('is_live')
                    ->label('Live')
                    ->boolean()
                    ->trueIcon('heroicon-o-signal')
                    ->falseIcon('heroicon-o-signal-slash')
                    ->trueColor('success')
                    ->falseColor('gray'),

                Tables\Columns\ToggleColumn::make('is_active')
                    ->label('Aktif'),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Status Aktif'),
                Tables\Filters\TernaryFilter::make('is_live')
                    ->label('Sedang Live'),
            ])
            ->actions([
                Tables\Actions\Action::make('listen')
                    ->label('Dengarkan')
                    ->icon('heroicon-o-play-circle')
                    ->url(fn(Station $record) => $record->stream_url)
                    ->openUrlInNewTab()
                    ->color('success'),

                Tables\Actions\Action::make('manage_tracks')
                    ->label('Audio Library')
                    ->icon('heroicon-o-musical-note')
                    ->url(fn(Station $record) => route('filament.admin.resources.tracks.index', ['tableFilters[station][value]' => $record->id]))
                    ->color('info'),

                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('id', 'asc')
            ->poll('10s'); // Auto-refresh listener count setiap 10 detik
    }

    public static function getRelations(): array
    {
        return [
            // RelationManagers\TracksRelationManager::class,
            // RelationManagers\ShowsRelationManager::class,
            // RelationManagers\SchedulesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListStations::route('/'),
            'create' => Pages\CreateStation::route('/create'),
            'edit'   => Pages\EditStation::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('is_active', true)->count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'success';
    }
}
