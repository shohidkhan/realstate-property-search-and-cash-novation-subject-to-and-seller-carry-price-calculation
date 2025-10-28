<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Plan::insert([
            [
                'name' => 'The Closer',
                'price' => 299,
                'description' => 'Automated Cash Offer Calculations',
                'features' => json_encode([
                    'Unlimited Property Searches',
                    'Instant Cash Offer Price',
                    'Data-Backed Comps Analysis',
                    'Access to Basic Support'
                ]),
            ],
            [
                'name' => 'The Strategist',
                'price' => 399,
                'description' => 'Cash offer plus novation offer',
                'features' => json_encode([
                    'Unlimited Property Searches',
                    'Instant Cash Offer Price',
                    'Data-Backed Comps Analysis',
                    'Access to Basic Support',
                    'Novation offer'
                ]),
            ],
            [
                'name' => 'The Deal Architect',
                'price' => 499,
                'description' => 'All offer types for any situation',
                'features' => json_encode([
                    'Unlimited Property Searches',
                    'Instant Cash Offer Price',
                    'Data-Backed Comps Analysis',
                    'Access to Basic Support',
                    'Automated Novation Offer Price',
                    'Subject To / Seller Carry',
                ]),
            ]
        ]);
    }
}
