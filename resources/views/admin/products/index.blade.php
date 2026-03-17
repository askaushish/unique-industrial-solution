@extends('admin.layouts.app')

@section('page_title', 'Products')

@section('page_content')
<div class="card">
    <div class="card-header">
        <form class="row">
            <div class="col-md-3">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search name, sku, slug">
            </div>
            <div class="col-md-2">
                <select name="category_id" class="form-control">
                    <option value="">All Categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="stock_filter" class="form-control">
                    <option value="">Any Stock</option>
                    <option value="in_stock" @selected(request('stock_filter') == 'in_stock')>In Stock</option>
                    <option value="low_stock" @selected(request('stock_filter') == 'low_stock')>Low Stock</option>
                    <option value="out_of_stock" @selected(request('stock_filter') == 'out_of_stock')>Out of Stock</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-control">
                    <option value="">Any Status</option>
                    <option value="1" @selected(request('status') === '1')>Active</option>
                    <option value="0" @selected(request('status') === '0')>Inactive</option>
                </select>
            </div>
            <div class="col-md-3 d-flex">
                <button class="btn btn-primary mr-2">Filter</button>
                <a href="{{ route('admin.products.index') }}" class="btn btn-secondary mr-2">Reset</a>
                <a href="{{ route('admin.products.create') }}" class="btn btn-success">Add Product</a>
            </div>
        </form>
    </div>

    <div class="card-body table-responsive">
        <div class="mb-3">
            <a href="{{ route('admin.products.import.create') }}" class="btn btn-outline-primary">Import Excel</a>
        </div>
        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>SKU</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Status</th>
                    <th width="180">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr>
                    <td>
                        @php $img = $product->images->firstWhere('is_primary', true) ?? $product->images->first(); @endphp
                        @if($img)
                            <img src="{{ asset('storage/' . $img->image_path) }}" width="60" height="60" style="object-fit:cover;border-radius:8px;">
                        @endif
                    </td>
                    <td>{{ $product->name }}<br><small class="text-muted">{{ $product->slug }}</small></td>
                    <td>{{ $product->sku }}</td>
                    <td>{{ $product->category?->name }}</td>
                    <td>{{ number_format($product->price, 2) }}</td>
                    <td>{{ $product->stock }}</td>
                    <td>{!! $product->status ? '<span class="badge badge-success">Active</span>' : '<span class="badge badge-secondary">Inactive</span>' !!}</td>
                    <td class="d-flex flex-wrap">
                        <a href="{{ route('admin.products.show', $product) }}" class="btn btn-sm btn-info mr-1 mb-1">View</a>
                        <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-warning mr-1 mb-1">Edit</a>
                        <form action="{{ route('admin.products.destroy', $product) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Delete this product?')" class="btn btn-sm btn-danger mb-1">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                    <tr><td colspan="8" class="text-center">No products found.</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $products->links() }}
    </div>
</div>
@stop
