@extends('frontend.layouts.app')

@section('title', 'Contact Us | Unique Industrial Solution')

@section('content')
@php
$requestedProduct = $requestedProduct ?? request('product');
@endphp
<section class="contact-hero">
    <div class="container">
        <div class="contact-hero__content">
            <span class="contact-hero__tag">Contact Us</span>
            <h1>Let’s Discuss Your Product & Supply Requirements</h1>
            <p>
                Get in touch with Unique Industrial Solution for product enquiries,
                bulk requirements, quotations, and business support.
            </p>
        </div>
    </div>
</section>

<section class="contact-page">
    <div class="container">
        <div class="contact-grid">
            <div class="contact-info-card">
                <span class="section-tag">Get in Touch</span>
                <h2>We’re Here to Help</h2>
                <p>
                    Whether you need ESD products, packaging materials, or industrial supply support,
                    our team is ready to assist you.
                </p>

                <div class="contact-info-list">
                    <div class="contact-info-item">
                        <div class="contact-icon">📧</div>
                        <div>
                            <h4>Email</h4>
                            <p>unique.industrial91@gmail.com</p>
                        </div>
                    </div>

                    <div class="contact-info-item">
                        <div class="contact-icon">📞</div>
                        <div>
                            <h4>Phone</h4>
                            <p>+91 94679 72989</p>
                        </div>
                    </div>

                    <div class="contact-info-item">
                        <div class="contact-icon">📍</div>
                        <div>
                            <h4>Location</h4>
                            <p>IMT Sector 1, Manesar, Haryana</p>
                        </div>
                    </div>

                    <div class="contact-info-item">
                        <div class="contact-icon">⏱</div>
                        <div>
                            <h4>Business Hours</h4>
                            <p>Monday - Saturday</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="contact-form-card">
                @if(session('success'))
                <div class="alert-success">
                    {{ session('success') }}
                </div>
                @endif

                @if($errors->any())
                <div class="alert-error">
                    <ul>
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <div class="form-heading">
                    <h2>Send an Enquiry</h2>
                    <p>Fill in the details below and our team will get back to you.</p>
                </div>

                <form action="{{ route('contact.store') }}" method="POST" class="enquiry-form">
                    @csrf

                    <div class="form-grid">
                        <div class="form-group">
                            <label for="name">Full Name *</label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}" required>
                        </div>

                        <div class="form-group">
                            <label for="company_name">Company Name</label>
                            <input type="text" id="company_name" name="company_name" value="{{ old('company_name') }}">
                        </div>

                        <div class="form-group">
                            <label for="email">Email Address *</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                        </div>

                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="text" id="phone" name="phone" value="{{ old('phone') }}">
                        </div>

                        <div class="form-group">
                            <label for="product_name">Product Name</label>
                            <input
                                type="text"
                                id="product_name"
                                name="product_name"
                                value="{{ old('product_name', $requestedProduct) }}">
                        </div>

                        <div class="form-group">
                            <label for="quantity">Required Quantity</label>
                            <input
                                type="text"
                                id="quantity"
                                name="quantity"
                                value="{{ old('quantity') }}"
                                placeholder="e.g. 500 units / 10 boxes / bulk">
                        </div>

                        <div class="form-group">
                            <label for="city">City / Location</label>
                            <input type="text" id="city" name="city" value="{{ old('city') }}">
                        </div>

                        <div class="form-group">
                            <label for="use_case">Application / Use Case</label>
                            <input
                                type="text"
                                id="use_case"
                                name="use_case"
                                value="{{ old('use_case') }}"
                                placeholder="e.g. electronics assembly / packaging">
                        </div>

                        <div class="form-group">
                            <label for="urgency">Requirement Timeline</label>
                            <select id="urgency" name="urgency">
                                <option value="">Select timeline</option>
                                <option value="immediate" {{ old('urgency') == 'immediate' ? 'selected' : '' }}>Immediate</option>
                                <option value="within 1 week" {{ old('urgency') == 'within 1 week' ? 'selected' : '' }}>Within 1 week</option>
                                <option value="within 1 month" {{ old('urgency') == 'within 1 month' ? 'selected' : '' }}>Within 1 month</option>
                                <option value="planning stage" {{ old('urgency') == 'planning stage' ? 'selected' : '' }}>Planning stage</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="subject">Subject</label>
                            <input
                                type="text"
                                id="subject"
                                name="subject"
                                value="{{ old('subject', !empty($requestedProduct) ? 'Enquiry for ' . $requestedProduct : '') }}">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="message">Message *</label>
                        <textarea
                            id="message"
                            name="message"
                            rows="6"
                            required>{{ old('message', !empty($requestedProduct) ? 'I would like to enquire about ' . $requestedProduct . '.' : '') }}</textarea>
                    </div>

                    <button type="submit" class="submit-btn">Submit Enquiry</button>
                </form>
            </div>
        </div>
    </div>
