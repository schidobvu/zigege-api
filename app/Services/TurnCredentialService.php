<?php

declare(strict_types=1);

namespace App\Services;

use RuntimeException;

final readonly class TurnCredentialService
{
    /**
     * @param  list<string>  $urls
     */
    public function __construct(
        private string $secret,
        private array  $urls,
        private int    $ttlSeconds = 3600,
    ) {}

    /**
     * @return array{username: string, credential: string, urls: list<string>, ttl: int}
     */
    public function issueForPeer(string $peerId): array
    {
        if ($this->secret === '') {
            throw new RuntimeException('COTURN_AUTH_SECRET is not configured.');
        }

        $expiry = time() + max(60, $this->ttlSeconds);
        $username = "{$expiry}:zigege:{$peerId}";
        $credential = base64_encode(hash_hmac('sha1', $username, $this->secret, true));

        return [
            'username' => $username,
            'credential' => $credential,
            'urls' => $this->urls,
            'ttl' => $this->ttlSeconds,
        ];
    }
}
