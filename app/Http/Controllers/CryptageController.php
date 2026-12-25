<?php

namespace App\Http\Controllers;

use App\Services\CryptageService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Throwable;

class CryptageController extends Controller
{
    public function __construct(
        private CryptageService $cryptageService
    ) {}

    public function crypter(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'texte' => ['required', 'string', 'max:100000'],
        ]);

        try {
            return response()->json([
                'success' => true,
                'crypte' => $this->cryptageService->crypter(
                    $validated['texte']
                ),
            ]);
        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du cryptage.',
            ], 500);
        }
    }

    public function decrypter(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'crypte' => ['required', 'string', 'max:150000'],
        ]);

        try {
            return response()->json([
                'success' => true,
                'texte' => $this->cryptageService->decrypter(
                    $validated['crypte']
                ),
            ]);
        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Décryptage impossible.',
            ], 422);
        }
    }
}
