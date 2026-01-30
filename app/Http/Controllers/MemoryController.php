<?php

namespace App\Http\Controllers;

use App\Service\MemoryService;
use Illuminate\Http\Request;


class MemoryController extends Controller
{
    public function index()
    {
        return view('memories');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:60',
            'date_unlock' => 'required|date',
            'video' => 'required|file|mimes:webm,mp4|max:51200',
        ]);

        if (!$request->hasFile('video')) {
            return back()->withErrors(['video' => 'Видео обязательно']);
        }

        if (!MemoryService::create($request)) {
            return back()->with([
                'message' => 'The page expired, please try again.',
            ]);
        }

        return redirect()->route('home');
    }

}
