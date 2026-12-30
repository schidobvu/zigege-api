<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Contracts\Repositories\MatchScopeRepositoryInterface;
use App\Models\MatchScope;
use Illuminate\Support\Collection;

final class MatchScopeRepository implements MatchScopeRepositoryInterface
{
    public function listActive(?string $kind = null, ?string $region = null): Collection
    {
        return MatchScope::query()
            ->where('is_active', true)
            ->when($kind !== null && $kind !== '', fn ($q) => $q->where('kind', $kind))
            ->when($region !== null && $region !== '', fn ($q) => $q->where('region', $region))
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }
}
