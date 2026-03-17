<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>Name</label>
            <input name="name" value="{{ old('name', $category->name ?? '') }}" class="form-control" required>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="1" @selected(old('status', $category->status ?? 1) == 1)>Active</option>
                <option value="0" @selected(old('status', $category->status ?? 1) == 0)>Inactive</option>
            </select>
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="4" class="form-control">{{ old('description', $category->description ?? '') }}</textarea>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Meta Title</label>
            <input name="meta_title" value="{{ old('meta_title', $category->meta_title ?? '') }}" class="form-control">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Meta Description</label>
            <input name="meta_description" value="{{ old('meta_description', $category->meta_description ?? '') }}" class="form-control">
        </div>
    </div>
</div>
