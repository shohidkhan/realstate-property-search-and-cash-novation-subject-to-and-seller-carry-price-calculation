<?php

namespace Database\Seeders;

use App\Enum\PageEnum;
use App\Enum\SectionEnum;
use App\Models\CMS;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BannerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CMS::insert([
            'page_name' => PageEnum::HOME,
            'section_name' => SectionEnum::HOME_BANNER,
            'title' => '"Type an Address. Get Your Instant Profit-Safe Offer."',
            'description' => 'Eliminate the guesswork in wholesaling. Our proprietary algorithm analyzes market data and investor margins to calculate the exact offer price that maximizes profit potential and secures your assignment fee with confidence.',
            'background_image' => 'backend/assets/images/home_banner.png',
        ]);
    }
}
