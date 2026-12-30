<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

final class WalletAccount extends Model
{
    /** @use HasFactory<\Database\Factories\WalletAccountFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'currency',
        'balance_minor',
        'locked_minor',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'balance_minor' => 'integer',
            'locked_minor' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function paymentIntents(): HasMany
    {
        return $this->hasMany(PaymentIntent::class);
    }

    public function ledgerEntries(): HasMany
    {
        return $this->hasMany(LedgerEntry::class);
    }
}
