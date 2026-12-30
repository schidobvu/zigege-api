<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class EnsureSignalingSecret
{
    public function handle(Request $request, Closure $next): Response
    {
        $expected = (string) config('services.signaling.internal_secret', '');
        $provided = (string) $request->header('X-Signaling-Secret', '');

        if ($expected === '' || $provided === '' || ! hash_equals($expected, $provided)) {
            return response()->json(['message' => 'Unauthorized signaling request.'], 401);
        }

        return $next($request);
    }
}
