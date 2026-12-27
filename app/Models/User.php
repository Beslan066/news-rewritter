<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'token_balance',
        'is_active',
        'plan_name',
        'subscription_ends_at',
        'is_admin',
        'personal_discount'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'subscription_ends_at' => 'datetime',
            'is_admin' => 'boolean'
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

    public function publishChannels()
    {
        return $this->hasMany(PublishChannel::class);
    }

    public function canPublishTelegram(): bool
    {
        return $this->hasActiveSubscription() 
            && in_array($this->plan_name, ['Редакция', 'Медиахолдинг']);
    }

    public function canPublishWebsite(): bool
    {
        return $this->hasActiveSubscription() 
            && $this->plan_name === 'Медиахолдинг';
    }

        public function maxSourcesLimit(): int
    {
        if (!$this->hasActiveSubscription()) {
            return 0;
        }

        return match ($this->plan_name) {
            'Медиахолдинг' => 100,
            'Редакция' => 25,
            default => 10, // Тариф «Старт»
        };
    }

    public function canAddSource(): bool
    {
        return $this->sources()->count() < $this->maxSourcesLimit();
    }


}
