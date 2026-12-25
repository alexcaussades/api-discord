<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class wowController extends Controller
{
    public function index()
    {
        return response()->json(['message' => 'Welcome to info Wow API Private']);
    }
}
