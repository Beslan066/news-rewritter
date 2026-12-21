<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Source extends Model
{
    protected $fillable = ['user_id', 'prompt_id', 'name', 'type', 'url', 'is_active', 'last_parsed_at'];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'last_parsed_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function prompt()
    {
        return $this->belongsTo(Prompt::class);
    }

    public function articles()
    {
        return $this->hasMany(Article::class);
    }
}
