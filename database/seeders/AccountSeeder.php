<?php

namespace Database\Seeders;

use App\Models\CMS;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AccountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CMS::insert([
            'page_name' => 'home',
            'section_name' => 'home_account',
            'title' => 'Tired of contracts falling out? Search the property address, get your instant profit safe offer, start making assignment fees.',
            'sub_title' => 'Create Account',
            'description' => 'Ready to make confident, data-backed offers? Get started now to unlock unlimited access to the market’s only automated underwriting tool.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}