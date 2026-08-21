<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Plant;
use Illuminate\Http\Request;

class PlantController extends Controller
{
    public function index()
    {
        $plants = Plant::with('category')->latest()->paginate(15);
        return view('admin.plants.index', compact('plants'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.plants.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('plants', 'public');
        }

        Plant::create($data);

        return redirect()->route('admin.plants.index')->with('status', 'Plant added.');
    }

    public function edit(Plant $plant)
    {
        $categories = Category::all();
        return view('admin.plants.edit', compact('plant', 'categories'));
    }

    public function update(Request $request, Plant $plant)
    {
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('plants', 'public');
        }

        $plant->update($data);

        return redirect()->route('admin.plants.index')->with('status', 'Plant updated.');
    }

    public function destroy(Plant $plant)
    {
        $plant->delete();
        return back()->with('status', 'Plant deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'botanical_name' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'size' => 'required|in:small,medium,large',
            'sunlight' => 'nullable|string|max:255',
            'watering_frequency' => 'nullable|string|max:255',
            'soil_type' => 'nullable|string|max:255',
            'temperature_range' => 'nullable|string|max:255',
            'pet_friendly' => 'nullable|boolean',
            'low_maintenance' => 'nullable|boolean',
            'growth_rate' => 'nullable|string|max:255',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|max:2048',
        ]);
    }
}
