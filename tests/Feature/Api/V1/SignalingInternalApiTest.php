<?php

declare(strict_types=1);

namespace Tests\Feature\Api\V1;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class SignalingInternalApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_rejects_requests_without_valid_signaling_secret(): void
    {
        config()->set('services.signaling.internal_secret', 'test-signaling-secret');

        $this->postJson('/api/v1/internal/signaling/turn-credentials', [
            'peer_id' => 'peer-123',
        ])->assertStatus(401);

        $this->withHeader('X-Signaling-Secret', 'wrong-secret')
            ->postJson('/api/v1/internal/signaling/reports', [
                'peer_id' => 'peer-bad',
                'reason' => 'spam',
            ])->assertStatus(401);
    }

    public function test_turn_credentials_and_peer_reporting_endpoints(): void
    {
        config()->set('services.signaling.internal_secret', 'test-signaling-secret');
        config()->set('services.turn.secret', 'turn-secret-key');
        config()->set('services.turn.urls', ['turn:turn.zigege.mw:3478']);
        config()->set('services.turn.ttl', 1800);

        $headers = ['X-Signaling-Secret' => 'test-signaling-secret'];

        $this->withHeaders($headers)
            ->postJson('/api/v1/internal/signaling/turn-credentials', [
                'peer_id' => 'peer-123',
            ])->assertOk()
            ->assertJsonStructure(['username', 'credential', 'urls', 'ttl']);

        $this->withHeaders($headers)
            ->postJson('/api/v1/internal/signaling/reports', [
                'peer_id' => 'peer-bad',
                'reason' => 'spam',
            ])->assertOk()
            ->assertJson([
                'peer_id' => 'peer-bad',
                'reports_count' => 1,
                'suspended' => false,
            ]);
    }
}
