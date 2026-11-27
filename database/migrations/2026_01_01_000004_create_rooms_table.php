<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hotel_id')->constrained()->cascadeOnDelete();
            $table->string('name_en');
            $table->string('name_ar');
            $table->string('room_type', 50)->default('deluxe');
            $table->text('description_en')->nullable();
            $table->text('description_ar')->nullable();
            $table->decimal('price_per_night', 10, 2);
            $table->unsignedTinyInteger('discount_percent')->default(0);
            $table->unsignedTinyInteger('max_guests')->default(2);
            $table->unsignedSmallInteger('total_units')->default(5);
            $table->string('bed_type_en')->nullable();
            $table->string('bed_type_ar')->nullable();
            $table->unsignedSmallInteger('size_sqm')->nullable();
            $table->string('image_path')->nullable();
            $table->json('amenities')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['hotel_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
