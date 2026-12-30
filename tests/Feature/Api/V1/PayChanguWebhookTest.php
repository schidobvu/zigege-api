<?php

declare(strict_types=1);

namespace Tests\Feature\Api\V1;

use App\Models\PaymentIntent;
use App\Models\User;
use App\Models\WalletAccount;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class PayChanguWebhookTest extends TestCase
{
    use RefreshDatabase;

    public function test_rejects_invalid_hmac_signature(): void
    {
        config()->set('services.paychangu.webhook_secret', 'whsec_test_secret');

        $payload = json_encode(['event_id' => 'evt-1', 'status' => 'successful'], JSON_THROW_ON_ERROR);

        $this->call(
            'POST',
            '/api/v1/webhooks/paychangu',
            [],
            [],
            [],
            [
                'CONTENT_TYPE' => 'application/json',
                'HTTP_SIGNATURE' => 'bad-sig',
            ],
            $payload,
        )->assertStatus(401);
    }

    public function test_credits_wallet_once_on_valid_and_replayed_webhook(): void
    {
        $secret = 'whsec_test_secret';
        config()->set('services.paychangu.webhook_secret', $secret);

        $user = User::factory()->create();
        $wallet = WalletAccount::create([
            'user_id' => $user->id,
            'currency' => 'MWK',
            'balance_minor' => 0,
            'locked_minor' => 0,
            'status' => 'active',
        ]);

        PaymentIntent::create([
            'reference' => 'ZGG-20261230-ABC',
            'user_id' => $user->id,
            'wallet_account_id' => $wallet->id,
            'currency' => 'MWK',
            'amount_minor' => 250_000,
            'status' => 'pending',
        ]);

        $payload = json_encode([
            'event_id' => 'evt-replay-1',
            'event_type' => 'charge.success',
            'reference' => 'ZGG-20261230-ABC',
            'status' => 'successful',
        ], JSON_THROW_ON_ERROR);

        $signature = hash_hmac('sha256', $payload, $secret);

        $server = [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_SIGNATURE' => $signature,
        ];

        $this->call('POST', '/api/v1/webhooks/paychangu', [], [], [], $server, $payload)->assertOk();
        $this->call('POST', '/api/v1/webhooks/paychangu', [], [], [], $server, $payload)
            ->assertOk()
            ->assertJson(['status' => 'duplicate_ignored']);

        $this->assertSame(250_000, $wallet->fresh()->balance_minor);
    }
}
