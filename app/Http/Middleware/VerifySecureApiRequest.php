<?php

namespace App\Http\Middleware;

use App\Models\ApiClient;
use App\Security\SignatureService;
use App\Security\ReplayProtectionService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifySecureApiRequest
{
    public function __construct(
        private SignatureService $signatureService,
        private ReplayProtectionService $replayProtectionService
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $clientId = $request->header('X-Client-Id');
        $keyVersion = $request->header('X-Key-Version');
        $timestamp = $request->header('X-Timestamp');
        $nonce = $request->header('X-Nonce');
        $signature = $request->header('X-Signature');

        if (
            !$clientId ||
            !$keyVersion ||
            !$timestamp ||
            !$nonce ||
            !$signature ||
            !ctype_digit((string) $keyVersion) ||
            !ctype_digit((string) $timestamp)
        ) {
            return response()->json([
                'success' => false,
                'message' => 'En-têtes d’authentification manquants ou invalides.',
            ], 401);
        }

        $client = ApiClient::where('client_identifier', $clientId)
            ->where('status', 'active')
            ->whereNull('revoked_at')
            ->first();

        if (!$client) {
            return response()->json([
                'success' => false,
                'message' => 'Client API inconnu ou désactivé.',
            ], 401);
        }

        $key = $client->keys()
            ->where('purpose', 'request_signing')
            ->where('version', (int) $keyVersion)
            ->where('status', 'active')
            ->whereNull('revoked_at')
            ->first();

        if (!$key) {
            return response()->json([
                'success' => false,
                'message' => 'Clé de signature invalide ou révoquée.',
            ], 401);
        }

        $canonicalMessage = implode("\n", [
            strtoupper($request->method()),
            $request->getRequestUri(),
            (string) $timestamp,
            (string) $nonce,
            (string) $clientId,
            (string) $keyVersion,
            hash('sha256', $request->getContent()),
        ]);

        if (!$this->signatureService->verify($key, $canonicalMessage, $signature)) {
            return response()->json([
                'success' => false,
                'message' => 'Signature invalide.',
            ], 401);
        }

        if (!$this->replayProtectionService->consume(
            $client,
            (int) $timestamp,
            $nonce
        )) {
            return response()->json([
                'success' => false,
                'message' => 'Requête expirée ou déjà utilisée.',
            ], 401);
        }

        $request->attributes->set('api_client', $client);
        $request->attributes->set('api_signing_key', $key);

        return $next($request);
    }
}
