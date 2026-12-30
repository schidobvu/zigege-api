<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Models\LedgerEntry;
use App\Models\PaymentIntent;
use App\Models\User;
use App\Models\WalletAccount;
use App\Services\WalletLedgerService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\TestCase;

final class WalletLedgerServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_credit_topup_is_idempotent(): void
    {
        $user = User::factory()->create();
        $wallet = WalletAccount::create([
            'user_id' => $user->id,
            'currency' => 'MWK',
            'balance_minor' => 0,
            'locked_minor' => 0,
            'status' => 'active',
        ]);

        $intent = PaymentIntent::create([
            'reference' => 'ZGG-TEST-001',
            'provider_tx_ref' => 'TX-001',
            'user_id' => $user->id,
            'wallet_account_id' => $wallet->id,
            'currency' => 'MWK',
            'amount_minor' => 500_000, // 5,000 MWK
            'status' => 'pending',
        ]);

        $service = new WalletLedgerService();
        $service->creditTopup($intent, 'topup:ZGG-TEST-001');
        $service->creditTopup($intent, 'topup:ZGG-TEST-001');

        $wallet->refresh();
        $intent->refresh();

        $this->assertSame(500_000, $wallet->balance_minor);
        $this->assertSame('paid', $intent->status);
        $this->assertSame(1, LedgerEntry::where('wallet_account_id', $wallet->id)->count());
    }

    public function test_send_gift_creates_paired_debit_and_credit_with_fee(): void
    {
        $sender = User::factory()->create();
        $recipient = User::factory()->create();

        WalletAccount::create([
            'user_id' => $sender->id,
            'currency' => 'MWK',
            'balance_minor' => 100_000,
            'locked_minor' => 0,
            'status' => 'active',
        ]);

        $recipientWallet = WalletAccount::create([
            'user_id' => $recipient->id,
            'currency' => 'MWK',
            'balance_minor' => 0,
            'locked_minor' => 0,
            'status' => 'active',
        ]);

        $service = new WalletLedgerService();
        $journalUuid = $service->sendGift(
            senderUserId: $sender->id,
            recipientUserId: $recipient->id,
            amountMinor: 10_000,
            giftSlug: 'zigege-rose',
            idempotencyKey: 'gift-key-1',
            feeBps: 1500, // 15% => 1,500 fee, 8,500 net
        );

        $senderWallet = WalletAccount::where('user_id', $sender->id)->firstOrFail();
        $recipientWallet->refresh();

        $this->assertNotEmpty($journalUuid);
        $this->assertSame(90_000, $senderWallet->balance_minor);
        $this->assertSame(8_500, $recipientWallet->balance_minor);
        $this->assertSame(2, LedgerEntry::where('journal_uuid', $journalUuid)->count());
    }

    public function test_send_gift_rejects_insufficient_balance(): void
    {
        $sender = User::factory()->create();
        $recipient = User::factory()->create();

        WalletAccount::create([
            'user_id' => $sender->id,
            'currency' => 'MWK',
            'balance_minor' => 500,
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

        $this->expectException(RuntimeException::class);

        (new WalletLedgerService())->sendGift(
            senderUserId: $sender->id,
            recipientUserId: $recipient->id,
            amountMinor: 10_000,
            giftSlug: 'zigege-crown',
            idempotencyKey: 'gift-key-fail',
        );
    }
}
