@php
    $selectedCategory = old('category_id', $product->category_id ?? '');
@endphp

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Product Name</label>
                        <input name="name" class="form-control" value="{{ old('name', $product->name ?? '') }}" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>SKU</label>
                        <input name="sku" class="form-control" value="{{ old('sku', $product->sku ?? '') }}">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Category</label>
                        <select name="category_id" class="form-control" required>
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" @selected($selectedCategory == $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Price</label>
                        <input name="price" type="number" step="0.01" class="form-control" value="{{ old('price', $product->price ?? 0) }}" required>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Compare Price</label>
                        <input name="compare_price" type="number" step="0.01" class="form-control" value="{{ old('compare_price', $product->compare_price ?? '') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Stock</label>
                        <input name="stock" type="number" class="form-control" value="{{ old('stock', $product->stock ?? 0) }}" required>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Low Stock Threshold</label>
                        <input name="low_stock_threshold" type="number" class="form-control" value="{{ old('low_stock_threshold', $product->low_stock_threshold ?? 5) }}" required>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="1" @selected(old('status', $product->status ?? 1) == 1)>Active</option>
                            <option value="0" @selected(old('status', $product->status ?? 1) == 0)>Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Featured</label>
                        <select name="featured" class="form-control">
                            <option value="0" @selected(old('featured', $product->featured ?? 0) == 0)>No</option>
                            <option value="1" @selected(old('featured', $product->featured ?? 0) == 1)>Yes</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="form-group">
                        <label>Short Description</label>
                        <textarea name="short_description" rows="3" class="form-control">{{ old('short_description', $product->short_description ?? '') }}</textarea>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" rows="6" class="form-control">{{ old('description', $product->description ?? '') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h3 class="card-title">Product Images</h3></div>
            <div class="card-body">
                <div class="dropzone-box" data-dropzone>
                    <p class="mb-2"><strong>Drag & drop product images here</strong></p>
                    <p class="text-muted mb-0">or click to browse</p>
                    <input type="file" name="images[]" multiple accept="image/*" hidden data-dropzone-input>
                </div>
                <div class="preview-grid" data-dropzone-preview></div>

                @if(isset($product) && $product->images->count())
                    <hr>
                    <h5>Existing Images</h5>
                    <div class="row">
                        @foreach($product->images as $img)
                            <div class="col-md-2 text-center mb-3">
                                <img src="{{ asset('storage/' . $img->image_path) }}" class="img-fluid rounded mb-2" style="height:100px;object-fit:cover;">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="primary_image_id" value="{{ $img->id }}" @checked($img->is_primary)>
                                    <label class="form-check-label">Primary</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input delete-image-checkbox" type="checkbox" value="{{ $img->id }}">
                                    <label class="form-check-label">Delete</label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <input type="hidden" name="delete_image_ids" id="delete_image_ids">
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header"><h3 class="card-title">SEO</h3></div>
            <div class="card-body">
                <div class="form-group">
                    <label>Meta Title</label>
                    <input name="meta_title" class="form-control" value="{{ old('meta_title', $product->meta_title ?? '') }}">
                </div>
                <div class="form-group">
                    <label>Meta Description</label>
                    <textarea name="meta_description" rows="3" class="form-control">{{ old('meta_description', $product->meta_description ?? '') }}</textarea>
                </div>
                <div class="form-group">
                    <label>Meta Keywords</label>
                    <input name="meta_keywords" class="form-control" value="{{ old('meta_keywords', $product->meta_keywords ?? '') }}">
                </div>
            </div>
        </div>
    </div>
</div>

@if(isset($product))
<script>
document.addEventListener('DOMContentLoaded', function () {
    const checkboxes = document.querySelectorAll('.delete-image-checkbox');
    const hidden = document.getElementById('delete_image_ids');
    function sync() {
        hidden.value = [...checkboxes].filter(c => c.checked).map(c => c.value).join(',');
    }
    checkboxes.forEach(c => c.addEventListener('change', sync));
});
</script>
@endif
