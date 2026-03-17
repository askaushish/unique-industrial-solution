@extends('frontend.layouts.app')

@section('title', 'Unique Industrial Solution | Industrial Packaging & ESD Products')

@section('content')
<section class="hero-section">
    <div class="container">
        <div class="hero-grid">
            <div class="hero-content">
                <span class="hero-badge">Trusted Industrial Packaging & ESD Supplier</span>
                <h1>
                    Reliable Packaging, ESD Protection & Industrial Supply Solutions
                </h1>
                <p>
                    Unique Industrial Solution delivers dependable ESD products, packaging materials,
                    and industrial supply solutions for electronics, logistics, warehousing, and manufacturing businesses.
                </p>

                <div class="hero-actions">
                    <a href="{{ route('products') }}" class="btn btn-primary">Explore Products</a>
                    <a href="{{ route('contact') }}" class="btn btn-outline-light">Request Quote</a>
                </div>

                <div class="hero-highlights">
                    <div class="highlight-item">
                        <strong>Quality Products</strong>
                        <span>Reliable industrial-grade materials</span>
                    </div>
                    <div class="highlight-item">
                        <strong>Fast Supply</strong>
                        <span>Quick response and delivery support</span>
                    </div>
                    <div class="highlight-item">
                        <strong>B2B Focus</strong>
                        <span>Tailored for industrial buyers</span>
                    </div>
                </div>
            </div>

            <div class="hero-card">
                <div class="hero-card-inner">
                    <img src="{{ asset('frontend/images/hero-industrial.png') }}"
                        alt="Unique Industrial Solution"
                        onerror="this.onerror=null;this.src='{{ asset('frontend/images/product-placeholder.jpg') }}';">
                </div>
            </div>
        </div>
    </div>
</section>

<section class="category-section">
    <div class="container">
        <div class="section-heading">
            <span class="section-tag">Our Range</span>
            <h2>Product Categories</h2>
            <p>Comprehensive industrial and ESD-safe products for modern business operations.</p>
        </div>

        <div class="category-grid">
            @forelse($globalCategories as $category)
            <a href="{{ route('categories.show', $category->slug) }}" class="category-card">
                <div class="category-icon">📦</div>
                <h3>{{ $category->name }}</h3>
                <p>
                    {{ \Illuminate\Support\Str::limit($category->description ?? 'Explore products in this category.', 90) }}
                </p>
            </a>
            @empty
            <div class="category-card">
                <h3>No Categories Found</h3>
                <p>Please add categories from the admin panel.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

<section class="about-section">
    <div class="container">
        <div class="about-grid">
            <div class="about-image">
                <img src="{{ asset('frontend/images/about-industrial.jpg') }}"
                    alt="About Unique Industrial Solution"
                    onerror="this.onerror=null;this.src='{{ asset('frontend/images/product-placeholder.jpg') }}';">
            </div>

            <div class="about-content">
                <span class="section-tag">About Us</span>
                <h2>Your Trusted Partner for Industrial Packaging & ESD Solutions</h2>
                <p>
                    Unique Industrial Solution is committed to supplying dependable industrial and ESD-safe
                    products that support efficient and secure business operations.
                </p>
                <p>
                    We serve companies that need quality, consistency, and responsive support for packaging,
                    electronics safety, and industrial workplace requirements.
                </p>

                <div class="about-points">
                    <div class="about-point">✔ Quality-focused product range</div>
                    <div class="about-point">✔ Ideal for electronics and manufacturing industries</div>
                    <div class="about-point">✔ Competitive pricing for bulk requirements</div>
                    <div class="about-point">✔ Professional support for B2B inquiries</div>
                </div>

                <a href="{{ route('contact') }}" class="btn btn-primary">Talk to Our Team</a>
            </div>
        </div>
    </div>
</section>

