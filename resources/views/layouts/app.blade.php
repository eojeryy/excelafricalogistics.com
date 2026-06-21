<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('assets/img/logo/excellogistics-logo1.png') }}">
    @include('partials.seo', [
        'title' => trim($__env->yieldContent('meta_title', $__env->yieldContent('title', 'Excel Logistics'))),
        'description' => trim($__env->yieldContent('meta_description', 'Excel Logistics handles local pickup and delivery requests with clear pricing, fast rider assignment, and reliable parcel delivery.')),
        'canonical' => trim($__env->yieldContent('meta_canonical', request()->routeIs('index') ? route('home') : url()->current())),
        'robots' => trim($__env->yieldContent('meta_robots', request()->routeIs('admin.*') || request()->routeIs('rider.*') ? 'noindex,nofollow' : (request()->routeIs('index') ? 'noindex,follow' : 'index,follow'))),
        'type' => trim($__env->yieldContent('meta_type', 'website')),
        'image' => trim($__env->yieldContent('meta_image', asset('assets/img/logo/excellogistics-logo1.png'))),
    ])
    @yield('structured_data')
    @yield('extra_head')
    <style>
        :root {
            --bg: #f4f7fb;
            --surface: #ffffff;
            --surface-soft: #f8fbff;
            --text: #12233f;
            --muted: #5c6e89;
            --primary: #0f62d6;
            --primary-dark: #0a49a0;
            --border: #d6e2f0;
            --ok-bg: #e8f8ef;
            --ok-text: #11603b;
            --err-bg: #ffeff1;
            --err-text: #9a1835;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            color: var(--text);
            background: radial-gradient(circle at top right, #dae9ff, var(--bg) 45%);
        }

        .container {
            width: min(1120px, 100% - 2rem);
            margin-inline: auto;
        }

        .topbar {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 20;
        }

        .topbar-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 0.9rem 0;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            text-decoration: none;
        }

        .brand img {
            display: block;
            height: 54px;
            width: auto;
        }

        .nav {
            display: flex;
            gap: 0.9rem;
            flex-wrap: wrap;
            align-items: center;
        }

        .nav a {
            text-decoration: none;
            color: var(--muted);
            font-weight: 600;
            padding: 0.35rem 0.55rem;
            border-radius: 8px;
        }

        .nav a.active,
        .nav a:hover {
            color: var(--primary);
            background: #eaf2ff;
        }

        .nav-inline-form {
            margin: 0;
        }

        .nav-logout {
            border: 1px solid var(--border);
            background: #fff;
            color: var(--muted);
            border-radius: 8px;
            padding: 0.35rem 0.55rem;
            font: inherit;
            font-weight: 600;
            cursor: pointer;
        }

        .nav-logout:hover {
            color: var(--primary);
            background: #eaf2ff;
        }

        main {
            padding: 2rem 0 3rem;
        }

        .page-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 1.25rem;
            box-shadow: 0 14px 34px rgba(15, 50, 120, 0.07);
        }

        h1, h2, h3 { margin-top: 0; }

        .muted { color: var(--muted); }

        .hero {
            background: linear-gradient(120deg, #0f62d6 0%, #0f88de 100%);
            color: #fff;
            border-radius: 18px;
            padding: clamp(1.25rem, 3vw, 2rem);
            margin-bottom: 1.2rem;
        }

        .hero p {
            margin-bottom: 0;
            opacity: 0.95;
            max-width: 65ch;
        }

        .hero-large {
            min-height: 500px;
            position: relative;
            overflow: hidden;
            padding: clamp(1.5rem, 4vw, 2.6rem);
        }

        .hero-large h1 {
            font-size: clamp(2rem, 4vw, 3.2rem);
            line-height: 1.08;
            margin-bottom: 0.8rem;
        }

        .hero-large-content {
            position: absolute;
            z-index: 3;
            left: 50%;
            transform: translateX(-50%);
            bottom: clamp(1.2rem, 3vw, 2rem);
            max-width: min(860px, calc(100% - 3rem));
            width: 100%;
            text-align: center;
        }

        .hero-large-content p {
            margin-inline: auto;
        }

        .hero-caption {
            position: absolute;
            inset: auto 0 0;
            opacity: 0;
            transition: opacity 0.7s ease;
        }

        .hero-caption.is-active { opacity: 1; }

        .hero-floating-cta {
            position: absolute;
            z-index: 4;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            padding: 0.95rem 1.35rem;
            border-radius: 999px;
            background: #ffffff;
            color: #0f62d6;
            font-weight: 800;
            text-decoration: none;
            box-shadow: 0 14px 26px rgba(0, 0, 0, 0.22);
            animation: pulseCta 1.9s ease-in-out infinite;
        }

        .hero-floating-cta:hover {
            background: #eef5ff;
            color: #0a49a0;
        }

        .hero-carousel {
            position: absolute;
            inset: 0;
            z-index: 1;
        }

        .hero-slide {
            position: absolute;
            inset: 0;
            opacity: 0;
            transition: opacity 0.8s ease;
        }

        .hero-slide.is-active { opacity: 1; }

        .hero-slide::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, rgba(8, 35, 86, 0.78) 0%, rgba(10, 67, 152, 0.45) 45%, rgba(11, 103, 187, 0.22) 100%);
            z-index: 2;
        }

        .hero-slide img {
            width: 100%;
            height: 100%;
            display: block;
            object-fit: cover;
            transform: scale(1.05);
        }

        .hero-controls {
            position: absolute;
            z-index: 5;
            right: 1.1rem;
            bottom: 1.1rem;
            display: flex;
            gap: 0.5rem;
        }

        .hero-control {
            width: 38px;
            height: 38px;
            border-radius: 999px;
            border: 1px solid rgba(255, 255, 255, 0.45);
            background: rgba(7, 39, 94, 0.48);
            color: #fff;
            font-size: 1.1rem;
            line-height: 1;
            cursor: pointer;
        }

        .hero-control:hover {
            background: rgba(7, 39, 94, 0.72);
        }

        @keyframes pulseCta {
            0%,
            100% { box-shadow: 0 14px 26px rgba(0, 0, 0, 0.22); }
            50% { box-shadow: 0 18px 32px rgba(0, 0, 0, 0.3); }
        }

        .grid {
            display: grid;
            gap: 1rem;
        }

        .grid-2 {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .grid-3 {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .blog-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 1rem;
        }

        .blog-card {
            border: 1px solid var(--border);
            border-radius: 14px;
            overflow: hidden;
            background: #fff;
        }

        .blog-card-image {
            width: 100%;
            height: 190px;
            object-fit: cover;
            display: block;
        }

        .blog-card-body {
            padding: 0.9rem;
        }

        .blog-card-title {
            margin: 0 0 0.5rem;
            font-size: 1.05rem;
            line-height: 1.35;
        }

        .rate {
            background: #eaf2ff;
            border: 1px solid #c7dcfb;
            color: #0f3f8e;
            border-radius: 10px;
            padding: 0.85rem 1rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .success,
        .errors {
            border-radius: 10px;
            padding: 0.8rem 1rem;
            margin-bottom: 1rem;
        }

        .success {
            background: var(--ok-bg);
            color: var(--ok-text);
            border: 1px solid #bbe7ce;
        }

        .errors {
            background: var(--err-bg);
            color: var(--err-text);
            border: 1px solid #f8c6d1;
        }

        label {
            display: block;
            font-weight: 700;
            margin-bottom: 0.35rem;
            font-size: 0.95rem;
        }

        input,
        textarea {
            width: 100%;
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 0.72rem;
            font: inherit;
            color: var(--text);
            background: #fff;
        }

        textarea { min-height: 110px; resize: vertical; }

        input:focus,
        textarea:focus {
            outline: 2px solid #b4d1ff;
            border-color: #94bbfa;
        }

        .btn {
            display: inline-block;
            border: 0;
            background: var(--primary);
            color: #fff;
            font-weight: 700;
            text-decoration: none;
            border-radius: 10px;
            padding: 0.85rem 1rem;
            cursor: pointer;
        }

        .btn:hover { background: var(--primary-dark); }

        .list {
            margin: 0;
            padding-left: 1rem;
            color: var(--muted);
        }

        footer {
            border-top: 0;
            padding: 2rem 0 1.2rem;
            color: rgba(255, 255, 255, 0.9);
            font-size: 0.95rem;
            background: linear-gradient(120deg, #0f62d6 0%, #0f88de 100%);
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 1.3fr 1fr 1fr;
            gap: 1.2rem;
            margin-bottom: 1.2rem;
        }

        .footer-title {
            margin: 0 0 0.6rem;
            color: #fff;
            font-size: 1rem;
            font-weight: 800;
        }

        .footer-brand {
            display: inline-flex;
            align-items: center;
            margin-bottom: 0.75rem;
        }

        .footer-brand img {
            display: block;
            height: 60px;
            width: auto;
        }

        .footer-links {
            list-style: none;
            padding: 0;
            margin: 0;
            display: grid;
            gap: 0.35rem;
        }

        .footer-links a {
            text-decoration: none;
            color: rgba(255, 255, 255, 0.88);
            font-weight: 600;
        }

        .footer-links a:hover {
            color: #ffffff;
        }

        .footer-base {
            border-top: 1px solid rgba(255, 255, 255, 0.3);
            padding-top: 0.9rem;
            display: flex;
            justify-content: space-between;
            gap: 0.8rem;
            flex-wrap: wrap;
        }

        @media (max-width: 840px) {
            .grid-2,
            .grid-3,
            .blog-grid { grid-template-columns: 1fr; }

            .hero-large {
                min-height: auto;
                min-height: 420px;
            }

            .hero-large-content {
                left: 50%;
                bottom: 1.2rem;
                max-width: calc(100% - 2.4rem);
            }

            .hero-floating-cta {
                top: 44%;
            }

            .hero-controls {
                right: 0.9rem;
                bottom: 0.9rem;
            }

            .topbar-inner {
                flex-direction: column;
                align-items: flex-start;
            }

            .footer-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <header class="topbar">
        <div class="container topbar-inner">
            <a href="{{ route('index') }}" class="brand" aria-label="Excel Logistics home">
                <img src="{{ asset('assets/img/logo/excellogistics-logo1.png') }}" alt="Excel Logistics logo">
            </a>
            <nav class="nav" aria-label="Main navigation">
                <a href="{{ route('index') }}" class="{{ request()->routeIs('index') || request()->routeIs('home') ? 'active' : '' }}">Home</a>
                <a href="{{ route('services') }}" class="{{ request()->routeIs('services') ? 'active' : '' }}">Services</a>
                <a href="{{ route('blog.index') }}" class="{{ request()->routeIs('blog.*') ? 'active' : '' }}">Blog</a>
                <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About</a>
                <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a>

                @if (auth()->check() && auth()->user()->is_admin)
                    <a href="{{ route('admin.requests.index') }}" class="{{ request()->routeIs('admin.*') ? 'active' : '' }}">Admin</a>
                    <a href="{{ route('admin.blogs.index') }}" class="{{ request()->routeIs('admin.blogs.*') ? 'active' : '' }}">Manage Blogs</a>
                    <a href="{{ route('admin.newsletter-subscriptions.index') }}" class="{{ request()->routeIs('admin.newsletter-subscriptions.*') ? 'active' : '' }}">Subscribers</a>
                    <form method="POST" action="{{ route('admin.logout') }}" class="nav-inline-form">
                        @csrf
                        <button type="submit" class="nav-logout">Logout</button>
                    </form>
                @endif
            </nav>
        </div>
    </header>

    <main>
        <div class="container">
            @yield('content')
        </div>
    </main>

    <footer>
        <div class="container">
            <div class="footer-grid">
                <section>
                    <a href="{{ route('index') }}" class="footer-brand" aria-label="Excel Logistics home">
                        <img src="{{ asset('assets/img/logo/excellogistics-logo1.png') }}" alt="Excel Logistics logo">
                    </a>
                    <p style="margin: 0;">Reliable home deliveries with clear pricing and fast rider assignment.</p>
                </section>

                <section>
                    <h3 class="footer-title">Quick Links</h3>
                    <ul class="footer-links">
                        <li><a href="{{ route('index') }}">Home</a></li>
                        <li><a href="{{ route('services') }}">Services</a></li>
                        <li><a href="{{ route('blog.index') }}">Blog</a></li>
                        <li><a href="{{ route('about') }}">About</a></li>
                        <li><a href="{{ route('contact') }}">Contact</a></li>
                    </ul>
                </section>

                <section>
                    <h3 class="footer-title">Admin</h3>
                    <ul class="footer-links">
                        @if (auth()->check() && auth()->user()->is_admin)
                            <li><a href="{{ route('admin.requests.index') }}">Incoming Requests</a></li>
                            <li><a href="{{ route('admin.blogs.index') }}">Manage Blogs</a></li>
                            <li><a href="{{ route('admin.newsletter-subscriptions.index') }}">Subscribers</a></li>
                            <li>
                                <form method="POST" action="{{ route('admin.logout') }}" style="margin: 0;">
                                    @csrf
                                    <button type="submit" style="background: transparent; border: 0; padding: 0; color: rgba(255, 255, 255, 0.88); font: inherit; font-weight: 600; cursor: pointer;">Logout</button>
                                </form>
                            </li>
                        @else
                            <li><a href="{{ route('admin.login') }}">Admin Login</a></li>
                            <li><a href="{{ route('admin.register') }}">Admin Register</a></li>
                        @endif
                    </ul>
                </section>
            </div>

            <div class="footer-base">
                <span>&copy; {{ date('Y') }} Excel Logisttics</span>
                <span>Flat rate home delivery: N2,500</span>
            </div>
        </div>
    </footer>
</body>
@yield('extra_scripts')
</html>
