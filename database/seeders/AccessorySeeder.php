<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Plant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Adds the "Accessories" category and a handful of fertilizer/pot products
 * so plant detail pages can suggest real accessories under "Frequently
 * bought with". Safe to run on a database that already has data —
 * it only creates the category/products if they don't already exist.
 *
 * Run with: php artisan db:seed --class=AccessorySeeder
 */
class AccessorySeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::firstOrCreate(
            ['slug' => 'accessories'],
            ['name' => 'Accessories']
        );

        $products = [
            ['name' => 'All-Purpose Plant Fertilizer', 'price' => 450, 'desc' => 'Balanced liquid fertilizer for healthy leaf and root growth — suitable for most indoor and outdoor plants. Apply every 2-4 weeks.'],
            ['name' => 'Organic Potting Soil Mix (5kg)', 'price' => 600, 'desc' => 'Well-draining, nutrient-rich potting mix ready to use for repotting or fresh planting.'],
            ['name' => 'Ceramic Pot (Medium)', 'price' => 900, 'desc' => 'Glazed ceramic pot with a drainage hole and saucer — a sturdy, decorative home for medium-sized plants.'],
            ['name' => 'Terracotta Pot (Small)', 'price' => 350, 'desc' => 'Classic breathable clay pot that helps prevent overwatering — ideal for succulents and small plants.'],
            ['name' => 'Plastic Nursery Pot Set (3-pack)', 'price' => 500, 'desc' => 'Lightweight, budget-friendly nursery pots in 3 sizes with drainage holes — great for propagation or repotting.'],
        ];

        foreach ($products as $p) {
            Plant::firstOrCreate(
                ['name' => $p['name'], 'category_id' => $category->id],
                [
                    'description' => $p['desc'],
                    'price' => $p['price'],
                    'size' => 'medium',
                    'stock' => rand(10, 40),
                    'pet_friendly' => false,
                    'low_maintenance' => true,
                ]
            );
        }
    }
}
