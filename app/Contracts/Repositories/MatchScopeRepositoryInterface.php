<?php

declare(strict_types=1);

namespace App\Contracts\Repositories;

use Illuminate\Support\Collection;

interface MatchScopeRepositoryInterface
{
    /**
     * @return Collection<int, \App\Models\MatchScope>
     */
    public function listActive(?string $kind = null, ?string $region = null): Collection;
}
