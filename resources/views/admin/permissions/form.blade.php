<div class="form-group">
    <label>Permission Name</label>
    <input
        type="text"
        name="name"
        class="form-control"
        value="{{ old('name', $permission->name ?? '') }}"
        placeholder="e.g. manage permissions"
        required>
</div>