<?php

namespace App\Filament\Resources\Events\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Schemas\Schema;

class EventForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required(),
                TextInput::make('slug')
                    ->required()
                    ->unique(ignoreRecord: true),
                DatePicker::make('event_date')
                    ->label('Tanggal Mulai')
                    ->required(),
                TimePicker::make('event_time')
                    ->label('Jam')
                    ->seconds(false),
                DatePicker::make('end_date')
                    ->label('Tanggal Selesai'),
                TextInput::make('location')
                    ->label('Lokasi/Tempat'),
                TextInput::make('organizer')
                    ->label('Penyelenggara/Bidang'),
                Textarea::make('description')
                    ->label('Deskripsi')
                    ->columnSpanFull(),
                Select::make('galleryItems')
                    ->label('Dokumentasi Foto')
                    ->relationship('galleryItems', 'title')
                    ->multiple()
                    ->preload()
                    ->columnSpanFull(),
                Select::make('type')
                    ->options([
                        'Sosialisasi & Edukasi' => 'Sosialisasi & Edukasi',
                        'Pelatihan & Pengembangan' => 'Pelatihan & Pengembangan',
                        'Pelayanan & Pendampingan' => 'Pelayanan & Pendampingan',
                        'Media & Informasi' => 'Media & Informasi',
                        'Rapat & Sidang' => 'Rapat & Sidang',
                        'Siaran' => 'Siaran',
                    ])
                    ->default('Sosialisasi & Edukasi'),
                FileUpload::make('featured_image')
                    ->label('Gambar Utama')
                    ->image()
                    ->disk('public')
                    ->columnSpanFull(),
                RichEditor::make('report_content')
                    ->label('Laporan Kegiatan')
                    ->columnSpanFull(),
                FileUpload::make('report_file')
                    ->label('File Laporan (PDF/Doc)')
                    ->acceptedFileTypes(['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'])
                    ->directory('event-reports')
                    ->columnSpanFull(),
                Select::make('station_id')
                    ->relationship('station', 'name')
                    ->required(),
            ]);
    }
}
