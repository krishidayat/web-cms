<?php

namespace App\Filament\Resources\SocialLinks\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class SocialLinkForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('platform')
                    ->options([
                        'youtube' => 'YouTube',
                        'instagram' => 'Instagram',
                        'twitter' => 'Twitter / X',
                        'facebook' => 'Facebook',
                        'tiktok' => 'TikTok',
                        'whatsapp' => 'WhatsApp',
                        'telegram' => 'Telegram',
                        'website' => 'Website',
                        'other' => 'Lainnya',
                    ])
                    ->required(),
                TextInput::make('label')
                    ->required(),
                TextInput::make('url')
                    ->label('URL Profil'),
                Textarea::make('embed_code')
                    ->label('Embed Code (HTML)')
                    ->helperText('Paste kode embed dari YouTube/Instagram untuk ditampilkan di halaman')
                    ->columnSpanFull(),
                Select::make('station_id')
                    ->relationship('station', 'name')
                    ->required(),
                Toggle::make('is_active')
                    ->default(true),
            ]);
    }
}
