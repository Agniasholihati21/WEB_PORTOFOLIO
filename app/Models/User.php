<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Field yang boleh diisi (mass assignment)
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'foto_profil',
        'ringkasan_bio',
    ];

    /**
     * Field yang disembunyikan
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casting tipe data
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // ================= RELASI =================

    // 1 User = 1 About
    public function profile()
    {
        return $this->hasOne(profile::class);
    }

    // 1 User = banyak Skill
    public function skill()
    {
        return $this->hasMany(Skill::class);
    }

    // 1 User = banyak Experience
    public function experience()
    {
        return $this->hasMany(Experience::class);
    }

    // 1 User = banyak Project
    public function project()
    {
        return $this->hasMany(Project::class);
    }

    // 1 User = banyak Contact
    public function contact()
    {
        return $this->hasMany(Contact::class);
    }
}