<label class="form-label">Category</label>
<select name="category_id" class="form-select mb-2" required>
    @foreach($categories as $cat)
        <option value="{{ $cat->id }}" @selected(isset($plant) && $plant->category_id==$cat->id)>{{ $cat->name }}</option>
    @endforeach
</select>

<label class="form-label">Name</label>
<input type="text" name="name" value="{{ $plant->name ?? '' }}" class="form-control mb-2" required>

<label class="form-label">Botanical Name</label>
<input type="text" name="botanical_name" value="{{ $plant->botanical_name ?? '' }}" class="form-control mb-2">

<label class="form-label">Description</label>
<textarea name="description" class="form-control mb-2">{{ $plant->description ?? '' }}</textarea>

<label class="form-label">Price (Rs.)</label>
<input type="number" step="0.01" name="price" value="{{ $plant->price ?? '' }}" class="form-control mb-2" required>

<label class="form-label">Size</label>
<select name="size" class="form-select mb-2">
    @foreach(['small','medium','large'] as $s)
        <option value="{{ $s }}" @selected(($plant->size ?? '')==$s)>{{ ucfirst($s) }}</option>
    @endforeach
</select>

<label class="form-label">Sunlight Requirement</label>
<input type="text" name="sunlight" value="{{ $plant->sunlight ?? '' }}" class="form-control mb-2" placeholder="e.g. Full sun">

<label class="form-label">Watering Frequency</label>
<input type="text" name="watering_frequency" value="{{ $plant->watering_frequency ?? '' }}" class="form-control mb-2" placeholder="e.g. Twice a week">

<label class="form-label">Soil Recommendation</label>
<input type="text" name="soil_type" value="{{ $plant->soil_type ?? '' }}" class="form-control mb-2" placeholder="e.g. Well-draining sandy loam mix">

<label class="form-label">Temperature Needs</label>
<input type="text" name="temperature_range" value="{{ $plant->temperature_range ?? '' }}" class="form-control mb-2" placeholder="e.g. 18°C - 27°C">

<label class="form-label">Growth Rate</label>
<input type="text" name="growth_rate" value="{{ $plant->growth_rate ?? '' }}" class="form-control mb-2" placeholder="Slow / Medium / Fast">

<div class="form-check">
    <input class="form-check-input" type="checkbox" name="pet_friendly" value="1" @checked($plant->pet_friendly ?? false)>
    <label class="form-check-label">Pet Friendly</label>
</div>
<div class="form-check mb-2">
    <input class="form-check-input" type="checkbox" name="low_maintenance" value="1" @checked($plant->low_maintenance ?? false)>
    <label class="form-check-label">Low Maintenance</label>
</div>

<label class="form-label">Stock</label>
<input type="number" name="stock" value="{{ $plant->stock ?? 0 }}" class="form-control mb-2" required>

<label class="form-label">Image</label>
<input type="file" name="image" class="form-control mb-2">
