<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('kos_facilities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kos_id')->constrained('kos_listings')->onDelete('cascade');
            $table->enum('facility_type', ['room', 'shared']);
            $table->string('name');
            $table->string('description')->nullable();
            $table->boolean('is_available')->default(true);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('kos_facilities');
    }
};