<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

final class ReportPeerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'peer_id' => ['required', 'string', 'max:120'],
            'reason' => ['required', 'string', 'max:40'],
            'reporter_user_id' => ['nullable', 'integer', 'min:1'],
        ];
    }
}
