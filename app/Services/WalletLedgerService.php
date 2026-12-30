<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\LedgerEntry;
use App\Models\PaymentIntent;
use App\Models\WalletAccount;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

final class WalletLedgerService
{
    public function creditTopup(PaymentIntent $intent, string $idempotencyKey): void
    {
        DB::transaction(function () use ($intent, $idempotencyKey): void {
            if (LedgerEntry::where('idempotency_key', $idempotencyKey)->exists()) {
                return;
            }

            $lockedIntent = PaymentIntent::whereKey($intent->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedIntent->status === 'paid') {
                return;
            }

            $wallet = WalletAccount::whereKey($lockedIntent->wallet_account_id)
                ->lockForUpdate()
                ->firstOrFail();

            $newBalance = $wallet->balance_minor + $lockedIntent->amount_minor;
            $wallet->update(['balance_minor' => $newBalance]);

            LedgerEntry::create([
                'journal_uuid' => (string) Str::uuid(),
                'idempotency_key' => $idempotencyKey,
                'wallet_account_id' => $wallet->id,
                'direction' => 'credit',
                'entry_type' => 'topup',
                'amount_minor' => $lockedIntent->amount_minor,
                'balance_after_minor' => $newBalance,
                'reference' => $lockedIntent->reference,
                'meta' => [
                    'provider_tx_ref' => $lockedIntent->provider_tx_ref,
                ],
            ]);

            $lockedIntent->update([
                'status' => 'paid',
                'paid_at' => now(),
            ]);
        });
    }

    public function sendGift(
        int $senderUserId,
        int $recipientUserId,
        int $amountMinor,
        string $giftSlug,
        string $idempotencyKey,
        int $feeBps = 1500, // 15% platform cut
    ): string {
        if ($amountMinor <= 0 || $senderUserId === $recipientUserId) {
            throw new RuntimeException('Invalid gift transfer parameters.');
        }

        return DB::transaction(function () use (
            $senderUserId,
            $recipientUserId,
            $amountMinor,
            $giftSlug,
            $idempotencyKey,
            $feeBps,
        ): string {
            if (LedgerEntry::where('idempotency_key', $idempotencyKey . ':debit')->exists()) {
                return $idempotencyKey;
            }

            $senderWallet = WalletAccount::where('user_id', $senderUserId)
                ->where('currency', 'MWK')
                ->lockForUpdate()
                ->firstOrFail();

            $recipientWallet = WalletAccount::where('user_id', $recipientUserId)
                ->where('currency', 'MWK')
                ->lockForUpdate()
                ->firstOrFail();

            if ($senderWallet->status !== 'active' || $recipientWallet->status !== 'active') {
                throw new RuntimeException('Wallet is not active.');
            }

            if ($senderWallet->balance_minor < $amountMinor) {
                throw new RuntimeException('Insufficient wallet balance.');
            }

            $feeMinor = intdiv($amountMinor * $feeBps, 10_000);
            $recipientNetMinor = $amountMinor - $feeMinor;
            $journalUuid = (string) Str::uuid();

            $senderNext = $senderWallet->balance_minor - $amountMinor;
            $senderWallet->update(['balance_minor' => $senderNext]);

            LedgerEntry::create([
                'journal_uuid' => $journalUuid,
                'idempotency_key' => $idempotencyKey . ':debit',
                'wallet_account_id' => $senderWallet->id,
                'direction' => 'debit',
                'entry_type' => 'gift_send',
                'amount_minor' => $amountMinor,
                'balance_after_minor' => $senderNext,
                'reference' => $giftSlug,
                'meta' => [
                    'recipient_user_id' => $recipientUserId,
                    'fee_minor' => $feeMinor,
                ],
            ]);

            $recipientNext = $recipientWallet->balance_minor + $recipientNetMinor;
            $recipientWallet->update(['balance_minor' => $recipientNext]);

            LedgerEntry::create([
                'journal_uuid' => $journalUuid,
                'idempotency_key' => $idempotencyKey . ':credit',
                'wallet_account_id' => $recipientWallet->id,
                'direction' => 'credit',
                'entry_type' => 'gift_receive',
                'amount_minor' => $recipientNetMinor,
                'balance_after_minor' => $recipientNext,
                'reference' => $giftSlug,
                'meta' => [
                    'sender_user_id' => $senderUserId,
                    'gross_minor' => $amountMinor,
                ],
            ]);

            return $journalUuid;
        });
    }
}
