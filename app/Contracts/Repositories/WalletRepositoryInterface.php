<?php

declare(strict_types=1);

namespace App\Contracts\Repositories;

use App\Models\WalletAccount;

interface WalletRepositoryInterface
{
    public function getOrCreateForUser(int $userId, string $currency = 'MWK'): WalletAccount;
}
