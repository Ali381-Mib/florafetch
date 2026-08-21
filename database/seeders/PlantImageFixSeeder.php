<?php

namespace Database\Seeders;

use App\Models\Plant;
use Illuminate\Database\Seeder;

/**
 * Fills in real photo URLs for plants that were seeded without an image
 * (they were showing the generated icon placeholder instead of a photo).
 * Only updates plants that don't already have an image, so it's safe to
 * run on your existing database — it won't touch anything else.
 *
 * Run with: php artisan db:seed --class=PlantImageFixSeeder
 */
class PlantImageFixSeeder extends Seeder
{
    public function run(): void
    {
        $images = [
            'Spider Plant' => 'https://images.unsplash.com/photo-1572688484438-313a6e50c333?w=600&h=450&fit=crop',
            'ZZ Plant' => 'https://images.unsplash.com/photo-1501004318641-b39e6451bec6?w=600&h=450&fit=crop',
            'Golden Pothos' => 'https://images.unsplash.com/photo-1534726955665-2cb2d145f2ad?w=600&h=450&fit=crop',
            'Rubber Plant' => 'https://images.unsplash.com/photo-1477554193778-9562c28588c0?w=600&h=450&fit=crop',
            'Bougainvillea' => 'https://images.unsplash.com/photo-1529916005909-d8be62bd4935?w=600&h=450&fit=crop',
            'Croton' => 'https://images.unsplash.com/photo-1508740816715-edb52375ae20?w=600&h=450&fit=crop',
        ];

        foreach ($images as $name => $url) {
            Plant::where('name', $name)
                ->whereNull('image')
                ->update(['image' => $url]);
        }
    }
}
