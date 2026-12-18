@php($product = $product ?? null)
<div class="mb-3">
    <label class="form-label">Name</label>
    <input name="name" value="{{ old('name', $product?->name) }}" class="form-control" required>
</div>
<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Price</label>
        <input type="number" step="0.01" min="0" name="price" value="{{ old('price', $product?->price) }}" class="form-control" required>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Stock</label>
        <input type="number" min="0" name="stock" value="{{ old('stock', $product?->stock) }}" class="form-control" required>
    </div>
</div>
<div class="mb-3">
    <label class="form-label">Category</label>
    <select name="category_id" class="form-select" required>
        <option value="">Select category</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected(old('category_id', $product?->category_id) == $category->id)>{{ $category->name }}</option>
        @endforeach
    </select>
</div>
<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Material</label>
        <input name="material" value="{{ old('material', $product?->material) }}" class="form-control">
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Eco Score</label>
        <input type="number" min="0" max="100" name="eco_score" value="{{ old('eco_score', $product?->eco_score) }}" class="form-control">
    </div>
</div>
<div class="form-check mb-3">
    <input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active" @checked(old('is_active', $product?->is_active ?? true))>
    <label class="form-check-label" for="is_active">Active</label>
</div>
<div class="mb-3">
    <label class="form-label">Image</label>
    <input type="file" name="image" accept="image/*" class="form-control">
    @if ($product?->image)
        <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" class="mt-2" style="height:80px">
    @endif
</div>
