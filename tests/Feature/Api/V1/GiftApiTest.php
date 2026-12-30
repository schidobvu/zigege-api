<?php

declare(strict_types=1);

namespace Tests\Feature\Api\V1;

use App\Models\User;
use App\Models\WalletAccount;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

final class GiftApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_send_gift_and_cannot_gift_self(): void
    {
        $sender = User::factory()->create();
        $recipient = User::factory()->create();

        WalletAccount::create([
            'user_id' => $sender->id,
            'currency' => 'MWK',
            'balance_minor' => 50_000,
            'locked_minor' => 0,
            'status' => 'active',
        ]);

        WalletAccount::create([
            'user_id' => $recipient->id,
            'currency' => 'MWK',
            'balance_minor' => 0,
            'locked_minor' => 0,
            'status' => 'active',
        ]);

        Sanctum::actingAs($sender);

        $this->postJson('/api/v1/gifts/send', [
            'recipient_user_id' => $sender->id,
            'amount_minor' => 5_000,
            'gift_slug' => 'zigege-rose',
            'idempotency_key' => 'idem-self',
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['recipient_user_id']);

        $this->postJson('/api/v1/gifts/send', [
            'recipient_user_id' => $recipient->id,
            'amount_minor' => 5_000,
            'gift_slug' => 'zigege-rose',
            'idempotency_key' => 'idem-ok',
        ])->assertCreated()
            ->assertJson(['status' => 'completed']);
    }
}
