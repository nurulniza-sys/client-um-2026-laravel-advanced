<?php

namespace App\Http\Middleware;

use App\Models\IdempotencyKey;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureIdempotency
{
    public function handle(Request $request, Closure $next): Response
    {
        $key = $request->header('Idempotency-Key');

        if (! is_string($key) || $key === '' || ! $request->user()) {
            return $next($request);
        }

        $cached = IdempotencyKey::query()
            ->where('user_id', $request->user()->id)
            ->where('key', $key)
            ->first();

        if ($cached) {
            return response()->json($cached->response_body, $cached->response_status);
        }

        /** @var Response $response */
        $response = $next($request);

        if ($response->isSuccessful() || $response->isClientError()) {
            $body = json_decode($response->getContent(), true);

            if (is_array($body)) {
                IdempotencyKey::create([
                    'user_id' => $request->user()->id,
                    'key' => $key,
                    'response_status' => $response->getStatusCode(),
                    'response_body' => $body,
                ]);
            }
        }

        return $response;
    }
}