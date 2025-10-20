<?php

namespace Database\Seeders;

use App\Enum\PageEnum;
use App\Enum\SectionEnum;
use App\Models\CMS;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HomeHowWorkSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CMS::insert([
           [
            'page_name' =>  PageEnum::HOME,
            'section_name' => SectionEnum::HOME_HOW_WORK,
            'title' => "Your Path to Profitable Deals in 3 Simple Steps",
            'sub_title' => 'How It Works',
            'description' => "We've simplified the entire underwriting process to save you time.",
           ],
           [
            'page_name' =>  PageEnum::HOME,
            'section_name' => SectionEnum::HOME_HOW_WORKS,
            'title' => "Input Property Address",
            'sub_title' => null,
            'description' => "Simply type in the property location you're evaluating to begin your analysis",
           ],
           [
            'page_name' =>  PageEnum::HOME,
            'section_name' => SectionEnum::HOME_HOW_WORKS,
            'title' => "Get Instant Offer Calculation",
            'sub_title' => null,
            'description' => "Our powerful algorithm instantly analyzes market data to generate your ideal cash offer range.",
           ],
           [
            'page_name' =>  PageEnum::HOME,
            'section_name' => SectionEnum::HOME_HOW_WORKS,
            'title' => "Confidently Make Your Offer",
            'sub_title' => null,
            'description' => "Leverage data-backed pricing to secure profitable deals and streamline your wholesaling process.",
           ],
        ]);
    }
}
