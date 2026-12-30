<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class MatchScope extends Model
{
    /** @use HasFactory<\Database\Factories\MatchScopeFactory> */
    use HasFactory;

    protected $fillable = [
        'slug',
        'name',
        'short_label',
        'kind',
        'region',
        'institution_type',
        'is_featured',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}
