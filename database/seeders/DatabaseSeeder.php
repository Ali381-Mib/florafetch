<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Plant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin account
        User::create([
            'name' => 'Admin',
            'email' => 'admin@florafetch.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // Demo customer
        User::create([
            'name' => 'Test Customer',
            'email' => 'customer@florafetch.com',
            'password' => bcrypt('password'),
            'role' => 'customer',
        ]);

        $categories = ['Indoor', 'Outdoor', 'Succulents', 'Flowering', 'Medicinal', 'Accessories'];
        foreach ($categories as $name) {
            Category::create(['name' => $name, 'slug' => Str::slug($name)]);
        }

        $plants = [
            // ---- Indoor ----
            ['name' => 'Snake Plant', 'botanical' => 'Sansevieria trifasciata', 'category' => 'Indoor', 'price' => 1200, 'sunlight' => 'Low to indirect', 'watering' => 'Once every 2 weeks', 'pet' => false, 'low' => true, 'growth' => 'Slow', 'desc' => 'One of the toughest houseplants around — tall, sword-like leaves that purify indoor air and tolerate neglect better than almost any other plant.', 'image' => 'https://images.unsplash.com/photo-1593482892290-f54927ae1bb6?w=600&h=450&fit=crop'],
            ['name' => 'Money Plant', 'botanical' => 'Epipremnum aureum', 'category' => 'Indoor', 'price' => 800, 'sunlight' => 'Indirect', 'watering' => 'Weekly', 'pet' => false, 'low' => true, 'growth' => 'Fast', 'desc' => 'A trailing vine with heart-shaped leaves, popular for shelves and hanging baskets. Grows quickly and is considered a symbol of good fortune.', 'image' => 'https://images.unsplash.com/photo-1614594975525-e45190c55d0b?w=600&h=450&fit=crop'],
            ['name' => 'Peace Lily', 'botanical' => 'Spathiphyllum', 'category' => 'Indoor', 'price' => 1100, 'sunlight' => 'Low to indirect', 'watering' => 'Twice a week', 'pet' => false, 'low' => true, 'growth' => 'Medium', 'desc' => 'Glossy dark leaves with elegant white blooms. Thrives in low light and is known for helping freshen indoor air.', 'image' => 'https://images.unsplash.com/photo-1746686277463-0aaa33119b56?w=600&h=450&fit=crop'],
            ['name' => 'Fiddle Leaf Fig', 'botanical' => 'Ficus lyrata', 'category' => 'Indoor', 'price' => 3200, 'sunlight' => 'Bright indirect', 'watering' => 'Weekly', 'pet' => false, 'low' => false, 'growth' => 'Medium', 'desc' => 'Large, violin-shaped leaves make this a favorite statement plant for living rooms and offices.', 'image' => 'https://images.unsplash.com/photo-1755355761632-b0478d4edbad?w=600&h=450&fit=crop'],
            ['name' => 'Lucky Bamboo', 'botanical' => 'Dracaena sanderiana', 'category' => 'Indoor', 'price' => 900, 'sunlight' => 'Indirect', 'watering' => 'Weekly (top-up water)', 'pet' => true, 'low' => true, 'growth' => 'Slow', 'desc' => 'Grows happily in just a glass of water. A popular desk plant believed to bring good luck.', 'image' => 'https://images.unsplash.com/photo-1524222928538-afb4409a0d70?w=600&h=450&fit=crop'],
            ['name' => 'Spider Plant', 'botanical' => 'Chlorophytum comosum', 'category' => 'Indoor', 'price' => 750, 'sunlight' => 'Bright indirect', 'watering' => 'Weekly', 'pet' => true, 'low' => true, 'growth' => 'Fast', 'desc' => 'Arching striped leaves and baby "spiderettes" that dangle from the mother plant — easy to grow and propagate.', 'image' => 'https://images.unsplash.com/photo-1572688484438-313a6e50c333?w=600&h=450&fit=crop'],
            ['name' => 'ZZ Plant', 'botanical' => 'Zamioculcas zamiifolia', 'category' => 'Indoor', 'price' => 1400, 'sunlight' => 'Low to bright indirect', 'watering' => 'Once every 3 weeks', 'pet' => false, 'low' => true, 'growth' => 'Slow', 'desc' => 'Glossy, waxy leaves and near-indestructible nature make this the go-to plant for busy households.', 'image' => 'https://images.unsplash.com/photo-1501004318641-b39e6451bec6?w=600&h=450&fit=crop'],
            ['name' => 'Golden Pothos', 'botanical' => 'Epipremnum aureum', 'category' => 'Indoor', 'price' => 850, 'sunlight' => 'Low to bright indirect', 'watering' => 'Weekly', 'pet' => false, 'low' => true, 'growth' => 'Fast', 'desc' => 'A hardy trailing vine with heart-shaped, marbled leaves. Great for shelves or climbing a support pole.', 'image' => 'https://images.unsplash.com/photo-1534726955665-2cb2d145f2ad?w=600&h=450&fit=crop'],
            ['name' => 'Rubber Plant', 'botanical' => 'Ficus elastica', 'category' => 'Indoor', 'price' => 1800, 'sunlight' => 'Bright indirect', 'watering' => 'Weekly', 'pet' => false, 'low' => false, 'growth' => 'Medium', 'desc' => 'Thick, glossy burgundy-green leaves on a sturdy stem — a bold, low-fuss centerpiece plant.', 'image' => 'https://images.unsplash.com/photo-1477554193778-9562c28588c0?w=600&h=450&fit=crop'],

            // ---- Outdoor ----
            ['name' => 'Areca Palm', 'botanical' => 'Dypsis lutescens', 'category' => 'Outdoor', 'price' => 2500, 'sunlight' => 'Full sun', 'watering' => 'Twice a week', 'pet' => true, 'low' => false, 'growth' => 'Medium', 'desc' => 'Feathery, arching fronds that bring a tropical feel to any patio or garden corner.', 'image' => 'https://images.unsplash.com/photo-1733743366591-398701d23feb?w=600&h=450&fit=crop'],
            ['name' => 'Bougainvillea', 'botanical' => 'Bougainvillea glabra', 'category' => 'Outdoor', 'price' => 1300, 'sunlight' => 'Full sun', 'watering' => 'Twice a week', 'pet' => false, 'low' => false, 'growth' => 'Fast', 'desc' => 'Vibrant papery bracts in pink, purple, or orange. A classic climbing shrub for walls and fences.', 'image' => 'https://images.unsplash.com/photo-1529916005909-d8be62bd4935?w=600&h=450&fit=crop'],
            ['name' => 'Croton', 'botanical' => 'Codiaeum variegatum', 'category' => 'Outdoor', 'price' => 1100, 'sunlight' => 'Full sun', 'watering' => 'Twice a week', 'pet' => false, 'low' => false, 'growth' => 'Medium', 'desc' => 'Bright, multi-colored leaves in red, yellow, and green — adds instant color to any garden bed.', 'image' => 'https://images.unsplash.com/photo-1508740816715-edb52375ae20?w=600&h=450&fit=crop'],
            ['name' => 'Plumeria', 'botanical' => 'Plumeria alba', 'category' => 'Outdoor', 'price' => 1600, 'sunlight' => 'Full sun', 'watering' => 'Weekly', 'pet' => false, 'low' => true, 'growth' => 'Medium', 'desc' => 'Fragrant, waxy flowers on a small ornamental tree — a garden favorite for its scent and shape.'],
            ['name' => 'Neem Tree (Sapling)', 'botanical' => 'Azadirachta indica', 'category' => 'Outdoor', 'price' => 950, 'sunlight' => 'Full sun', 'watering' => 'Weekly', 'pet' => true, 'low' => true, 'growth' => 'Fast', 'desc' => 'A hardy, fast-growing tree valued across South Asia for its shade and traditional household uses.'],
            ['name' => 'Curry Leaf Plant', 'botanical' => 'Murraya koenigii', 'category' => 'Outdoor', 'price' => 700, 'sunlight' => 'Full sun', 'watering' => 'Twice a week', 'pet' => false, 'low' => false, 'growth' => 'Medium', 'desc' => 'A compact aromatic shrub — grow your own curry leaves fresh for the kitchen.'],

            // ---- Succulents ----
            ['name' => 'Echeveria', 'botanical' => 'Echeveria elegans', 'category' => 'Succulents', 'price' => 600, 'sunlight' => 'Full sun', 'watering' => 'Once every 2 weeks', 'pet' => true, 'low' => true, 'growth' => 'Slow', 'desc' => 'Perfect rosette-shaped succulent in soft blue-green tones — an easy, decorative desk companion.', 'image' => 'https://images.unsplash.com/photo-1459156212016-c812468e2115?w=600&h=450&fit=crop'],
            ['name' => 'Mini Cactus', 'botanical' => 'Mammillaria sp.', 'category' => 'Succulents', 'price' => 500, 'sunlight' => 'Full sun', 'watering' => 'Once every 3 weeks', 'pet' => true, 'low' => true, 'growth' => 'Slow', 'desc' => 'A tiny, low-maintenance cactus that stays happy on a sunny windowsill for years.', 'image' => 'https://images.unsplash.com/photo-1723300937970-3c9e16d039c3?w=600&h=450&fit=crop'],
            ['name' => 'Jade Plant', 'botanical' => 'Crassula ovata', 'category' => 'Succulents', 'price' => 750, 'sunlight' => 'Full sun', 'watering' => 'Once every 2 weeks', 'pet' => false, 'low' => true, 'growth' => 'Slow', 'desc' => 'Thick, coin-shaped leaves on woody stems. A long-living succulent often kept as a good-luck charm.'],
            ['name' => 'Haworthia', 'botanical' => 'Haworthia fasciata', 'category' => 'Succulents', 'price' => 550, 'sunlight' => 'Bright indirect', 'watering' => 'Once every 2 weeks', 'pet' => true, 'low' => true, 'growth' => 'Slow', 'desc' => 'Small striped succulent that resembles a mini aloe — ideal for compact spaces.'],
            ['name' => 'Sedum Morganianum', 'botanical' => 'Sedum morganianum', 'category' => 'Succulents', 'price' => 650, 'sunlight' => 'Full sun', 'watering' => 'Once every 2 weeks', 'pet' => true, 'low' => true, 'growth' => 'Slow', 'desc' => 'Also called "Burro\'s Tail" — trailing strands of plump, bead-like leaves, great for hanging pots.'],
            ['name' => 'Panda Plant', 'botanical' => 'Kalanchoe tomentosa', 'category' => 'Succulents', 'price' => 600, 'sunlight' => 'Full sun', 'watering' => 'Once every 2 weeks', 'pet' => false, 'low' => true, 'growth' => 'Slow', 'desc' => 'Soft, velvety silver leaves with brown-tipped edges — a fuzzy, huggable-looking succulent.'],

            // ---- Flowering ----
            ['name' => 'Hibiscus', 'botanical' => 'Hibiscus rosa-sinensis', 'category' => 'Flowering', 'price' => 1500, 'sunlight' => 'Full sun', 'watering' => 'Daily', 'pet' => false, 'low' => false, 'growth' => 'Fast', 'desc' => 'Large, showy blooms in red, pink, or yellow that open fresh each morning through the season.', 'image' => 'https://images.unsplash.com/photo-1597848212624-a19eb35e2651?w=600&h=450&fit=crop'],
            ['name' => 'Rose', 'botanical' => 'Rosa sp.', 'category' => 'Flowering', 'price' => 1400, 'sunlight' => 'Full sun', 'watering' => 'Daily', 'pet' => false, 'low' => false, 'growth' => 'Medium', 'desc' => 'The classic garden favorite. Fragrant blooms in a wide range of colors, perfect for beds and pots alike.'],
            ['name' => 'Marigold', 'botanical' => 'Tagetes erecta', 'category' => 'Flowering', 'price' => 400, 'sunlight' => 'Full sun', 'watering' => 'Daily', 'pet' => false, 'low' => false, 'growth' => 'Fast', 'desc' => 'Cheerful orange and yellow blooms that flower quickly and help repel common garden pests.'],
            ['name' => 'Petunia', 'botanical' => 'Petunia sp.', 'category' => 'Flowering', 'price' => 450, 'sunlight' => 'Full sun', 'watering' => 'Daily', 'pet' => false, 'low' => false, 'growth' => 'Fast', 'desc' => 'Trumpet-shaped flowers in vivid colors, ideal for hanging baskets and window boxes.'],
            ['name' => 'Sunflower', 'botanical' => 'Helianthus annuus', 'category' => 'Flowering', 'price' => 500, 'sunlight' => 'Full sun', 'watering' => 'Daily', 'pet' => false, 'low' => false, 'growth' => 'Fast', 'desc' => 'Tall and bright, this cheerful bloom turns to follow the sun through the day.'],
            ['name' => 'Jasmine', 'botanical' => 'Jasminum sambac', 'category' => 'Flowering', 'price' => 800, 'sunlight' => 'Full sun', 'watering' => 'Twice a week', 'pet' => false, 'low' => true, 'growth' => 'Medium', 'desc' => 'Small white star-shaped flowers with an unmistakably sweet fragrance, best enjoyed in the evening.'],

            // ---- Medicinal ----
            ['name' => 'Aloe Vera', 'botanical' => 'Aloe barbadensis miller', 'category' => 'Medicinal', 'price' => 700, 'sunlight' => 'Full sun', 'watering' => 'Weekly', 'pet' => false, 'low' => true, 'growth' => 'Medium', 'desc' => 'Thick, gel-filled leaves make this one of the most widely kept household plants for generations.', 'image' => 'https://images.unsplash.com/photo-1509423350716-97f9360b4e09?w=600&h=450&fit=crop'],
            ['name' => 'Tulsi (Holy Basil)', 'botanical' => 'Ocimum tenuiflorum', 'category' => 'Medicinal', 'price' => 450, 'sunlight' => 'Full sun', 'watering' => 'Daily', 'pet' => false, 'low' => false, 'growth' => 'Fast', 'desc' => 'A fragrant herb widely grown in South Asian households, often kept near doorways and courtyards.'],
            ['name' => 'Mint', 'botanical' => 'Mentha spicata', 'category' => 'Medicinal', 'price' => 350, 'sunlight' => 'Partial sun', 'watering' => 'Daily', 'pet' => true, 'low' => false, 'growth' => 'Fast', 'desc' => 'A fast-spreading, fragrant herb perfect for tea, cooking, and fresh garnishes right off the plant.'],
            ['name' => 'Lemongrass', 'botanical' => 'Cymbopogon citratus', 'category' => 'Medicinal', 'price' => 400, 'sunlight' => 'Full sun', 'watering' => 'Twice a week', 'pet' => true, 'low' => true, 'growth' => 'Fast', 'desc' => 'Tall, citrus-scented grass used widely in teas and cooking — easy to grow in pots or garden beds.'],
            ['name' => 'Ashwagandha', 'botanical' => 'Withania somnifera', 'category' => 'Medicinal', 'price' => 600, 'sunlight' => 'Full sun', 'watering' => 'Weekly', 'pet' => false, 'low' => true, 'growth' => 'Medium', 'desc' => 'A hardy shrub traditionally grown in home gardens across South Asia for generations.'],
            ['name' => 'Ginger Plant', 'botanical' => 'Zingiber officinale', 'category' => 'Medicinal', 'price' => 500, 'sunlight' => 'Partial shade', 'watering' => 'Twice a week', 'pet' => true, 'low' => false, 'growth' => 'Medium', 'desc' => 'Lush, tropical-looking leaves growing from an edible rhizome — a fun, functional container plant.'],

            // ---- Accessories ----
            ['name' => 'All-Purpose Plant Fertilizer', 'botanical' => null, 'category' => 'Accessories', 'price' => 450, 'sunlight' => null, 'watering' => null, 'pet' => false, 'low' => true, 'growth' => null, 'desc' => 'Balanced liquid fertilizer for healthy leaf and root growth — suitable for most indoor and outdoor plants. Apply every 2-4 weeks.'],
            ['name' => 'Organic Potting Soil Mix (5kg)', 'botanical' => null, 'category' => 'Accessories', 'price' => 600, 'sunlight' => null, 'watering' => null, 'pet' => false, 'low' => true, 'growth' => null, 'desc' => 'Well-draining, nutrient-rich potting mix ready to use for repotting or fresh planting.'],
            ['name' => 'Ceramic Pot (Medium)', 'botanical' => null, 'category' => 'Accessories', 'price' => 900, 'sunlight' => null, 'watering' => null, 'pet' => false, 'low' => true, 'growth' => null, 'desc' => 'Glazed ceramic pot with a drainage hole and saucer — a sturdy, decorative home for medium-sized plants.'],
            ['name' => 'Terracotta Pot (Small)', 'botanical' => null, 'category' => 'Accessories', 'price' => 350, 'sunlight' => null, 'watering' => null, 'pet' => false, 'low' => true, 'growth' => null, 'desc' => 'Classic breathable clay pot that helps prevent overwatering — ideal for succulents and small plants.'],
            ['name' => 'Plastic Nursery Pot Set (3-pack)', 'botanical' => null, 'category' => 'Accessories', 'price' => 500, 'sunlight' => null, 'watering' => null, 'pet' => false, 'low' => true, 'growth' => null, 'desc' => 'Lightweight, budget-friendly nursery pots in 3 sizes with drainage holes — great for propagation or repotting.'],
        ];

        foreach ($plants as $p) {
            $category = Category::where('name', $p['category'])->first();
            Plant::create([
                'category_id' => $category->id,
                'name' => $p['name'],
                'botanical_name' => $p['botanical'],
                'description' => $p['desc'],
                'price' => $p['price'],
                'size' => 'medium',
                'sunlight' => $p['sunlight'],
                'watering_frequency' => $p['watering'],
                'pet_friendly' => $p['pet'],
                'low_maintenance' => $p['low'],
                'growth_rate' => $p['growth'],
                'stock' => rand(5, 30),
                'image' => $p['image'] ?? null,
            ]);
        }
    }
}
