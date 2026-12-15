<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'address',
        'avatar',
        'bio',
        'location',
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
        ];
    }

    // Material yang dimiliki pengguna
    public function materials(): HasMany
    {
        return $this->hasMany(Material::class);
    }

    // Postingan material yang dicari
    public function wantedPosts(): HasMany
    {
        return $this->hasMany(WantedPost::class);
    }

    // Permintaan material yang diajukan
    public function materialRequests(): HasMany
    {
        return $this->hasMany(MaterialRequest::class);
    }

    // Memeriksa apakah pengguna adalah admin
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