<section class="why-section">
    <div class="container">
        <div class="section-heading center">
            <span class="section-tag">Why Choose Us</span>
            <h2>Built for Professional Buyers</h2>
            <p>We focus on practical solutions, dependable quality, and long-term business relationships.</p>
        </div>

        <div class="why-grid">
            <div class="why-card">
                <div class="why-number">01</div>
                <h3>Reliable Product Quality</h3>
                <p>We provide industrial products that meet practical business and production needs.</p>
            </div>

            <div class="why-card">
                <div class="why-number">02</div>
                <h3>Responsive Service</h3>
                <p>Fast communication and support for inquiries, quotations, and product requirements.</p>
            </div>

            <div class="why-card">
                <div class="why-number">03</div>
                <h3>Business-Focused Supply</h3>
                <p>Suitable for factories, warehouses, electronics units, and industrial operations.</p>
            </div>

            <div class="why-card">
                <div class="why-number">04</div>
                <h3>Wide Product Range</h3>
                <p>From ESD safety items to packaging and industrial supply materials in one place.</p>
            </div>
        </div>
    </div>
</section>

<section class="industries-section">
    <div class="container">
        <div class="section-heading">
            <span class="section-tag">Industries We Serve</span>
            <h2>Serving Diverse Industrial Sectors</h2>
            <p>Our products are suitable for a broad range of modern industrial applications.</p>
        </div>

        <div class="industries-grid">
            <div class="industry-card">Electronics Manufacturing</div>
            <div class="industry-card">Warehousing & Logistics</div>
            <div class="industry-card">Automotive Components</div>
            <div class="industry-card">Industrial Packaging</div>
            <div class="industry-card">E-commerce Fulfillment</div>
            <div class="industry-card">General Manufacturing</div>
        </div>
    </div>
</section>

<section class="cta-section">
    <div class="container">
        <div class="cta-box">
            <div>
                <span class="section-tag light">Let’s Work Together</span>
                <h2>Need the Right Industrial Products for Your Business?</h2>
                <p>
                    Connect with Unique Industrial Solution for product inquiries, bulk requirements,
                    and tailored supply support.
                </p>
            </div>

            <div class="cta-actions">
                <a href="{{ route('products') }}" class="btn btn-light">View Products</a>
                <a href="{{ route('contact') }}" class="btn btn-dark-outline">Get a Quote</a>
            </div>
        </div>
    </div>
</section>

