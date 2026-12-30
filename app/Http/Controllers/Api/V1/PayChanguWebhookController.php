<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Models\PaymentIntent;
use App\Models\WebhookEvent;
use App\Services\WalletLedgerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class PayChanguWebhookController
{
    public function __invoke(Request $request, WalletLedgerService $ledger): JsonResponse
    {
        $rawBody = $request->getContent();
        $signatureHeader = (string) ($request->header('Signature') ?? $request->header('X-Signature') ?? '');
        $webhookSecret = (string) config('services.paychangu.webhook_secret', '');

        $computed = hash_hmac('sha256', $rawBody, $webhookSecret);
        if ($webhookSecret === '' || $signatureHeader === '' || ! hash_equals($computed, $signatureHeader)) {
            return response()->json(['message' => 'Invalid webhook signature.'], 401);
        }

        /** @var array<string, mixed> $payload */
        $payload = $request->all();
        $eventType = (string) ($payload['event_type'] ?? $payload['event'] ?? 'unknown');
        $reference = (string) ($payload['reference'] ?? data_get($payload, 'data.tx_ref') ?? '');
        $eventId = (string) ($payload['event_id'] ?? $payload['charge_id'] ?? hash('sha256', $rawBody));

        $event = WebhookEvent::firstOrCreate(
            ['event_id' => $eventId],
            [
                'provider' => 'paychangu',
                'event_type' => $eventType,
                'signature_hash' => $signatureHeader,
                'status' => 'received',
                'payload' => $payload,
            ],
        );

        if ($event->status === 'processed') {
            return response()->json(['status' => 'duplicate_ignored']);
        }

        $status = strtolower((string) ($payload['status'] ?? data_get($payload, 'data.status') ?? ''));
        if ($reference !== '' && in_array($status, ['success', 'successful', 'paid', 'completed'], true)) {
            $intent = PaymentIntent::where('reference', $reference)->first();
            if ($intent !== null) {
                $ledger->creditTopup($intent, "paychangu:webhook:{$eventId}");
            }
        }

        $event->update([
            'status' => 'processed',
            'processed_at' => now(),
        ]);

        return response()->json(['status' => 'ok']);
    }
}
