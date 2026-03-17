<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Unique Industrial Solution')</title>
    <link rel="stylesheet" href="{{ asset('frontend/css/style.css') }}">
</head>

<body>
    @php
    $globalCategories = $globalCategories ?? collect();
    @endphp
    <header class="site-header">
        <div class="container header-wrapper">
            <a href="{{ route('home') }}" class="logo">
                <img src="{{ asset('frontend/images/logo.png') }}" alt="Unique Industrial Solution">
                <span>Unique Industrial Solution</span>
            </a>

            <button class="menu-toggle" id="menuToggle" aria-label="Toggle navigation">
                <span></span>
                <span></span>
                <span></span>
            </button>

            <nav class="main-nav" id="mainNav">
                <a href="{{ route('home') }}">Home</a>

                <div class="nav-dropdown">
                    <button type="button" class="dropdown-toggle" id="productDropdownToggle">
                        Products
                        <span class="dropdown-arrow">▾</span>
                    </button>

                    <div class="dropdown-menu">
                        <a href="{{ route('products') }}">All Products</a>

                        @forelse(($globalCategories ?? collect()) as $category)
                        <a href="{{ route('categories.show', $category->slug) }}">
                            {{ $category->name }}
                        </a>
                        @empty
                        <a href="{{ route('products') }}">No Categories Found</a>
                        @endforelse
                    </div>
                </div>

                <a href="{{ route('about') }}">About</a>
                <a href="{{ route('contact') }}">Contact</a>

                <a href="{{ route('contact') }}" class="quote-btn mobile-quote-btn">
                    Request Quote
                </a>
            </nav>

            <div class="header-actions desktop-only">
                <a href="{{ route('contact') }}" class="quote-btn">
                    Request Quote
                </a>
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="site-footer">

        <div class="container footer-grid">

            <div class="footer-col">
                <h3>Unique Industrial Solution</h3>
                <p>
                    We supply high-quality ESD products, packaging materials,
                    and industrial solutions for manufacturing,
                    electronics, and logistics industries.
                </p>
            </div>

            <div class="footer-col">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('products') }}">Products</a></li>
                    <li><a href="{{ route('about') }}">About Us</a></li>
                    <li><a href="{{ route('contact') }}">Contact</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Products</h4>
                <ul>
                    <li><a href="{{ route('products') }}">ESD Gloves</a></li>
                    <li><a href="{{ route('products') }}">ESD Mats</a></li>
                    <li><a href="{{ route('products') }}">ESD Wrist Straps</a></li>
                    <li><a href="{{ route('products') }}">Packaging Materials</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Contact</h4>
                <p>Email: unique.industrial91@gmail.com</p>
                <p>Phone: +91 94679 72989</p>
                <p>India</p>
            </div>

        </div>

        <div class="footer-bottom">
            <p>© {{ date('Y') }} Unique Industrial Solution. All rights reserved.</p>
        </div>

    </footer>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const menuToggle = document.getElementById('menuToggle');
            const mainNav = document.getElementById('mainNav');
            const productDropdownToggle = document.getElementById('productDropdownToggle');

            if (menuToggle && mainNav) {
                menuToggle.addEventListener('click', function() {
                    mainNav.classList.toggle('active');
                });
            }

            if (productDropdownToggle) {
                productDropdownToggle.addEventListener('click', function() {
                    if (window.innerWidth <= 991) {
                        this.parentElement.classList.toggle('open');
                    }
                });
            }
        });
    </script>
</body>

</html>