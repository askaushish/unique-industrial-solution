@extends('admin.layouts.app')

@section('page_title', 'Import Products')

@section('page_content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.products.import.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label>Excel / CSV File</label>
                <input type="file" name="file" class="form-control" required>
                <small class="text-muted">Expected columns: category, name, sku, short_description, description, price, compare_price, stock, low_stock_threshold, status, featured, meta_title, meta_description, meta_keywords</small>
            </div>
            <button class="btn btn-primary">Import</button>
        </form>
    </div>
</div>
@stop
