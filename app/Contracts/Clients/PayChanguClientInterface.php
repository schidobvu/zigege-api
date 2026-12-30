<?php

declare(strict_types=1);

namespace App\Contracts\Clients;

interface PayChanguClientInterface
{
    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function initializeCheckout(array $payload): array;

    /**
     * @return array<string, mixed>
     */
    public function verifyTransaction(string $txRef): array;
}
