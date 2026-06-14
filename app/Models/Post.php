<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Post extends Model
{
    protected $fillable = [
        "station_id", "studio_id", "category_id", "project_id", "title", "slug", "excerpt", "body",
        "featured_image", "audio_url", "video_url", "body_format", "lead", "quote", "resume", "author", "type", "is_published", "published_at", "source_url",
    ];

    protected function casts(): array
    {
        return [
            "is_published" => "boolean",
            "published_at" => "datetime",
        ];
    }

    public function station(): BelongsTo
    {
        return $this->belongsTo(Station::class);
    }

    public function studio(): BelongsTo
    {
        return $this->belongsTo(Studio::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(CommunityProject::class, "project_id");
    }
}