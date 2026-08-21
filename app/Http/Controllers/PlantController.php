<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Plant;
use Illuminate\Http\Request;

class PlantController extends Controller
{
    // Public catalog with filters
    public function index(Request $request)
    {
        $query = Plant::with('category');

        if ($request->filled('category')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $request->category));
        }
        if ($request->filled('low_maintenance')) {
            $query->where('low_maintenance', true);
        }
        if ($request->filled('pet_friendly')) {
            $query->where('pet_friendly', true);
        }
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }
        if ($request->filled('growth_rate')) {
            $query->where('growth_rate', $request->growth_rate);
        }
        if ($request->filled('q')) {
            $query->where('name', 'like', '%' . $request->q . '%');
        }

        $plants = $query->paginate(12)->withQueryString();
        $categories = Category::all();

        return view('plants.index', compact('plants', 'categories'));
    }

    public function show(Plant $plant)
    {
        $plant->load(['reviews.user']);
        $related = $plant->relatedPlants();

        return view('plants.show', compact('plant', 'related'));
    }
}
