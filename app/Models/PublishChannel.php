<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PublishChannel extends Model
{
    protected $fillable = [
        'user_id', 'name', 'type',
        'tg_bot_token', 'tg_chat_id',
        'webhook_url', 'auth_type', 'auth_login', 'auth_secret',
        'field_mapping', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'tg_bot_token' => 'encrypted',
            'auth_secret' => 'encrypted',
            'field_mapping' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
