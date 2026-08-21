<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plant extends Model
{
    protected $fillable = [
        'category_id', 'name', 'botanical_name', 'description', 'price',
        'size', 'sunlight', 'watering_frequency', 'soil_type', 'temperature_range',
        'pet_friendly', 'low_maintenance', 'growth_rate', 'stock', 'image',
    ];

    protected $casts = [
        'pet_friendly' => 'boolean',
        'low_maintenance' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function getImageUrlAttribute(): string
    {
        if ($this->image) {
            // Already a full URL (e.g. seeded stock photo)
            if (str_starts_with($this->image, 'http')) {
                return $this->image;
            }
            // Uploaded via admin panel
            return asset('storage/' . $this->image);
        }

        return $this->generatedImage();
    }

    private function generatedImage(): string
    {
        $palettes = [
            ['#66BB6A', '#2E7D32'], ['#26A69A', '#00695C'], ['#FFB300', '#E65100'],
            ['#EC407A', '#AD1457'], ['#8D6E63', '#4E342E'], ['#42A5F5', '#1565C0'],
            ['#9CCC65', '#558B2F'], ['#26C6DA', '#00838F'],
        ];
        [$c1, $c2] = $palettes[crc32($this->name) % count($palettes)];
        $name = htmlspecialchars($this->name);

        // A simple, friendly potted-plant illustration (silhouette) drawn in white over the gradient,
        // so every generated card looks like an intentional illustration rather than a placeholder.
        $svg = <<<SVG
        <svg xmlns="http://www.w3.org/2000/svg" width="600" height="450" viewBox="0 0 600 450">
            <defs>
                <linearGradient id="g" x1="0" y1="0" x2="1" y2="1">
                    <stop offset="0%" stop-color="{$c1}"/>
                    <stop offset="100%" stop-color="{$c2}"/>
                </linearGradient>
            </defs>
            <rect width="600" height="450" fill="url(#g)"/>
            <circle cx="300" cy="170" r="130" fill="rgba(255,255,255,0.08)"/>

            <!-- pot -->
            <path d="M255 300 L345 300 L335 360 L265 360 Z" fill="rgba(255,255,255,0.9)"/>
            <rect x="248" y="288" width="104" height="16" rx="4" fill="rgba(255,255,255,0.95)"/>

            <!-- leaves -->
            <path d="M300 290 C 260 250, 250 190, 300 140 C 350 190, 340 250, 300 290 Z" fill="rgba(255,255,255,0.85)"/>
            <path d="M300 280 C 250 260, 210 210, 230 160 C 280 170, 310 220, 300 280 Z" fill="rgba(255,255,255,0.7)"/>
            <path d="M300 280 C 350 260, 390 210, 370 160 C 320 170, 290 220, 300 280 Z" fill="rgba(255,255,255,0.7)"/>

            <text x="300" y="405" font-family="Arial, sans-serif" font-size="26" fill="#ffffff" text-anchor="middle" font-weight="600">{$name}</text>
        </svg>
        SVG;

        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }

    public function averageRating(): float
    {
        return round($this->reviews()->avg('rating') ?? 0, 1);
    }

    // "Frequently bought with" - other plants in the same category, plus
    // accessory products (fertilizer, pots, soil) that pair with any plant.
    public function relatedPlants()
    {
        $sameCategory = Plant::where('category_id', $this->category_id)
            ->where('id', '!=', $this->id)
            ->take(2)
            ->get();

        $accessories = collect();
        if (optional($this->category)->slug !== 'accessories') {
            $accessories = Plant::whereHas('category', fn ($q) => $q->where('slug', 'accessories'))
                ->where('id', '!=', $this->id)
                ->inRandomOrder()
                ->take(2)
                ->get();
        }

        return $sameCategory->merge($accessories)->take(4);
    }
}
