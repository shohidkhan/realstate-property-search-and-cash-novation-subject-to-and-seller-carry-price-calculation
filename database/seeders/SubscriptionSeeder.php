<?php

namespace Database\Seeders;

use App\Models\Subscription;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SubscriptionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Subscription::insert([
            'user_id' => 4,
            'plan_id' => 3,
            'fanbasis_subscription_id' => 'fgyjug746',
            'session_id' => 'fgyjug746',
            'status' => 'active',
            'trial_end_at' => '2025-11-5 10:13:16',
            'end_at' => '2025-11-30 10:13:16',
        ]);
    }
}
