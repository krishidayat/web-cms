<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CommunityProject extends Model
{
    protected $table = 'community_projects';

    protected $fillable = [
        'community_id', 'station_id', 'name', 'slug', 'description',
        'type', 'cover_image', 'status', 'created_by',
    ];

    public function community(): BelongsTo
    {
        return $this->belongsTo(Community::class);
    }

    public function station(): BelongsTo
    {
        return $this->belongsTo(Station::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function members(): HasMany
    {
        return $this->hasMany(CommunityProjectMember::class, 'community_project_id');
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class, 'project_id');
    }

    public function episodes(): HasMany
    {
        return $this->hasMany(Episode::class, 'project_id');
    }
}
