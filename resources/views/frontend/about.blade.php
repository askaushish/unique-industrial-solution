@extends('frontend.layouts.app')

@section('title', 'About Us | Unique Industrial Solution')

@section('content')
<section class="about-hero">
    <div class="container">
        <div class="about-hero__content">
            <span class="about-hero__tag">About Us</span>
            <h1>Your Trusted Partner in Industrial Packaging & ESD Solutions</h1>
            <p>
                Unique Industrial Solution is committed to delivering dependable industrial products,
                ESD protection items, and packaging solutions that support efficient, safe, and
                professional business operations.
            </p>
        </div>
    </div>
</section>

<section class="company-intro-section">
    <div class="container">
        <div class="company-intro-grid">
            <div class="company-intro-image">
                <img
                    src="{{ asset('frontend/images/about-industrial.jpg') }}"
                    alt="About Unique Industrial Solution"
                    onerror="this.onerror=null;this.src='{{ asset('frontend/images/product-placeholder.jpg') }}';">
            </div>

            <div class="company-intro-content">
                <span class="section-tag">Who We Are</span>
                <h2>Professional Supply Solutions for Modern Industries</h2>
                <p>
                    Unique Industrial Solution serves businesses looking for quality,
                    consistency, and responsive support in industrial supply and packaging.
                    We focus on delivering practical products that meet the daily operational
                    requirements of manufacturers, warehouses, electronics units, and industrial buyers.
                </p>
                <p>
                    With a customer-focused approach, we aim to provide reliable products,
                    smooth communication, and dependable supply support for every enquiry and order.
                </p>

                <div class="company-points">
                    <div class="company-point">✔ Reliable industrial and ESD-safe product range</div>
                    <div class="company-point">✔ Responsive support for B2B enquiries</div>
                    <div class="company-point">✔ Suitable for bulk and recurring requirements</div>
                    <div class="company-point">✔ Focused on quality, trust, and long-term relationships</div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="mission-vision-section">
    <div class="container">
        <div class="section-heading center">
            <span class="section-tag">Our Foundation</span>
            <h2>What Drives Us</h2>
            <p>
                We believe strong industrial supply partnerships are built on trust, quality,
                and a practical understanding of customer needs.
            </p>
        </div>

        <div class="mission-vision-grid">
            <div class="mv-card">
                <div class="mv-icon">🎯</div>
                <h3>Our Mission</h3>
                <p>
                    To provide dependable industrial packaging, ESD products, and business supply
                    solutions that help customers maintain safe, efficient, and productive operations.
                </p>
            </div>

            <div class="mv-card">
                <div class="mv-icon">🚀</div>
                <h3>Our Vision</h3>
                <p>
                    To become a trusted and preferred industrial supply partner known for
                    product reliability, professional service, and long-term customer value.
                </p>
            </div>

            <div class="mv-card">
                <div class="mv-icon">🤝</div>
                <h3>Our Values</h3>
                <p>
                    We work with integrity, responsiveness, quality focus, and a commitment
                    to building strong business relationships through dependable service.
                </p>
            </div>
        </div>
    </div>
</section>

