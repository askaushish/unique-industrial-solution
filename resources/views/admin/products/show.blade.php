@extends('admin.layouts.app')

@section('page_title', 'Product Details')

@section('page_content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <h3>{{ $product->name }}</h3>
                <p><strong>Category:</strong> {{ $product->category?->name }}</p>
                <p><strong>SKU:</strong> {{ $product->sku }}</p>
                <p><strong>Price:</strong> {{ number_format($product->price, 2) }}</p>
                <p><strong>Stock:</strong> {{ $product->stock }}</p>
                <p><strong>Short Description:</strong> {{ $product->short_description }}</p>
                <p><strong>Description:</strong> {!! nl2br(e($product->description)) !!}</p>
                <p><strong>SEO Title:</strong> {{ $product->meta_title }}</p>
                <p><strong>SEO Description:</strong> {{ $product->meta_description }}</p>
                <p><strong>SEO Keywords:</strong> {{ $product->meta_keywords }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Images</h3></div>
            <div class="card-body">
                <div class="row">
                    @foreach($product->images as $img)
                    <div class="col-6 mb-3">
                        <img src="{{ asset('storage/' . $img->image_path) }}" class="img-fluid rounded">
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@stop
