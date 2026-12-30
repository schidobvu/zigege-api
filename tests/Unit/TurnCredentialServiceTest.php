<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Services\TurnCredentialService;
use PHPUnit\Framework\TestCase;
use RuntimeException;

final class TurnCredentialServiceTest extends TestCase
{
    public function test_issues_time_limited_hmac_credentials(): void
    {
        $service = new TurnCredentialService(
            secret: 'super-secret-turn-key',
            urls: ['turn:turn.zigege.mw:3478?transport=udp'],
            ttlSeconds: 600,
        );

        $creds = $service->issueForPeer('peer-abc');

        $this->assertStringEndsWith(':zigege:peer-abc', $creds['username']);
        $this->assertNotEmpty($creds['credential']);
        $this->assertSame(600, $creds['ttl']);
        $this->assertSame(['turn:turn.zigege.mw:3478?transport=udp'], $creds['urls']);
    }

    public function test_throws_when_secret_is_missing(): void
    {
        $service = new TurnCredentialService(secret: '', urls: []);

        $this->expectException(RuntimeException::class);
        $service->issueForPeer('peer-abc');
    }
}
