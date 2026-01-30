<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class MainController extends Controller
{
    public function index()
    {
        $memories = Auth::user()->getMemories()->get();

        return view('home', compact('memories'));
    }
}
