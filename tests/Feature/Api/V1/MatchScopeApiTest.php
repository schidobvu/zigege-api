<?php

declare(strict_types=1);

namespace Tests\Feature\Api\V1;

use App\Models\MatchScope;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class MatchScopeApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_lists_grouped_scopes_and_filters_by_kind(): void
    {
        MatchScope::create([
            'slug' => 'mw-all',
            'name' => 'Malawi (All Regions)',
            'short_label' => 'Malawi',
            'kind' => 'all',
            'is_featured' => true,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        MatchScope::create([
            'slug' => 'city-blantyre',
            'name' => 'Blantyre',
            'short_label' => 'Blantyre',
            'kind' => 'city',
            'region' => 'Southern',
            'is_featured' => true,
            'is_active' => true,
            'sort_order' => 10,
        ]);

        MatchScope::create([
            'slug' => 'uni-must',
            'name' => 'Malawi University of Science and Technology',
            'short_label' => 'MUST',
            'kind' => 'campus',
            'region' => 'Southern',
            'institution_type' => 'public',
            'is_featured' => true,
            'is_active' => true,
            'sort_order' => 20,
        ]);

        $response = $this->getJson('/api/v1/scopes');

        $response->assertOk()
            ->assertJsonCount(1, 'data.all')
            ->assertJsonCount(1, 'data.cities')
            ->assertJsonCount(1, 'data.campuses');

        $this->getJson('/api/v1/scopes?kind=campus')
            ->assertOk()
            ->assertJsonCount(0, 'data.cities')
            ->assertJsonCount(1, 'data.campuses');
    }
}
