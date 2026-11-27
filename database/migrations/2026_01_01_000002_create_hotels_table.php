<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hotels', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name_en');
            $table->string('name_ar');
            $table->string('city_en');
            $table->string('city_ar');
            $table->string('country_en');
            $table->string('country_ar');
            $table->string('address_en');
            $table->string('address_ar');
            $table->text('description_en');
            $table->text('description_ar');
            $table->unsignedTinyInteger('star_rating')->default(5);
            $table->string('cover_image');
            $table->json('amenities')->nullable();
            $table->unsignedInteger('free_cancellation_hours')->default(48);
            $table->text('cancellation_policy_en')->nullable();
            $table->text('cancellation_policy_ar')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'is_featured']);
            $table->index(['city_en', 'city_ar']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hotels');
    }
};