<style>
    .hero-section {
        padding: 90px 0;
        background: linear-gradient(135deg, rgba(15, 35, 58, 0.96), rgba(28, 63, 104, 0.92)),
        url('{{ asset(' frontend/images/hero-bg.jpg') }}') center/cover no-repeat;
        color: #fff;
        overflow: hidden;
    }

    .hero-grid {
        display: grid;
        grid-template-columns: 1.2fr 0.8fr;
        gap: 40px;
        align-items: center;
    }

    .hero-badge,
    .section-tag {
        display: inline-block;
        padding: 8px 14px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.12);
        color: #fff;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: .6px;
        text-transform: uppercase;
        margin-bottom: 18px;
    }

    .section-tag {
        background: #eef4fb;
        color: #1d436d;
    }

    .section-tag.light {
        background: rgba(255, 255, 255, 0.12);
        color: #fff;
    }

    .hero-content h1 {
        font-size: 52px;
        line-height: 1.12;
        margin: 0 0 18px;
        font-weight: 800;
    }

    .hero-content p {
        font-size: 17px;
        line-height: 1.8;
        color: rgba(255, 255, 255, 0.88);
        max-width: 760px;
        margin-bottom: 28px;
    }

    .hero-actions {
        display: flex;
        gap: 14px;
        flex-wrap: wrap;
        margin-bottom: 34px;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 13px 22px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
        transition: .25s ease;
        border: 1px solid transparent;
    }

    .btn-primary {
        background: #ff7a00;
        color: #fff;
        border-color: #ff7a00;
    }

    .btn-primary:hover {
        background: #e56c00;
        border-color: #e56c00;
        color: #fff;
    }

    .btn-outline-light {
        background: transparent;
        color: #fff;
        border-color: rgba(255, 255, 255, 0.3);
    }

    .btn-outline-light:hover {
        background: rgba(255, 255, 255, 0.08);
        color: #fff;
    }

    .btn-light {
        background: #fff;
        color: #17324d;
        border-color: #fff;
    }

    .btn-light:hover {
        color: #17324d;
        background: #f2f2f2;
    }

    .btn-dark-outline {
        background: transparent;
        color: #fff;
        border-color: rgba(255, 255, 255, 0.35);
    }

    .btn-dark-outline:hover {
        background: rgba(255, 255, 255, 0.08);
        color: #fff;
    }

    .hero-highlights {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 18px;
    }

    .highlight-item {
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 16px;
        padding: 18px;
    }

    .highlight-item strong {
        display: block;
        font-size: 16px;
        margin-bottom: 6px;
    }

    .highlight-item span {
        color: rgba(255, 255, 255, 0.78);
        font-size: 14px;
        line-height: 1.6;
    }

    .hero-card-inner {
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 24px;
        padding: 26px;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.18);
    }

    .hero-card-inner img {
        width: 100%;
        max-height: 480px;
        object-fit: contain;
        display: block;
    }

    .category-section,
    .about-section,
    .why-section,
    .industries-section {
        padding: 80px 0;
        background: #f8fafc;
    }

    .about-section {
        background: #fff;
    }

    .section-heading {
        margin-bottom: 34px;
    }

    .section-heading.center {
        text-align: center;
    }

    .section-heading h2 {
        margin: 0 0 10px;
        font-size: 38px;
        color: #17324d;
    }

    .section-heading p {
        margin: 0;
        color: #6b7280;
        line-height: 1.8;
        max-width: 760px;
    }

    .category-grid,
    .why-grid,
    .industries-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 24px;
    }

    .category-card,
    .why-card,
    .industry-card {
        background: #fff;
        border-radius: 18px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
        text-decoration: none;
        transition: .25s ease;
    }

    .category-card:hover,
    .why-card:hover,
    .industry-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 18px 40px rgba(15, 23, 42, 0.1);
    }

    .category-icon {
        font-size: 34px;
        margin-bottom: 14px;
    }

    .category-card h3,
    .why-card h3 {
        margin: 0 0 10px;
        color: #17324d;
        font-size: 22px;
    }

    .category-card p,
    .why-card p {
        margin: 0;
        color: #6b7280;
        line-height: 1.8;
        font-size: 15px;
    }

    .about-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 40px;
        align-items: center;
    }

    .about-image img {
        width: 100%;
        border-radius: 22px;
        box-shadow: 0 16px 40px rgba(15, 23, 42, 0.1);
        display: block;
    }

    .about-content h2 {
        margin: 0 0 16px;
        color: #17324d;
        font-size: 38px;
        line-height: 1.25;
    }

    .about-content p {
        color: #6b7280;
        line-height: 1.9;
        margin-bottom: 14px;
    }

    .about-points {
        margin: 24px 0 28px;
        display: grid;
        gap: 12px;
    }

    .about-point {
        color: #17324d;
        font-weight: 600;
    }

    .why-number {
        font-size: 34px;
        font-weight: 800;
        color: #dbe7f5;
        margin-bottom: 14px;
    }

    .industry-card {
        text-align: center;
        font-size: 18px;
        font-weight: 700;
        color: #17324d;
    }

    .cta-section {
        padding: 0 0 80px;
        background: #f8fafc;
    }

    .cta-box {
        background: linear-gradient(135deg, #163454, #23507f);
        border-radius: 24px;
        padding: 42px;
        color: #fff;
        display: flex;
        justify-content: space-between;
        gap: 24px;
        align-items: center;
        box-shadow: 0 20px 50px rgba(18, 52, 84, 0.18);
    }

    .cta-box h2 {
        margin: 0 0 10px;
        font-size: 34px;
    }

    .cta-box p {
        margin: 0;
        color: rgba(255, 255, 255, 0.86);
        line-height: 1.8;
        max-width: 700px;
    }

    .cta-actions {
        display: flex;
        gap: 14px;
        flex-wrap: wrap;
    }

    @media (max-width: 991px) {

        .hero-grid,
        .about-grid,
        .cta-box {
            grid-template-columns: 1fr;
            display: grid;
        }

        .hero-content h1 {
            font-size: 40px;
        }

        .section-heading h2,
        .about-content h2,
        .cta-box h2 {
            font-size: 30px;
        }

        .hero-highlights {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 767px) {

        .hero-section,
        .category-section,
        .about-section,
        .why-section,
        .industries-section {
            padding: 55px 0;
        }

        .hero-content h1 {
            font-size: 32px;
        }

        .section-heading h2,
        .about-content h2,
        .cta-box h2 {
            font-size: 26px;
        }

        .cta-box {
            padding: 28px;
        }

        .hero-actions,
        .cta-actions {
            flex-direction: column;
        }

        .btn {
            width: 100%;
        }
    }
</style>
@endsection