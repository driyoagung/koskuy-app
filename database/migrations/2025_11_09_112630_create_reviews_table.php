<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->onDelete('cascade');
            $table->foreignId('tenant_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('kos_id')->constrained('kos_listings')->onDelete('cascade');
            $table->integer('rating');
            $table->text('review_text')->nullable();
            $table->integer('cleanliness_rating');
            $table->integer('facility_rating');
            $table->integer('security_rating');
            $table->integer('location_rating');
            $table->integer('owner_rating');
            $table->boolean('is_approved')->default(true);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('reviews');
    }
};