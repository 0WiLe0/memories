<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Memory extends Model
{
    protected $table = 'memories';
    protected $guarded = false;

    protected $fillable = ['title', 'memory_url', 'date_unlock', 'user_id'];


    protected $casts = [
        'date_unlock' => 'datetime',
    ];
}
