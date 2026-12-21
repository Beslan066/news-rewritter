<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
    'name',
    'email',
    'password',
    'token_balance',
    'is_active',
];

protected function casts(): array
{
    return [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
    ];
}

public function prompts()
{
    return $this->hasMany(Prompt::class);
}

public function sources()
{
    return $this->hasMany(Source::class);
}

public function articles()
{
    return $this->hasMany(Article::class);
}

public function hasActiveSubscription(): bool
{
    return $this->is_active 
        && $this->token_balance >= 500 
        && $this->subscription_ends_at !== null 
        && $this->subscription_ends_at->isFuture();
}

}
