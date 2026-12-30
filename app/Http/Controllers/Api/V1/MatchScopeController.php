<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\Api\V1\GetMatchScopesRequest;
use App\Services\LocationService;
use Illuminate\Http\JsonResponse;

final class MatchScopeController
{
    public function __invoke(GetMatchScopesRequest $request, LocationService $locations): JsonResponse
    {
        $validated = $request->validated();

        return response()->json([
            'data' => $locations->groupedScopes(
                kind: $validated['kind'] ?? null,
                region: $validated['region'] ?? null,
            ),
        ]);
    }
}
