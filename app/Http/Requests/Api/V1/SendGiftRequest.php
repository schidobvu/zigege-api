<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

final class SendGiftRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'recipient_user_id' => ['required', 'integer', 'min:1'],
            'amount_minor' => ['required', 'integer', 'min:100'],
            'gift_slug' => ['required', 'string', 'max:60'],
            'idempotency_key' => ['required', 'string', 'max:120'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $senderId = $this->user()?->id;
            $recipientId = $this->input('recipient_user_id');

            if ($senderId !== null && (int) $recipientId === (int) $senderId) {
                $validator->errors()->add('recipient_user_id', 'You cannot send a gift to yourself.');
            }
        });
    }
}
