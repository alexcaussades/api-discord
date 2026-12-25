<?php

namespace App\Http\Controllers;

class EndepointController extends Controller
{
    public function Index()
    {
        $data = [
            'message' => 'Private API from AlexCaussades',
            'status' => 'online',
            'version' => app(GithubController::class)->release_last() ?? '1.0.0',
            'open_issues' => app(GithubController::class)->open_issues() ?? '--',
            'github_url_api_discord' => 'https://github.com/alexcaussades/api-discord',
            'github_url_api_bot_discord' => 'https://github.com/alexcaussades/FarmingBot',
            'auth' => [
                'required' => 'Authentication is required for certain endpoints.',
                'false' => 'No authentication is required for certain endpoints.',
            ],
            'scope' => [
                'public' => 'Indicates that the endpoint is publicly accessible.',
                'private' => 'Indicates that the endpoint requires specific permissions.',
            ],
            'Secure_users' => [
                'discord_id' => 'The unique identifier for the Discord user.',
            ],
            'Farming_url_api' => [
                'tasks' => [
                    'start' => [
                        'url' => url('/api/farmlands/tasks'),
                        'method' => 'GET',
                        'auth' => 'false',
                    ],
                    'month' => [
                        'url' => url('/api/farmlands/tasks/month/{month}'),
                        'method' => 'GET',
                        'auth' => 'false',
                    ],
                    'player' => [
                        'url' => url('/api/farmlands/tasks/player/{playerId}'),
                        'method' => 'GET',
                        'auth' => 'false',
                    ],
                    'delete' => [
                        'url' => url('/api/farmlands/tasks/delete/{id}'),
                        'method' => 'DELETE',
                        'auth' => 'required',
                        'scope' => 'private',
                    ],
                    'create' => [
                        'url' => url('/api/farmlands/tasks/create'),
                        'method' => 'POST',
                        'auth' => 'required',
                        'scope' => 'private',
                    ],
                ],
            ],
            'Ivao' =>[
                'metar' => [
                    'url' => url('/api/ivao/metar/{icao}'),
                    'method' => 'GET',
                    'auth' => 'false',
                ],
                'taf' => [
                    'url' => url('/api/ivao/taf/{icao}'),
                    'method' => 'GET',
                    'auth' => 'false',
                ],
                'atis' => [
                    'url' => url('/api/ivao/atis/{icao}'),
                    'method' => 'GET',
                    'auth' => 'false',
                ]
            ],
        ];

        return response()->json($data, 200, ['Content-Type' => 'application/json']);
    }
}

