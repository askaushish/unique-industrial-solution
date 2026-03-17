@extends('frontend.layouts.app')

@section('title', ($product->name ?? 'Product Details') . ' | Unique Industrial Solution')

@section('content')
@php

$categoryName = $product->category->name ?? $product->category_name ?? 'Industrial Product';
@endphp

<section class="product-details-hero">
    <div class="container">
        <div class="breadcrumb-wrap">
            <a href="{{ route('home') }}">Home</a>
            <span>/</span>
            <a href="{{ route('products') }}">Products</a>
            <span>/</span>
            <span>{{ $product->name }}</span>
        </div>
    </div>
</section>

<section class="product-details-section">
    <div class="container">
        <div class="product-details-grid">
            <div class="product-gallery-card">
                <div class="product-main-image">
                    <img
                        src="{{ $product->image_url }}"
                        alt="{{ $product->name }}"
                        onerror="this.onerror=null;this.src='{{ asset('frontend/images/product-placeholder.jpg') }}';" />
                </div>
            </div>

            <div class="product-info-card">
                <span class="product-category">{{ $categoryName }}</span>

                <h1>{{ $product->name }}</h1>

                @if(!empty($product->short_description))
                <p class="product-short-description">
                    {{ $product->short_description }}
                </p>
                @endif

                <div class="product-description">
                    {!! !empty($product->description)
                    ? nl2br(e($product->description))
                    : 'High-quality industrial and ESD-safe product suitable for packaging, electronics, and handling applications.' !!}
                </div>

                <div class="product-actions">
                    <a href="{{ route('contact', ['product' => $product->name]) }}" class="btn btn-outline">
                        Request Quote
                    </a>
                    <a
                        href="https://wa.me/919467972989?text={{ urlencode('Hello, I am interested in ' . $product->name . '. Please share details.') }}"
                        target="_blank"
                        class="btn btn-outline">
                        WhatsApp Us
                    </a>
                    <a href="{{ route('products') }}" class="btn btn-outline">
                        Back to Products
                    </a>
                </div>

                <div class="product-meta">
                    @if(!empty($product->sku))
                    <div class="meta-item">
                        <span class="meta-label">SKU</span>
                        <span class="meta-value">{{ $product->sku }}</span>
                    </div>
                    @endif

                    @if(!empty($product->brand))
                    <div class="meta-item">
                        <span class="meta-label">Brand</span>
                        <span class="meta-value">{{ $product->brand }}</span>
                    </div>
                    @endif

                    @if(isset($product->stock))
                    <div class="meta-item">
                        <span class="meta-label">Stock</span>
                        <span class="meta-value">
                            {{ $product->stock > 0 ? $product->stock . ' Available' : 'Out of Stock' }}
                        </span>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        @if(
        !empty($product->features) ||
        !empty($product->specification) ||
        !empty($product->specifications) ||
        !empty($product->application) ||
        !empty($product->applications)
        )
        <div class="product-extra-grid">
            @if(!empty($product->features))
            <div class="extra-card">
                <h3>Features</h3>
                <div class="extra-content">
                    {!! nl2br(e($product->features)) !!}
                </div>
            </div>
            @endif

            @if(!empty($product->specification) || !empty($product->specifications))
            <div class="extra-card">
                <h3>Specifications</h3>
                <div class="extra-content">
                    {!! nl2br(e($product->specification ?? $product->specifications)) !!}
                </div>
            </div>
            @endif

            @if(!empty($product->application) || !empty($product->applications))
            <div class="extra-card">
                <h3>Applications</h3>
                <div class="extra-content">
                    {!! nl2br(e($product->application ?? $product->applications)) !!}
                </div>
            </div>
            @endif
        </div>
        @endif
    </div>
</section>

