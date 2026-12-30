<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\Api\V1\SendGiftRequest;
use App\Services\WalletLedgerService;
use Illuminate\Http\JsonResponse;

final class GiftController
{
    public function send(SendGiftRequest $request, WalletLedgerService $ledger): JsonResponse
    {
        $validated = $request->validated();

        $journalUuid = $ledger->sendGift(
            senderUserId: (int) $request->user()->id,
            recipientUserId: (int) $validated['recipient_user_id'],
            amountMinor: (int) $validated['amount_minor'],
            giftSlug: (string) $validated['gift_slug'],
            idempotencyKey: (string) $validated['idempotency_key'],
        );

        return response()->json([
            'journal_uuid' => $journalUuid,
            'status' => 'completed',
        ], 201);
    }
}
