<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Event extends Model
{
    protected $fillable = [
        'station_id', 'title', 'slug', 'description',
        'event_date', 'event_time', 'end_date',
        'location', 'organizer', 'type',
        'featured_image', 'report_content', 'report_file',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'event_time' => 'datetime',
            'end_date' => 'date',
            'is_published' => 'boolean',
        ];
    }

    public function station(): BelongsTo
    {
        return $this->belongsTo(Station::class);
    }

    public function galleryItems(): BelongsToMany
    {
        return $this->belongsToMany(GalleryItem::class, 'event_gallery_items')
            ->withPivot('order')
            ->orderByPivot('order');
    }
}