<section class="why-us-section">
    <div class="container">
        <div class="why-us-grid">
            <div class="why-us-content">
                <span class="section-tag">Why Choose Us</span>
                <h2>Built for Businesses That Need Dependability</h2>
                <p>
                    We understand that industrial buyers value consistency, response time,
                    and practical product performance. That is why we focus on offering
                    a reliable range of products and a straightforward enquiry experience.
                </p>

                <div class="why-us-list">
                    <div class="why-us-item">
                        <strong>Quality-Focused Supply</strong>
                        <span>Products selected for industrial and business use.</span>
                    </div>

                    <div class="why-us-item">
                        <strong>Customer-Oriented Service</strong>
                        <span>Prompt support for quotes, product selection, and enquiries.</span>
                    </div>

                    <div class="why-us-item">
                        <strong>Industry Suitability</strong>
                        <span>Relevant for electronics, manufacturing, warehousing, and logistics.</span>
                    </div>

                    <div class="why-us-item">
                        <strong>Long-Term Business Support</strong>
                        <span>We aim to become a dependable partner for recurring requirements.</span>
                    </div>
                </div>
            </div>

            <div class="why-us-stats">
                <div class="stat-card">
                    <h3>Quality</h3>
                    <p>Industrial products aligned with professional operational needs.</p>
                </div>

                <div class="stat-card">
                    <h3>Support</h3>
                    <p>Clear communication and responsive assistance for customer enquiries.</p>
                </div>

                <div class="stat-card">
                    <h3>Supply</h3>
                    <p>Suitable for regular procurement and bulk business requirements.</p>
                </div>

                <div class="stat-card">
                    <h3>Trust</h3>
                    <p>Focused on building strong, reliable, long-term client relationships.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="industries-support-section">
    <div class="container">
        <div class="section-heading">
            <span class="section-tag">Industries We Support</span>
            <h2>Serving a Wide Range of Industrial Sectors</h2>
            <p>
                Our products are suitable for businesses operating in fast-moving,
                quality-conscious, and process-driven industries.
            </p>
        </div>

        <div class="industries-support-grid">
            <div class="industry-support-card">Electronics Manufacturing</div>
            <div class="industry-support-card">Industrial Packaging</div>
            <div class="industry-support-card">Warehousing & Logistics</div>
            <div class="industry-support-card">Automotive Components</div>
            <div class="industry-support-card">General Manufacturing</div>
            <div class="industry-support-card">E-commerce Fulfillment</div>
        </div>
    </div>
</section>

<section class="about-cta-section">
    <div class="container">
        <div class="about-cta-box">
            <div class="about-cta-content">
                <span class="section-tag light">Connect With Us</span>
                <h2>Looking for a Reliable Industrial Supply Partner?</h2>
                <p>
                    Reach out to Unique Industrial Solution for product enquiries,
                    packaging requirements, and ESD-related supply support.
                </p>
            </div>

            <div class="about-cta-actions">
                <a href="{{ route('products') }}" class="btn btn-light">View Products</a>
                <a href="{{ route('contact') }}" class="btn btn-outline-light">Contact Us</a>
            </div>
        </div>
    </div>
</section>