@if(isset($relatedProducts) && $relatedProducts->count())
<section class="related-products-section">
    <div class="container">
        <div class="section-heading">
            <h2>Related Products</h2>
            <p>Explore more products from our industrial and ESD range.</p>
        </div>

        <div class="related-products-grid">
            @foreach($relatedProducts as $related)
            @php
            $relatedImage = asset('frontend/images/product-placeholder.jpg');

            if (!empty($related->image)) {
            $relatedImage = asset('storage/' . $related->image);
            } elseif (!empty($related->featured_image)) {
            $relatedImage = asset('storage/' . $related->featured_image);
            } elseif (!empty($related->thumbnail)) {
            $relatedImage = asset('storage/' . $related->thumbnail);
            }
            @endphp

            <div class="related-card">
                <a href="{{ route('products.show', $related->slug ?? $related->id) }}" class="related-card__image-wrap">
                    <img
                        src="{{ $related->image_url }}"
                        alt="{{ $related->name }}"
                        onerror="this.onerror=null;this.src='{{ asset('frontend/images/product-placeholder.jpg') }}';" />
                </a>

                <div class="related-card__body">
                    <h3>
                        <a href="{{ route('products.show', $related->slug ?? $related->id) }}">
                            {{ $related->name }}
                        </a>
                    </h3>

                    <p>
                        {{ \Illuminate\Support\Str::limit(strip_tags($related->description ?? ''), 90) }}
                    </p>

                    <a href="{{ route('products.show', $related->slug ?? $related->id) }}" class="btn btn-sm btn-primary">
                        View Details
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<style>
    .product-details-hero {
        padding: 24px 0;
        background: #f3f6fb;
        border-bottom: 1px solid #e5e7eb;
    }

    .breadcrumb-wrap {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        font-size: 14px;
        color: #6b7280;
    }

    .breadcrumb-wrap a {
        color: #17324d;
        text-decoration: none;
    }

    .breadcrumb-wrap a:hover {
        color: #ff7a00;
    }

    .product-details-section {
        padding: 60px 0 70px;
        background: #f8fafc;
    }

    .product-details-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 34px;
        align-items: start;
    }

    .product-gallery-card,
    .product-info-card,
    .extra-card,
    .related-card {
        background: #fff;
        border-radius: 18px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
    }

    .product-gallery-card {
        padding: 24px;
    }

    .product-main-image {
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 480px;
        background: #fff;
        border-radius: 14px;
        overflow: hidden;
    }

    .product-main-image img {
        width: 100%;
        max-height: 480px;
        object-fit: contain;
    }

    .product-info-card {
        padding: 30px;
    }

    .product-category {
        display: inline-block;
        margin-bottom: 12px;
        color: #ff7a00;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.6px;
    }

    .product-info-card h1 {
        margin: 0 0 16px;
        font-size: 38px;
        line-height: 1.2;
        color: #17324d;
    }

    .product-short-description {
        margin: 0 0 18px;
        font-size: 16px;
        color: #4b5563;
        line-height: 1.7;
    }

    .product-description {
        color: #6b7280;
        line-height: 1.9;
        font-size: 15px;
    }

    .product-actions {
        display: flex;
        gap: 14px;
        flex-wrap: wrap;
        margin-top: 28px;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        border-radius: 10px;
        padding: 12px 20px;
        font-weight: 600;
        font-size: 14px;
        transition: all 0.25s ease;
    }

    .btn-primary {
        background: #ff7a00;
        border: 1px solid #ff7a00;
        color: #fff;
    }

    .btn-primary:hover {
        background: #e56d00;
        border-color: #e56d00;
        color: #fff;
    }

    .btn-outline {
        background: transparent;
        border: 1px solid #d1d5db;
        color: #17324d;
    }

    .btn-outline:hover {
        background: #f9fafb;
        border-color: #17324d;
        color: #17324d;
    }

    .btn-sm {
        padding: 10px 16px;
        font-size: 13px;
    }

    .product-meta {
        margin-top: 30px;
        padding-top: 24px;
        border-top: 1px solid #e5e7eb;
        display: grid;
        gap: 14px;
    }

    .meta-item {
        display: flex;
        justify-content: space-between;
        gap: 20px;
        padding: 12px 0;
        border-bottom: 1px dashed #e5e7eb;
    }

    .meta-label {
        font-weight: 600;
        color: #17324d;
    }

    .meta-value {
        color: #6b7280;
        text-align: right;
    }

    .product-extra-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 24px;
        margin-top: 36px;
    }

    .extra-card {
        padding: 24px;
    }

    .extra-card h3 {
        margin: 0 0 14px;
        color: #17324d;
        font-size: 22px;
    }

    .extra-content {
        color: #6b7280;
        line-height: 1.8;
        font-size: 15px;
    }

    .related-products-section {
        padding: 0 0 70px;
        background: #f8fafc;
    }

    .section-heading {
        margin-bottom: 26px;
    }

    .section-heading h2 {
        margin: 0 0 8px;
        font-size: 30px;
        color: #17324d;
    }

    .section-heading p {
        margin: 0;
        color: #6b7280;
    }

    .related-products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 24px;
    }

    .related-card {
        overflow: hidden;
    }

    .related-card__image-wrap {
        display: block;
        background: #fff;
        text-align: center;
    }

    .related-card__image-wrap img {
        width: 100%;
        height: 220px;
        object-fit: contain;
        padding: 18px;
        background: #fff;
    }

    .related-card__body {
        padding: 20px;
    }

    .related-card__body h3 {
        margin: 0 0 10px;
        font-size: 20px;
        line-height: 1.35;
    }

    .related-card__body h3 a {
        color: #17324d;
        text-decoration: none;
    }

    .related-card__body h3 a:hover {
        color: #ff7a00;
    }

    .related-card__body p {
        margin: 0 0 16px;
        color: #6b7280;
        line-height: 1.7;
        font-size: 14px;
    }

    @media (max-width: 991px) {
        .product-details-grid {
            grid-template-columns: 1fr;
        }

        .product-main-image {
            min-height: 360px;
        }

        .product-main-image img {
            max-height: 360px;
        }

        .product-info-card h1 {
            font-size: 32px;
        }
    }

    @media (max-width: 767px) {
        .product-details-section {
            padding: 40px 0 50px;
        }

        .product-gallery-card,
        .product-info-card,
        .extra-card {
            padding: 18px;
        }

        .product-info-card h1 {
            font-size: 28px;
        }

        .product-actions {
            flex-direction: column;
        }

        .btn {
            width: 100%;
        }

        .meta-item {
            flex-direction: column;
            gap: 6px;
        }

        .meta-value {
            text-align: left;
        }
    }
</style>
@endsection