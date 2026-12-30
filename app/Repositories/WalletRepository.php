<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Contracts\Repositories\WalletRepositoryInterface;
use App\Models\WalletAccount;

final class WalletRepository implements WalletRepositoryInterface
{
    public function getOrCreateForUser(int $userId, string $currency = 'MWK'): WalletAccount
    {
        return WalletAccount::firstOrCreate(
            ['user_id' => $userId, 'currency' => strtoupper($currency)],
            ['balance_minor' => 0, 'locked_minor' => 0, 'status' => 'active'],
        );
    }
}
