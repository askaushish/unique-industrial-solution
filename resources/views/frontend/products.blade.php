@extends('frontend.layouts.app')

@section('title', 'Products | Unique Industrial Solution')

@section('content')
<section class="products-hero">
    <div class="container">
        <div class="products-hero__content">
            <span class="products-hero__tag">Our Product Range</span>
            <h1>ESD & Industrial Products</h1>
            <p>
                Explore our complete range of ESD-safe and industrial products for electronics,
                manufacturing, packaging, and material handling applications.
            </p>
        </div>
    </div>
</section>

<section class="products-page">
    <div class="container">
        <div class="products-page__top">
            <div>
                <h2>Our Products</h2>
                <p class="products-page__subtitle">
                    High-quality anti-static and industrial solutions for modern workplaces.
                </p>
            </div>

            <div class="products-count">
                {{ $products->count() }} {{ $products->count() === 1 ? 'Product' : 'Products' }}
            </div>
        </div>

        @if($products->count())
        <div class="products-grid">
            @foreach($products as $product)
            @php
            $shortDescription = \Illuminate\Support\Str::limit(strip_tags($product->description ?? 'Reliable industrial product for ESD protection, packaging, and handling applications.'), 140);
            @endphp

            <div class="product-card">
                <a href="{{ route('products.show', $product->slug ?? $product->id) }}" class="product-card__image-wrap">
                    <img
                        src="{{ $product->image_url }}"
                        alt="{{ $product->name }}"
                        class="product-card__image"
                        onerror="this.onerror=null;this.src='{{ asset('frontend/images/product-placeholder.jpg') }}';" />
                </a>

                <div class="product-card__body">
                    @if(!empty($product->category?->name))
                    <span class="product-card__category">{{ $product->category->name }}</span>
                    @elseif(!empty($product->category_name))
                    <span class="product-card__category">{{ $product->category_name }}</span>
                    @endif

                    <h3 class="product-card__title">
                        <a href="{{ route('products.show', $product->slug ?? $product->id) }}">
                            {{ $product->name }}
                        </a>
                    </h3>

                    <p class="product-card__desc">
                        {{ $shortDescription }}
                    </p>

                    <div class="product-card__footer">
                        <a href="{{ route('products.show', $product->slug ?? $product->id) }}" class="btn btn-primary">
                            View Details
                        </a>

                        <a href="{{ route('contact', ['product' => $product->name]) }}" class="btn btn-outline">
                            Request Quote
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        @if(method_exists($products, 'links'))
        <div class="pagination-wrap">
            {{ $products->links() }}
        </div>
        @endif
        @else
        <div class="empty-products">
            <div class="empty-products__icon">📦</div>
            <h3>No products available right now</h3>
            <p>
                We are updating our product catalog. Please check again soon or contact us
                for product inquiries.
            </p>
            <a href="{{ route('contact') }}" class="btn btn-primary">Contact Us</a>
        </div>
        @endif
    </div>
</section>

<style>
    .products-hero {
        position: relative;
        padding: 90px 0 80px;
        background: linear-gradient(rgba(12, 33, 59, 0.88), rgba(12, 33, 59, 0.88)),
        url('{{ asset(' frontend/images/products-banner.jpg') }}') center/cover no-repeat;
        color: #fff;
    }

    .products-hero__content {
        max-width: 760px;
    }

    .products-hero__tag {
        display: inline-block;
        margin-bottom: 14px;
        padding: 8px 14px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.12);
        font-size: 13px;
        font-weight: 600;
        letter-spacing: 0.4px;
        text-transform: uppercase;
    }

    .products-hero h1 {
        margin: 0 0 16px;
        font-size: 46px;
        line-height: 1.15;
        font-weight: 700;
    }

    .products-hero p {
        margin: 0;
        max-width: 680px;
        color: rgba(255, 255, 255, 0.9);
        font-size: 17px;
        line-height: 1.7;
    }

    .products-page {
        padding: 70px 0;
        background: #f5f7fb;
    }

    .products-page__top {
        display: flex;
        align-items: end;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 30px;
        flex-wrap: wrap;
    }

    .products-page__top h2 {
        margin: 0 0 8px;
        font-size: 34px;
        color: #17324d;
    }

    .products-page__subtitle {
        margin: 0;
        color: #6b7280;
        font-size: 15px;
    }

    .products-count {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        color: #17324d;
        padding: 12px 18px;
        border-radius: 10px;
        font-weight: 600;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
    }

    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 28px;
    }

    .product-card {
        background: #fff;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .product-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 18px 40px rgba(15, 23, 42, 0.14);
    }

    .product-card__image-wrap {
        display: block;
        background: #fff;
        overflow: hidden;
    }

    .product-card__image {
        width: 100%;
        height: 260px;
        object-fit: contain;
        background: #fff;
        padding: 18px;
        transition: transform 0.35s ease;
    }

    .product-card:hover .product-card__image {
        transform: scale(1.04);
    }

    .product-card__body {
        padding: 22px 22px 24px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    .product-card__category {
        display: inline-block;
        margin-bottom: 10px;
        color: #ff7a00;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.5px;
        text-transform: uppercase;
    }

    .product-card__title {
        margin: 0 0 12px;
        font-size: 22px;
        line-height: 1.35;
    }

    .product-card__title a {
        color: #17324d;
        text-decoration: none;
    }

    .product-card__title a:hover {
        color: #ff7a00;
    }

    .product-card__desc {
        margin: 0 0 22px;
        color: #6b7280;
        font-size: 15px;
        line-height: 1.7;
        flex: 1;
    }

    .product-card__footer {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 11px 18px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.25s ease;
    }

    .btn-primary {
        background: #ff7a00;
        color: #fff;
        border: 1px solid #ff7a00;
    }

    .btn-primary:hover {
        background: #e76f00;
        border-color: #e76f00;
        color: #fff;
    }

    .btn-outline {
        background: transparent;
        color: #17324d;
        border: 1px solid #d1d5db;
    }

    .btn-outline:hover {
        border-color: #17324d;
        color: #17324d;
        background: #f9fafb;
    }

    .empty-products {
        background: #fff;
        border-radius: 18px;
        padding: 60px 30px;
        text-align: center;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
    }

    .empty-products__icon {
        font-size: 46px;
        margin-bottom: 14px;
    }

    .empty-products h3 {
        margin: 0 0 10px;
        font-size: 28px;
        color: #17324d;
    }

    .empty-products p {
        max-width: 600px;
        margin: 0 auto 24px;
        color: #6b7280;
        line-height: 1.7;
    }

    .pagination-wrap {
        margin-top: 40px;
        display: flex;
        justify-content: center;
    }

    @media (max-width: 991px) {
        .products-hero {
            padding: 70px 0;
        }

        .products-hero h1 {
            font-size: 38px;
        }

        .product-card__image {
            height: 230px;
        }
    }

    @media (max-width: 767px) {
        .products-hero {
            padding: 60px 0;
        }

        .products-hero h1 {
            font-size: 30px;
        }

        .products-page {
            padding: 50px 0;
        }

        .products-page__top h2 {
            font-size: 28px;
        }

        .product-card__footer {
            flex-direction: column;
        }

        .btn {
            width: 100%;
        }
    }
</style>
@endsection