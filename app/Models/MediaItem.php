<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MediaItem extends Model
{
    protected $fillable = [
        'station_id', 'platform', 'title', 'url',
        'video_id', 'thumbnail', 'sort_order', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function station(): BelongsTo
    {
        return $this->belongsTo(Station::class);
    }

    public function getThumbnailUrlAttribute(): string
    {
        if ($this->thumbnail) {
            return $this->thumbnail;
        }
        if ($this->video_id && in_array($this->platform, ['youtube', 'youtube_short'])) {
            return "https://img.youtube.com/vi/{$this->video_id}/mqdefault.jpg";
        }
        return '';
    }

    public function getEmbedUrlAttribute(): string
    {
        if ($this->video_id && $this->platform === 'youtube') {
            return "https://www.youtube.com/embed/{$this->video_id}";
        }
        if ($this->video_id && $this->platform === 'youtube_short') {
            return "https://www.youtube.com/embed/{$this->video_id}";
        }
        return $this->url;
    }
}
