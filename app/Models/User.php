<?php

namespace App\Models;

use Illuminate\Container\Attributes\Auth;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $guarded = [];

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function getMemories()
    {
        return $this->hasMany(Memory::class);
    }


    public  function getBlockedMemoriesCount() : int
    {

        return $this->getMemories()
            ->where('date_unlock', '>', now())
            ->count();

    }

    public  function getUnblockedMemoriesCount() : int
    {
        return $this->getMemories()
            ->where('date_unlock', '<=', now())
            ->count();
    }
}
