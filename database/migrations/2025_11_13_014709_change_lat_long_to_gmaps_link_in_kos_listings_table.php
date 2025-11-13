<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('kos_listings', function (Blueprint $table) {
            $table->dropColumn(['latitude', 'longitude']);

            $table->text('gmaps_link')->nullable()->after('city');
        });
    }

    public function down()
    {
        Schema::table('kos_listings', function (Blueprint $table) {
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();

            $table->dropColumn('gmaps_link');
        });
    }
};