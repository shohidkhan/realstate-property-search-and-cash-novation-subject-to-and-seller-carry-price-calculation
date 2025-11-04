<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(UsersTableSeeder::class);
        $this->call(SocialMediaSeeder::class);
        $this->call(SystemSettingSeeder::class);
        $this->call(DynamicPageSeeder::class);
        $this->call(BannerSeeder::class);
        $this->call(HomeHowWorkSeeder::class);
        $this->call(TestimonialSeeder::class);
        $this->call(PlanSeeder::class);
        $this->call(PricingSeeder::class);
        $this->call(AccountSeeder::class);
        $this->call(SubscriptionSeeder::class);
    }
}