<?php

namespace App\Filament\Resources\RencanaKerjas;

use App\Filament\Resources\RencanaKerjas\Pages\ManageRencanaKerjas;
use App\Models\RencanaKerja;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class RencanaKerjaResource extends Resource
{
    protected static ?string $model = RencanaKerja::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

        public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Forms\Components\Select::make('station_id')
                    ->relationship('station', 'name')->default(2),
                \Filament\Forms\Components\Select::make('bidang_no')
                    ->options(['1'=>'1','2'=>'2','3'=>'3','4'=>'4','5'=>'5','6'=>'6'])->label('No Bidang'),
                \Filament\Forms\Components\TextInput::make('bidang')->required(),
                \Filament\Forms\Components\TextInput::make('entitas')->label('Bidang/Komisi/Desk')->required(),
                \Filament\Forms\Components\TextInput::make('program')->label('Program/Kegiatan')->required(),
                \Filament\Forms\Components\TextInput::make('tujuan')->label('Tujuan/Sasaran'),
                \Filament\Forms\Components\TextInput::make('waktu'),
                \Filament\Forms\Components\TextInput::make('tempat'),
                \Filament\Forms\Components\TextInput::make('anggaran'),
                \Filament\Forms\Components\TextInput::make('keterangan'),
                \Filament\Forms\Components\Select::make('kategori')
                    ->options(['Sosialisasi & Edukasi'=>'Sosialisasi & Edukasi','Pelatihan & Pengembangan'=>'Pelatihan & Pengembangan','Pelayanan & Pendampingan'=>'Pelayanan & Pendampingan','Media & Informasi'=>'Media & Informasi','Rapat & Sidang'=>'Rapat & Sidang']),
                \Filament\Forms\Components\Toggle::make('is_active')->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\TextColumn::make('bidang_no')->label('#')->sortable(),
                \Filament\Tables\Columns\TextColumn::make('bidang')->sortable(),
                \Filament\Tables\Columns\TextColumn::make('entitas')->label('Pelaksana'),
                \Filament\Tables\Columns\TextColumn::make('program')->label('Program')->searchable(),
                \Filament\Tables\Columns\TextColumn::make('kategori')->badge(),
                \Filament\Tables\Columns\IconColumn::make('is_active')->boolean(),
            ])
            ->defaultSort('bidang_no', 'asc')
            ->filters([])
            ->recordActions([
                \Filament\Actions\EditAction::make(),
                \Filament\Actions\DeleteAction::make(),
            ])
            ->toolbarActions([
                \Filament\Actions\BulkActionGroup::make([
                    \Filament\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageRencanaKerjas::route('/'),
        ];
    }
}
