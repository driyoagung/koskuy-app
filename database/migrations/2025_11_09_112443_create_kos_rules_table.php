<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('kos_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kos_id')->constrained('kos_listings')->onDelete('cascade');
            $table->text('rule_description');
            $table->enum('rule_type', ['allowed', 'prohibited']);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('kos_rules');
    }
};