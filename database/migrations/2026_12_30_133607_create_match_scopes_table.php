<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('match_scopes', function (Blueprint $table): void {
            $table->id();
            $table->string('slug')->unique();          // e.g. mw-all, city-blantyre, dist-dedza, uni-must
            $table->string('name');                    // e.g. Malawi University of Science and Technology
            $table->string('short_label', 40);         // e.g. MUST, Blantyre, Dedza
            $table->string('kind', 20)->index();       // all | city | district | campus
            $table->string('region', 20)->nullable()->index(); // Northern | Central | Southern
            $table->string('institution_type', 20)->nullable(); // public | private (for campuses)
            $table->boolean('is_featured')->default(false)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedInteger('sort_order')->default(100);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('match_scopes');
    }
};
