<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\Api\V1\IssueTurnCredentialsRequest;
use App\Http\Requests\Api\V1\ReportPeerRequest;
use App\Services\ModerationService;
use App\Services\TurnCredentialService;
use Illuminate\Http\JsonResponse;

final class SignalingInternalController
{
    public function turnCredentials(
        IssueTurnCredentialsRequest $request,
        TurnCredentialService $turn,
    ): JsonResponse {
        $validated = $request->validated();

        return response()->json($turn->issueForPeer((string) $validated['peer_id']));
    }

    public function reportPeer(
        ReportPeerRequest $request,
        ModerationService $moderation,
    ): JsonResponse {
        $validated = $request->validated();

        return response()->json(
            $moderation->recordReport(
                peerId: (string) $validated['peer_id'],
                reason: (string) $validated['reason'],
                reporterUserId: isset($validated['reporter_user_id']) ? (int) $validated['reporter_user_id'] : null,
            ),
        );
    }
}
