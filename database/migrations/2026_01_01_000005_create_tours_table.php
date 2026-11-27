<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tours', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title_en');
            $table->string('title_ar');
            $table->string('destination_en');
            $table->string('destination_ar');
            $table->string('country_en');
            $table->string('country_ar');
            $table->string('category', 50)->default('cultural');
            $table->unsignedSmallInteger('duration_days')->default(1);
            $table->decimal('price_per_person', 10, 2);
            $table->unsignedTinyInteger('discount_percent')->default(0);
            $table->unsignedSmallInteger('max_travelers')->default(20);
            $table->text('description_en');
            $table->text('description_ar');
            $table->json('itinerary_en')->nullable();
            $table->json('itinerary_ar')->nullable();
            $table->json('includes_en')->nullable();
            $table->json('includes_ar')->nullable();
            $table->string('cover_image');
            $table->unsignedInteger('free_cancellation_hours')->default(72);
            $table->text('cancellation_policy_en')->nullable();
            $table->text('cancellation_policy_ar')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'is_featured']);
            $table->index(['category']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tours');
    }
};
