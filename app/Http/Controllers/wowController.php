<?php

namespace App\Http\Controllers;

class wowController extends Controller
{
    public function index()
    {
        return response()->json([
        "data" => [
            'message' => 'Welcome to info Wow API Private',
            ],
        ]);
    }
}
