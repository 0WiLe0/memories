<?php

namespace App\Service;

use App\Models\Memory;
use Illuminate\Support\Facades\Auth;

class MemoryService
{
    public static function create($request)
    {
        try {
            $file = $request->file('video');
            $path = $file->store('memories', 'public');

            $data = [
                'title' => $request->title,
                'date_unlock' => $request->date_unlock,
                'memory_url' => $path,
                'user_id' => Auth::id(),
            ];

            Memory::create($data);

        } catch (\Exception $exception){
            return false;
        }

        return true;
    }
}
