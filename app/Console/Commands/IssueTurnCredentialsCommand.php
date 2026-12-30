<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Services\TurnCredentialService;
use Illuminate\Console\Command;
use Throwable;

final class IssueTurnCredentialsCommand extends Command
{
    protected $signature = 'turn:credentials
        {peerId : Peer or session identifier for the TURN username}
        {--json : Output raw JSON for scripts or coturn smoke tests}';

    protected $description = 'Generate short-lived HMAC TURN credentials for a signaling peer';

    public function handle(TurnCredentialService $turn): int
    {
        $peerId = (string) $this->argument('peerId');

        try {
            $credentials = $turn->issueForPeer($peerId);
        } catch (Throwable $exception) {
            $this->components->error($exception->getMessage());

            return self::FAILURE;
        }

        if ((bool) $this->option('json')) {
            $this->line((string) json_encode($credentials, JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR));

            return self::SUCCESS;
        }

        $this->table(
            ['Field', 'Value'],
            [
                ['username', (string) $credentials['username']],
                ['credential', (string) $credentials['credential']],
                ['ttl', (string) $credentials['ttl'] . 's'],
                ['urls', implode(', ', (array) $credentials['urls'])],
            ],
        );

        return self::SUCCESS;
    }
}
