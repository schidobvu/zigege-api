<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

final class ModerationService
{
    private const int SUSPENSION_THRESHOLD = 3;

    /**
     * @return array{peer_id: string, reports_count: int, suspended: bool}
     */
    public function recordReport(string $peerId, string $reason, ?int $reporterUserId = null): array
    {
        $key = "zigege:mod:reports:{$peerId}";
        $count = (int) Cache::get($key, 0) + 1;
        Cache::put($key, $count, now()->addHours(24));

        $suspended = $count >= self::SUSPENSION_THRESHOLD;
        if ($suspended) {
            Cache::put("zigege:mod:suspended:{$peerId}", true, now()->addHours(6));
        }

        Log::warning('zigege.peer_reported', [
            'peer_id' => $peerId,
            'reporter_user_id' => $reporterUserId,
            'reason' => $reason,
            'count' => $count,
            'suspended' => $suspended,
        ]);

        return [
            'peer_id' => $peerId,
            'reports_count' => $count,
            'suspended' => $suspended,
        ];
    }

    public function isSuspended(string $peerId): bool
    {
        return (bool) Cache::get("zigege:mod:suspended:{$peerId}", false);
    }
}
