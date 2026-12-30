<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Contracts\Clients\PayChanguClientInterface;
use App\Contracts\Repositories\WalletRepositoryInterface;
use App\Http\Requests\Api\V1\InitializePayChanguPaymentRequest;
use App\Models\PaymentIntent;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;

final class PaymentController
{
    public function initializePayChangu(
        InitializePayChanguPaymentRequest $request,
        WalletRepositoryInterface $wallets,
        PayChanguClientInterface $payChangu,
    ): JsonResponse {
        $validated = $request->validated();
        $user = $request->user();
        $wallet = $wallets->getOrCreateForUser((int) $user->id, 'MWK');
        $reference = 'ZGG-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(8));

        $intent = PaymentIntent::create([
            'reference' => $reference,
            'user_id' => $user->id,
            'wallet_account_id' => $wallet->id,
            'currency' => 'MWK',
            'amount_minor' => (int) $validated['amount_mwk'] * 100,
            'status' => 'pending',
            'metadata' => [
                'email' => $validated['email'],
            ],
        ]);

        $checkout = $payChangu->initializeCheckout([
            'amount' => (int) $validated['amount_mwk'],
            'currency' => 'MWK',
            'tx_ref' => $reference,
            'callback_url' => $validated['callback_url'],
            'return_url' => $validated['return_url'],
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
        ]);

        return response()->json([
            'reference' => $intent->reference,
            'checkout' => $checkout,
        ], 201);
    }
}
