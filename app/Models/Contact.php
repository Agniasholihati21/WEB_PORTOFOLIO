<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
     protected $fillable = [
        'user_id',
        'jenis_kontak',
        'kontak',
        
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
