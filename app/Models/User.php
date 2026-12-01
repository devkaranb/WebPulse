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
        'google_id',
        'avatar_url',
        'plan',
    ];

    public function websites(): HasMany
    {
        return $this->hasMany(Website::class);
    }

    public function scans(): HasMany
    {
        return $this->hasMany(Scan::class);
    }
}
