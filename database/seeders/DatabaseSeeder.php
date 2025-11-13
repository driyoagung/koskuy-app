<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            UserSeeder::class,
            SystemSettingSeeder::class,
            KosListingSeeder::class,
            BookingSeeder::class,
            ReviewSeeder::class,
        ]);
    }
}