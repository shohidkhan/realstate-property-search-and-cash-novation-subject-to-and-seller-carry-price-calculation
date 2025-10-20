<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Testimonial::insert([
            [
                'name' => 'Joel C.',
                'designation' => 'Flipper/Wholesaler',
                'rating' => 5,
                'image' => 'backend/assets/images/1.jpg',
                'video' => 'backend/assets/images/video1.mov',
            ],
            [
                'name' => 'Connor B.',
                'designation' => 'Wholesaler',
                'rating' => 5,
                'image' => 'backend/assets/images/2.jpg',
                'video' => 'backend/assets/images/video2.mov',
            ],
            [
                'name' => 'Tina T.',
                'designation' => 'Wholesaler',
                'rating' => 5,
                'image' => 'backend/assets/images/3.jpg',
                'video' => 'backend/assets/images/video3.mov',
            ],
        ]);
    }
}
