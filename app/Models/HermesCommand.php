<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HermesCommand extends Model
{
    protected $fillable = [
        "telegram_user_id", "telegram_username", "command",
        "intent", "parameters", "status", "response_text", "processed_at",
    ];

    protected function casts(): array
    {
        return [
            "parameters" => "json",
            "processed_at" => "datetime",
        ];
    }
}
