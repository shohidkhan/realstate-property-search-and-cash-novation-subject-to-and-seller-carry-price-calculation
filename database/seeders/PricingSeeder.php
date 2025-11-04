<?php

namespace Database\Seeders;

use App\Models\CMS;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PricingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CMS::insert([
            'page_name' => 'home',
            'section_name' => 'home_pricing',
            'title' => 'Start My 3-Day Free Trial',
            'sub_title' => 'Pricing',
            'description' => 'All plans include unlimited property searches. Choose the offer strategies that fit your business.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
