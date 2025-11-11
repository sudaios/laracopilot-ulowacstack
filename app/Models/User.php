<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'profile_image',
        'theme',
        'last_activity'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_activity' => 'datetime',
    ];

    public function watchlists()
    {
        return $this->hasMany(Watchlist::class);
    }

    public function watchProgress()
    {
        return $this->hasMany(WatchProgress::class);
    }

    public function brokenReports()
    {
        return $this->hasMany(BrokenReport::class);
    }

    public function isAdmin()
    {
        return in_array($this->role, ['admin', 'moderator', 'editor']);
    }
}