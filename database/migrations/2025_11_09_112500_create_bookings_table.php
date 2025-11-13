<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('kos_id')->constrained('kos_listings')->onDelete('cascade');
            $table->foreignId('owner_id')->constrained('users')->onDelete('cascade');
            $table->string('booking_code')->unique();
            $table->date('start_date');
            $table->integer('duration_months');
            $table->decimal('total_amount', 12, 2);
            $table->decimal('admin_fee', 12, 2);
            $table->decimal('owner_amount', 12, 2);
            $table->enum('status', ['pending', 'confirmed', 'paid', 'active', 'completed', 'cancelled'])->default('pending');
            $table->string('payment_proof')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('confirmed_by_owner_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('bookings');
    }
};