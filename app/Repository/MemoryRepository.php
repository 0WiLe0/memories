<?php

namespace App\Repository;

use App\Models\Memory;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;

class MemoryRepository
{
    public static function getUserMemories() : Collection
    {
        return Memory::where('user_id', Auth::id())
        ->get();
    }
}
