<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- SEO Meta --}}
    <title>@yield('title', 'Arjel Products — Clean, Dermatologist-Tested Skincare for Nepalese Skin')</title>
    <meta name="description" content="@yield('meta_description', 'Shop dermatologist-tested skincare products formulated for Nepalese skin. Clean ingredients, effective results. Free shipping over NPR 2,000.')">
    <meta name="keywords" content="skincare Nepal, dermatologist tested, clean beauty, Arjel Products, Nepalese skincare">
    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Open Graph --}}
    <meta property="og:site_name" content="Arjel Products">
    <meta property="og:title" content="@yield('og_title', 'Arjel Products — Premium Skincare')">
    <meta property="og:description" content="@yield('og_description', 'Clean, dermatologist-tested skincare formulated for Nepalese skin.')">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="@yield('og_image', asset('images/og-default.jpg'))">

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    {{-- Styles --}}
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @yield('styles')

    {{-- Structured Data --}}
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Organization",
        "name": "Arjel Products",
        "url": "{{ url('/') }}",
        "logo": "{{ asset('images/logo.png') }}",
        "description": "Clean, dermatologist-tested skincare formulated for Nepalese skin.",
        "address": {
            "@type": "PostalAddress",
            "addressLocality": "Kathmandu",
            "addressCountry": "NP"
        },
        "sameAs": []
    }
    </script>
    @yield('structured_data')

    @livewireStyles
</head>
<body>
    {{-- Navigation --}}
    <nav class="nav" id="main-nav">
        <div class="container nav__inner">
            <a href="{{ route('home') }}" class="nav__logo">
                Arjel<span>.</span>
            </a>

            <button class="nav__hamburger" id="nav-hamburger" aria-label="Toggle menu">
                <span></span>
                <span></span>
                <span></span>
            </button>

            <ul class="nav__links" id="nav-links">
                <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
                <li><a href="{{ route('products.index') }}" class="{{ request()->routeIs('products.*') ? 'active' : '' }}">Shop</a></li>
                <li><a href="{{ route('articles.index') }}" class="{{ request()->routeIs('articles.*') ? 'active' : '' }}">Learn</a></li>
                <li><a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About</a></li>
                <li><a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a></li>
            </ul>

            <div class="nav__actions">
                @livewire('cart-icon')
            </div>
        </div>
    </nav>

    {{-- Flash Messages --}}
    @if(session('success') || session('error') || session('warning') || session('info'))
    <div class="toast-container" id="toast-container">
        @if(session('success'))
        <div class="toast toast--success">
            <svg width="20" height="20" viewBox="0 0 20 20" fill="none"><circle cx="10" cy="10" r="10" fill="#4ECDC4"/><path d="M6 10l3 3 5-5" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            {{ session('success') }}
        </div>
        @endif
        @if(session('error'))
        <div class="toast toast--error">
            <svg width="20" height="20" viewBox="0 0 20 20" fill="none"><circle cx="10" cy="10" r="10" fill="#F43F5E"/><path d="M7 7l6 6M13 7l-6 6" stroke="#fff" stroke-width="2" stroke-linecap="round"/></svg>
            {{ session('error') }}
        </div>
        @endif
        @if(session('warning'))
        <div class="toast toast--warning">{{ session('warning') }}</div>
        @endif
        @if(session('info'))
        <div class="toast toast--info">{{ session('info') }}</div>
        @endif
    </div>
    @endif

    {{-- Main Content --}}
    <main id="main-content">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="footer">
        <div class="container">
            <div class="footer__grid">
                <div>
                    <div class="footer__brand-name">Arjel<span>.</span></div>
                    <p class="footer__desc">
                        Clean, dermatologist-tested skincare formulated specifically for Nepalese skin. Effective ingredients, transparent formulations.
                    </p>
                </div>
                <div>
                    <h4 class="footer__heading">Shop</h4>
                    <ul class="footer__links">
                        <li><a href="{{ route('products.index') }}">All Products</a></li>
                        <li><a href="{{ route('articles.index') }}">Learn</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="footer__heading">Company</h4>
                    <ul class="footer__links">
                        <li><a href="{{ route('about') }}">About Us</a></li>
                        <li><a href="{{ route('contact') }}">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="footer__heading">Policies</h4>
                    <ul class="footer__links">
                        <li><a href="{{ route('shipping-policy') }}">Shipping Policy</a></li>
                        <li><a href="{{ route('privacy-policy') }}">Privacy Policy</a></li>
                        <li><a href="{{ route('terms') }}">Terms of Service</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer__bottom">
                <span>&copy; {{ date('Y') }} Arjel Products. All rights reserved.</span>
                <div class="footer__payment-methods">
                    <span>eSewa</span>
                    <span>Khalti</span>
                    <span>COD</span>
                </div>
            </div>
        </div>
    </footer>

    @livewireScripts

    <script>
        // Mobile nav toggle
        document.getElementById('nav-hamburger')?.addEventListener('click', function() {
            document.getElementById('nav-links')?.classList.toggle('open');
        });

        // Sticky nav shadow
        window.addEventListener('scroll', function() {
            const nav = document.getElementById('main-nav');
            if (window.scrollY > 10) {
                nav?.classList.add('scrolled');
            } else {
                nav?.classList.remove('scrolled');
            }
        });

        // Auto-hide toasts
        setTimeout(() => {
            const toasts = document.getElementById('toast-container');
            if (toasts) {
                toasts.style.transition = 'opacity 0.5s ease';
                toasts.style.opacity = '0';
                setTimeout(() => toasts.remove(), 500);
            }
        }, 4000);

        // Livewire toast notifications
        document.addEventListener('livewire:init', () => {
            Livewire.on('notify', (data) => {
                const params = Array.isArray(data) ? data[0] : data;
                let container = document.getElementById('toast-container');
                if (!container) {
                    container = document.createElement('div');
                    container.className = 'toast-container';
                    container.id = 'toast-container';
                    document.body.appendChild(container);
                }
                const toast = document.createElement('div');
                toast.className = `toast toast--${params.type || 'info'}`;
                toast.textContent = params.message || '';
                container.appendChild(toast);
                setTimeout(() => {
                    toast.style.transition = 'opacity 0.4s ease';
                    toast.style.opacity = '0';
                    setTimeout(() => toast.remove(), 400);
                }, 3500);
            });
        });
    </script>
    @yield('scripts')
</body>
</html>
