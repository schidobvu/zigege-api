<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\Repositories\MatchScopeRepositoryInterface;
use Illuminate\Support\Facades\Cache;

final readonly class LocationService
{
    public function __construct(
        private MatchScopeRepositoryInterface $scopes,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function groupedScopes(?string $kind = null, ?string $region = null): array
    {
        $cacheKey = sprintf('zigege:scopes:%s:%s', $kind ?? 'all', $region ?? 'all');

        return Cache::remember($cacheKey, now()->addHours(6), function () use ($kind, $region): array {
            $items = $this->scopes->listActive($kind, $region);

            return [
                'all' => $items->where('kind', 'all')->values(),
                'cities' => $items->where('kind', 'city')->values(),
                'districts' => $items->where('kind', 'district')->values(),
                'campuses' => $items->where('kind', 'campus')->values(),
            ];
        });
    }
}
