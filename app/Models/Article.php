<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $fillable = [
        'user_id', 'source_id', 'original_url', 'content_hash',
        'original_title', 'original_text', 'rewritten_text','image_path',
        'tokens_used', 'status', 'published_logs'
    ];

    protected function casts(): array
    {
        return [
            'published_logs' => 'array'
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function source()
    {
        return $this->belongsTo(Source::class);
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->image_path ? asset('storage/' . $this->image_path) : null;
    }

}
