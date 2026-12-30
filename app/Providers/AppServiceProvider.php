<?php

declare(strict_types=1);

namespace App\Providers;

use App\Clients\PayChanguClient;
use App\Contracts\Clients\PayChanguClientInterface;
use App\Contracts\Repositories\MatchScopeRepositoryInterface;
use App\Contracts\Repositories\WalletRepositoryInterface;
use App\Repositories\MatchScopeRepository;
use App\Repositories\WalletRepository;
use App\Services\TurnCredentialService;
use Illuminate\Support\ServiceProvider;

final class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(MatchScopeRepositoryInterface::class, MatchScopeRepository::class);
        $this->app->bind(WalletRepositoryInterface::class, WalletRepository::class);

        $this->app->singleton(PayChanguClientInterface::class, static function (): PayChanguClient {
            return new PayChanguClient(
                baseUrl: (string) config('services.paychangu.base_url', 'https://api.paychangu.com'),
                secretKey: (string) config('services.paychangu.secret_key', ''),
            );
        });

        $this->app->singleton(TurnCredentialService::class, static function (): TurnCredentialService {
            /** @var list<string> $urls */
            $urls = config('services.turn.urls', []);

            return new TurnCredentialService(
                secret: (string) config('services.turn.secret', ''),
                urls: $urls,
                ttlSeconds: (int) config('services.turn.ttl', 3600),
            );
        });
    }

    public function boot(): void
    {
        //
    }
}
