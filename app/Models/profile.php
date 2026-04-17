<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class profile extends Model
{
    protected $fillable = [
        'user_id',
        'username',
        'foto_profil',
        'ringkasan_bio',
        'visi_profesional',
        'misi_profesional',
        'location',
        'date_of_birth'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
