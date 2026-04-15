<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'username', 'email', 'password', 'photo_profile', 'short_bio',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // Relasi One to One dengan About
    public function about()
    {
        return $this->hasOne(About::class);
    }

    // Relasi One to Many dengan Skill
    public function skills()
    {
        return $this->hasMany(Skill::class);
    }

    // Relasi One to Many dengan Experience
    public function experiences()
    {
        return $this->hasMany(Experience::class);
    }

    // Relasi One to Many dengan Contact
    public function contacts()
    {
        return $this->hasMany(Contact::class);
    }

    // Relasi One to Many dengan Project
    public function projects()
    {
        return $this->hasMany(Project::class);
    }
}