<style>
    .about-hero {
        padding: 90px 0 80px;
        background: linear-gradient(135deg, rgba(15, 35, 58, 0.95), rgba(28, 63, 104, 0.92)),
        url('{{ asset(' frontend/images/hero-bg.jpg') }}') center/cover no-repeat;
        color: #fff;
    }

    .about-hero__content {
        max-width: 780px;
    }

    .about-hero__tag,
    .section-tag {
        display: inline-block;
        margin-bottom: 16px;
        padding: 8px 14px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: .5px;
        text-transform: uppercase;
    }

    .about-hero__tag {
        background: rgba(255, 255, 255, 0.12);
        color: #fff;
    }

    .section-tag {
        background: #eef4fb;
        color: #1d436d;
    }

    .section-tag.light {
        background: rgba(255, 255, 255, 0.12);
        color: #fff;
    }

    .about-hero h1 {
        margin: 0 0 16px;
        font-size: 48px;
        line-height: 1.15;
    }

    .about-hero p {
        margin: 0;
        max-width: 720px;
        color: rgba(255, 255, 255, 0.88);
        font-size: 17px;
        line-height: 1.8;
    }

    .company-intro-section,
    .mission-vision-section,
    .why-us-section,
    .industries-support-section {
        padding: 80px 0;
        background: #f8fafc;
    }

    .company-intro-section {
        background: #fff;
    }

    .company-intro-grid,
    .why-us-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 40px;
        align-items: center;
    }

    .company-intro-image img {
        width: 100%;
        border-radius: 22px;
        display: block;
        box-shadow: 0 16px 40px rgba(15, 23, 42, 0.1);
    }

    .company-intro-content h2,
    .why-us-content h2,
    .section-heading h2,
    .about-cta-box h2 {
        margin: 0 0 14px;
        font-size: 38px;
        line-height: 1.25;
    }

    .company-intro-content p,
    .why-us-content p,
    .section-heading p,
    .about-cta-box p {
        color: #6b7280;
        line-height: 1.9;
        margin-bottom: 14px;
    }

    .company-points,
    .why-us-list {
        margin-top: 24px;
        display: grid;
        gap: 12px;
    }

    .company-point {
        color: #17324d;
        font-weight: 600;
    }

    .section-heading {
        margin-bottom: 34px;
    }

    .section-heading.center {
        text-align: center;
    }

    .section-heading p {
        max-width: 760px;
        margin-left: auto;
        margin-right: auto;
    }

    .mission-vision-grid,
    .industries-support-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 24px;
    }

    .mv-card,
    .stat-card,
    .industry-support-card {
        background: #fff;
        border-radius: 18px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
        transition: .25s ease;
    }

    .mv-card:hover,
    .stat-card:hover,
    .industry-support-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 18px 40px rgba(15, 23, 42, 0.1);
    }

    .mv-icon {
        font-size: 34px;
        margin-bottom: 14px;
    }

    .mv-card h3,
    .stat-card h3 {
        margin: 0 0 10px;
        color: #17324d;
        font-size: 24px;
    }

    .mv-card p,
    .stat-card p {
        margin: 0;
        color: #6b7280;
        line-height: 1.8;
    }

    .why-us-item {
        background: #fff;
        border-radius: 16px;
        padding: 18px 20px;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
    }

    .why-us-item strong {
        display: block;
        color: #17324d;
        margin-bottom: 6px;
        font-size: 16px;
    }

    .why-us-item span {
        color: #6b7280;
        line-height: 1.7;
        font-size: 14px;
    }

    .why-us-stats {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .industry-support-card {
        text-align: center;
        font-size: 18px;
        font-weight: 700;
        color: #17324d;
    }

    .about-cta-section {
        padding: 0 0 80px;
        background: #f8fafc;
    }

    .about-cta-box {
        background: linear-gradient(135deg, #163454, #23507f);
        border-radius: 24px;
        padding: 42px;
        color: #fff;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 24px;
        box-shadow: 0 20px 50px rgba(18, 52, 84, 0.18);
    }

    .about-cta-box p {
        color: rgba(255, 255, 255, 0.86);
        margin-bottom: 0;
    }

    .about-cta-actions {
        display: flex;
        gap: 14px;
        flex-wrap: wrap;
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

    .btn-light {
        background: #fff;
        color: #17324d;
        border-color: #fff;
    }

    .btn-light:hover {
        background: #f2f2f2;
        color: #17324d;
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

    @media (max-width: 991px) {

        .company-intro-grid,
        .why-us-grid,
        .about-cta-box {
            grid-template-columns: 1fr;
            display: grid;
        }

        .about-hero h1 {
            font-size: 40px;
        }

        .company-intro-content h2,
        .why-us-content h2,
        .section-heading h2,
        .about-cta-box h2 {
            font-size: 30px;
        }
    }

    @media (max-width: 767px) {

        .about-hero,
        .company-intro-section,
        .mission-vision-section,
        .why-us-section,
        .industries-support-section {
            padding: 55px 0;
        }

        .about-hero h1 {
            font-size: 32px;
        }

        .company-intro-content h2,
        .why-us-content h2,
        .section-heading h2,
        .about-cta-box h2 {
            font-size: 26px;
        }

        .why-us-stats {
            grid-template-columns: 1fr;
        }

        .about-cta-box {
            padding: 28px;
        }

        .about-cta-actions {
            flex-direction: column;
        }

        .btn {
            width: 100%;
        }
    }
</style>
@endsection