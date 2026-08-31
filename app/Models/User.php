<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'avatar',
        'quick_access',
        'quick_login',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => 'string',
            'quick_access' => 'array',
            'quick_login' => 'boolean',
        ];
    }

    public function isAdmin(): bool
    {
        return ($this->role ?? 'guest') === 'admin';
    }

    public function isCashier(): bool
    {
        return ($this->role ?? 'guest') === 'cashier';
    }

    public function roleLabel(): string
    {
        return match ($this->role ?? 'guest') {
            'admin' => 'Administrador',
            'cashier' => 'Farmacéutico vendedor',
            default => 'Usuario',
        };
    }

    public function getAvatarUrlAttribute(): string
    {
        if (! empty($this->avatar)) {
            return $this->avatar;
        }

        $initial = strtoupper(mb_substr(trim($this->name), 0, 1) ?: 'U');

        return 'https://ui-avatars.com/api/?name='.urlencode($this->name).'&background=34d399&color=04121d&bold=true&size=128';
    }

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }

    public function hasQuickAccess(string $key): bool
    {
        return in_array($key, $this->quick_access ?? [], true);
    }
}
