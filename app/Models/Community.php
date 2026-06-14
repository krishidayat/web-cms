<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Community extends Model
{
    protected $fillable = [
        "name", "slug", "description", "cover_image", "logo",
        "created_by", "station_id", "stream_url", "is_active",
        "manager", "pic_name", "region", "city", "vision", "mission",
        "partner_web", "partner_radio", "partner_spotify", "partner_youtube", "partner_local",
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, "created_by");
    }

    public function station(): BelongsTo
    {
        return $this->belongsTo(Station::class);
    }

    public function members(): HasMany
    {
        return $this->hasMany(CommunityMember::class);
    }

    public function approvedMembers(): HasMany
    {
        return $this->hasMany(CommunityMember::class)->where("status", "approved");
    }

    public function projects(): HasMany
    {
        return $this->hasMany(CommunityProject::class);
    }

    public function studios(): HasMany
    {
        return $this->hasMany(Studio::class);
    }

    public function approvedStudios(): HasMany
    {
        return $this->hasMany(Studio::class)->where("is_active", true);
    }
}
