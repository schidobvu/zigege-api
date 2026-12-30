<?php

declare(strict_types=1);

namespace App\Clients;

use App\Contracts\Clients\PayChanguClientInterface;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;

final readonly class PayChanguClient implements PayChanguClientInterface
{
    public function __construct(
        private string $baseUrl,
        private string $secretKey,
    ) {}

    public function initializeCheckout(array $payload): array
    {
        return $this->client()
            ->post('/payment', $payload)
            ->throw()
            ->json();
    }

    public function verifyTransaction(string $txRef): array
    {
        return $this->client()
            ->get("/verify-payment/{$txRef}")
            ->throw()
            ->json();
    }

    private function client(): PendingRequest
    {
        return Http::baseUrl(rtrim($this->baseUrl, '/'))
            ->withToken($this->secretKey)
            ->acceptJson()
            ->timeout(20)
            ->retry(2, 250);
    }
}