</section>

<style>
    .contact-hero {
        padding: 85px 0 75px;
        background: linear-gradient(135deg, rgba(15, 35, 58, 0.95), rgba(28, 63, 104, 0.92)),
        url('{{ asset(' frontend/images/hero-bg.jpg') }}') center/cover no-repeat;
        color: #fff;
    }

    .contact-hero__content {
        max-width: 760px;
    }

    .contact-hero__tag,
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

    .contact-hero__tag {
        background: rgba(255, 255, 255, 0.12);
        color: #fff;
    }

    .section-tag {
        background: #eef4fb;
        color: #1d436d;
    }

    .contact-hero h1 {
        margin: 0 0 16px;
        font-size: 46px;
        line-height: 1.15;
    }

    .contact-hero p {
        margin: 0;
        max-width: 700px;
        color: rgba(255, 255, 255, 0.88);
        font-size: 17px;
        line-height: 1.8;
    }

    .contact-page {
        padding: 70px 0;
        background: #f8fafc;
    }

    .contact-grid {
        display: grid;
        grid-template-columns: 0.95fr 1.05fr;
        gap: 30px;
        align-items: start;
    }

    .contact-info-card,
    .contact-form-card {
        background: #fff;
        border-radius: 20px;
        padding: 32px;
        box-shadow: 0 12px 32px rgba(15, 23, 42, 0.08);
    }

    .contact-info-card h2,
    .form-heading h2 {
        margin: 0 0 12px;
        color: #17324d;
        font-size: 32px;
    }

    .contact-info-card p,
    .form-heading p {
        color: #6b7280;
        line-height: 1.8;
        margin-bottom: 22px;
    }

    .contact-info-list {
        display: grid;
        gap: 18px;
        margin-top: 24px;
    }

    .contact-info-item {
        display: flex;
        gap: 14px;
        align-items: flex-start;
        padding: 16px 0;
        border-bottom: 1px solid #eef2f7;
    }

    .contact-icon {
        width: 48px;
        height: 48px;
        min-width: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f2f7fd;
        font-size: 22px;
    }

    .contact-info-item h4 {
        margin: 0 0 4px;
        color: #17324d;
        font-size: 17px;
    }

    .contact-info-item p {
        margin: 0;
        color: #6b7280;
    }

    .alert-success,
    .alert-error {
        border-radius: 12px;
        padding: 14px 16px;
        margin-bottom: 20px;
        font-size: 14px;
    }

    .alert-success {
        background: #ecfdf3;
        border: 1px solid #bbf7d0;
        color: #166534;
    }

    .alert-error {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #991b1b;
    }

    .alert-error ul {
        margin: 0;
        padding-left: 18px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 18px;
    }

    .form-group {
        margin-bottom: 18px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        color: #17324d;
        font-size: 14px;
        font-weight: 600;
    }

    .form-group input,
    .form-group textarea {
        width: 100%;
        border: 1px solid #dbe2ea;
        border-radius: 12px;
        padding: 14px 15px;
        font-size: 15px;
        color: #17324d;
        background: #fff;
        transition: .2s ease;
        outline: none;
    }

    .form-group input:focus,
    .form-group textarea:focus {
        border-color: #2c6cb0;
        box-shadow: 0 0 0 4px rgba(44, 108, 176, 0.08);
    }

    .submit-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 0;
        border-radius: 12px;
        padding: 14px 26px;
        background: #ff7a00;
        color: #fff;
        font-weight: 700;
        font-size: 15px;
        cursor: pointer;
        transition: .25s ease;
    }

    .submit-btn:hover {
        background: #e76e00;
    }

    @media (max-width: 991px) {
        .contact-grid {
            grid-template-columns: 1fr;
        }

        .contact-hero h1 {
            font-size: 38px;
        }
    }

    @media (max-width: 767px) {
        .contact-hero {
            padding: 60px 0;
        }

        .contact-hero h1 {
            font-size: 30px;
        }

        .contact-page {
            padding: 50px 0;
        }

        .contact-info-card,
        .contact-form-card {
            padding: 22px;
        }

        .form-grid {
            grid-template-columns: 1fr;
        }

        .contact-info-card h2,
        .form-heading h2 {
            font-size: 26px;
        }

        .submit-btn {
            width: 100%;
        }
    }
</style>
@endsection