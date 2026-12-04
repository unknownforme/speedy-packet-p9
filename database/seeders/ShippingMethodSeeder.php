<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ShippingMethodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('shipping_methods')->updateOrInsert(['name' => 'klein pakket'], ['price_cents' => 495, 'is_trackable' => true]);
        DB::table('shipping_methods')->updateOrInsert(['name' => 'gemiddeld pakket'], ['price_cents' => 895, 'is_trackable' => true]);
        DB::table('shipping_methods')->updateOrInsert(['name' => 'groot pakket'], ['price_cents' => 1495, 'is_trackable' => true]);
        DB::table('shipping_methods')->updateOrInsert(['name' => 'klein spoed'], ['price_cents' => 795, 'is_trackable' => true]);
        DB::table('shipping_methods')->updateOrInsert(['name' => 'gemiddeld spoed'], ['price_cents' => 1095, 'is_trackable' => true]);
        DB::table('shipping_methods')->updateOrInsert(['name' => 'groot spoed'], ['price_cents' => 1995, 'is_trackable' => true]);
    }
}
