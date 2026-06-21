<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
        @php($secondAsset = asset('second/assets'))
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <base href="{{ asset('second') }}/">
        <link rel="stylesheet" href="{{ $secondAsset }}/css/bootstrap.rtl.min.css">
        <link rel="stylesheet" href="{{ $secondAsset }}/css/boxicons.min.css">
        <link rel="stylesheet" href="{{ $secondAsset }}/css/meanmenu.min.css">
        <link rel="stylesheet" href="{{ $secondAsset }}/css/magnific-popup.min.css">
        <link rel="stylesheet" href="{{ $secondAsset }}/css/owl.carousel.min.css">
        <link rel="stylesheet" href="{{ $secondAsset }}/css/owl.theme.default.min.css">
        <link rel="stylesheet" href="{{ $secondAsset }}/css/odometer.css">
        <link rel="stylesheet" href="{{ $secondAsset }}/css/animate.min.css">
        <link rel="stylesheet" href="{{ $secondAsset }}/css/style.css">
        <link rel="stylesheet" href="{{ $secondAsset }}/css/dark.css">
        <link rel="stylesheet" href="{{ $secondAsset }}/css/responsive.css">
        <link rel="stylesheet" href="{{ $secondAsset }}/css/rtl.css">
        <link rel="icon" type="image/png" href="{{ asset('assets/img/logo/excellogistics-logo1.png') }}">
        @include('partials.seo', [
            'title' => 'All Delivery Services | Excel Logistics',
            'description' => 'Read full details of Excel Logistics services, including food delivery, courier delivery, and laundry logistics, presented in an easy-to-browse accordion view.',
            'canonical' => route('services.accordion'),
            'type' => 'website',
        ])
        <style>
            .eal-logo {
                display: inline-flex;
                align-items: center;
                text-decoration: none;
            }

            .eal-logo-image {
                display: block;
                width: auto;
                height: 62px;
            }

            .footer-area .eal-logo-image {
                height: 70px;
            }

            .footer-area,
            .footer-bottom {
                background: rgb(48, 29, 68);
            }

            .footer-bottom {
                border-top: 1px solid rgba(255, 255, 255, 0.14);
            }

            .footer-area .footer-widget h3,
            .footer-area .footer-widget p,
            .footer-area .footer-widget .footer-text li a,
            .footer-bottom p {
                color: rgba(255, 255, 255, 0.96);
            }

            .footer-area .footer-widget .footer-text li a:hover,
            .footer-bottom p a {
                color: #ffd66b;
            }

            .buy-now-btn {
                display: none !important;
            }

            .services-page-banner {
                position: relative;
                padding: 140px 0 90px;
                background:
                    linear-gradient(135deg, rgba(11, 31, 77, 0.92) 0%, rgba(82, 45, 136, 0.88) 100%),
                    url('{{ asset('assets/img/page-banner/excel-delivery3.jpg') }}') center/cover;
                color: #fff;
            }

            .services-page-banner h1 {
                margin: 0 0 12px;
                color: #fff;
                font-size: clamp(2rem, 4vw, 3.3rem);
            }

            .services-page-banner p {
                max-width: 60ch;
                margin: 0;
                color: rgba(255, 255, 255, 0.86);
                font-size: 1.02rem;
                line-height: 1.8;
            }

            .services-page-shell {
                margin-top: -46px;
                position: relative;
                z-index: 2;
            }

            .services-summary-card,
            .services-accordion-card {
                background: #fff;
                border-radius: 24px;
                box-shadow: 0 22px 60px rgba(17, 32, 70, 0.12);
            }

            .services-summary-card {
                padding: 30px;
                margin-bottom: 26px;
            }

            .services-summary-grid {
                display: grid;
                grid-template-columns: 1.2fr 0.8fr;
                gap: 22px;
                align-items: stretch;
            }

            .services-summary-card h2 {
                margin-bottom: 10px;
            }

            .services-summary-card p {
                color: #64748e;
                margin-bottom: 0;
                line-height: 1.8;
            }

            .services-stat-card {
                border-radius: 20px;
                padding: 24px;
                background: linear-gradient(160deg, #0f62d6, #18438a);
                color: #fff;
            }

            .services-stat-card strong {
                display: block;
                font-size: 2.5rem;
                line-height: 1;
                margin-bottom: 8px;
            }

            .services-stat-card span {
                display: block;
                font-weight: 700;
                margin-bottom: 8px;
            }

            .services-stat-card p {
                color: rgba(255, 255, 255, 0.88);
                margin: 0;
            }

            .services-accordion-card {
                padding: 28px;
            }

            .services-accordion .accordion-item {
                border: 1px solid #d7e1f1;
                border-radius: 18px;
                overflow: hidden;
                background: #fff;
                box-shadow: 0 10px 25px rgba(17, 32, 70, 0.05);
            }

            .services-accordion .accordion-item + .accordion-item {
                margin-top: 14px;
            }

            .services-accordion .accordion-button {
                background: #fff;
                box-shadow: none;
                padding: 20px 22px;
                gap: 14px;
                align-items: flex-start;
            }

            .services-accordion .accordion-button:not(.collapsed) {
                background: #eef5ff;
            }

            .services-accordion .accordion-button:focus {
                box-shadow: none;
            }

            .service-icon {
                width: 48px;
                height: 48px;
                border-radius: 16px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                background: linear-gradient(135deg, #e8f0ff, #efe6ff);
                color: #7b3fe0;
                font-size: 1.45rem;
                flex: 0 0 auto;
            }

            .service-heading {
                display: grid;
                gap: 4px;
                text-align: left;
            }

            .service-heading strong {
                color: #12233f;
                font-size: 1.05rem;
            }

            .service-heading small {
                color: #677791;
                font-size: 0.9rem;
                line-height: 1.65;
            }

            .service-panel {
                padding: 2px 22px 22px;
            }

            .service-panel p {
                color: #5c6e89;
                line-height: 1.8;
                margin-bottom: 12px;
            }

            .service-panel ul {
                margin: 0;
                padding-left: 20px;
                color: #5c6e89;
            }

            .service-panel li + li {
                margin-top: 8px;
            }

            @media only screen and (max-width: 991px) {
                .services-summary-grid {
                    grid-template-columns: 1fr;
                }

                .services-page-banner {
                    padding: 120px 0 80px;
                }
            }
        </style>
    </head>

    <body>
        <div class="preloader">
            <div class="d-table">
                <div class="d-table-cell">
                    <div class="lds-ring"><div></div><div></div><div></div><div></div></div>
                </div>
            </div>
        </div>

        <header class="header-area">
            <div class="top-header">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-lg-6 col-sm-6">
                            <ul class="left-info">
                                <li>
                                    <a href="https://templates.hibootstrap.com/cdn-cgi/l/email-protection#442c2128282b04222136363d6a272b29">
                                        <i class='bx bxs-envelope'></i>
                                        <span class="__cf_email__" data-cfemail="a6cec3cacac9e6c0c3d4d4df88c5c9cb">[email&#160;protected]</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="tel:+2348030593529">
                                        <i class='bx bxs-phone-call'></i>
                                        +234 803 059 3529
                                    </a>
                                </li>
                            </ul>
                        </div>

                        <div class="col-lg-6 col-sm-6">
                            <ul class="right-info">
                                <li class="mr-20">
                                    <a href="#">Contact</a>
                                </li>
                                <li class="mr-20">
                                    <a href="#">Career</a>
                                </li>
                                <li class="mr-20">
                                    <a href="#">News & Media</a>
                                </li>
                                <li>
                                    <a href="#" target="_blank">
                                        <i class='bx bxl-facebook'></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" target="_blank">
                                        <i class='bx bxl-twitter'></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" target="_blank">
                                        <i class='bx bxl-linkedin'></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" target="_blank">
                                        <i class='bx bxl-instagram'></i>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="navbar-area">
                <div class="ferry-responsive-nav">
                    <div class="container">
                        <div class="ferry-responsive-menu">
                            <div class="logo">
                                <a href="{{ route('home') }}" class="eal-logo" aria-label="Excel Logistics home">
                                    <img src="{{ asset('assets/img/logo/excellogistics-logo1.png') }}" alt="Excel Logistics logo" class="eal-logo-image">
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="ferry-nav">
                    <div class="container">
                        <nav class="navbar navbar-expand-md navbar-light">
                            <a class="navbar-brand eal-logo" href="{{ route('home') }}" aria-label="Excel Logistics home">
                                <img src="{{ asset('assets/img/logo/excellogistics-logo1.png') }}" alt="Excel Logistics logo" class="eal-logo-image">
                            </a>

                            <div class="collapse navbar-collapse mean-menu">
                                <ul class="navbar-nav ms-auto">
                                    <li class="nav-item">
                                        <a href="{{ route('services') }}" class="nav-link {{ request()->routeIs('services') || request()->routeIs('services.accordion') ? 'active' : '' }}">
                                            Services
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="{{ route('blog.index') }}" class="nav-link {{ request()->routeIs('blog.*') ? 'active' : '' }}">
                                            Blog
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="{{ route('about') }}" class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}">
                                            About
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="{{ route('contact') }}" class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}">
                                            Contact
                                        </a>
                                    </li>

                                    @if (auth()->check() && auth()->user()->is_admin)
                                        <li class="nav-item">
                                            <a href="{{ route('admin.requests.index') }}" class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}">
                                                Admin
                                            </a>
                                        </li>
                                    @endif

                                    <li class="nav-item">
                                        <a href="{{ route('delivery-requests.create') }}" class="default-btn-one">
                                            Request a Rider
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </nav>
                    </div>
                </div>
            </div>
        </header>

        <section class="services-page-banner">
            <div class="container">
                <h1>All Logistics Services</h1>
                <p>Explore every service featured on our homepage. Open any section below to read the full service summary and the details behind each offer.</p>
            </div>
        </section>

        <section class="pt-100 pb-100">
            <div class="container services-page-shell">
                <div class="services-summary-card">
                    <div class="services-summary-grid">
                        <div>
                            <h2>Service Directory</h2>
                            <p>Explore each logistics service in more detail, from food and courier delivery to laundry support, with a clearer breakdown of what each option covers and when it is most useful.</p>
                        </div>

                        <div class="services-stat-card">
                            <strong>{{ count($services) }}</strong>
                            <span>Service entries available</span>
                            <p>Food delivery, courier dispatch, and laundry logistics are all listed here for easier browsing.</p>
                        </div>
                    </div>
                </div>

                <div class="services-accordion-card">
                    <div class="accordion services-accordion" id="servicesAccordion">
                        @foreach ($services as $service)
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="service-heading-{{ $loop->index }}">
                                    <button
                                        class="accordion-button {{ $loop->first ? '' : 'collapsed' }}"
                                        type="button"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#service-collapse-{{ $loop->index }}"
                                        aria-expanded="{{ $loop->first ? 'true' : 'false' }}"
                                        aria-controls="service-collapse-{{ $loop->index }}"
                                    >
                                        <span class="service-icon">
                                            <i class="{{ $service['icon'] }}"></i>
                                        </span>
                                        <span class="service-heading">
                                            <strong>{{ $service['title'] }}</strong>
                                            <small>{{ $service['summary'] }}</small>
                                        </span>
                                    </button>
                                </h2>
                                <div
                                    id="service-collapse-{{ $loop->index }}"
                                    class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}"
                                    aria-labelledby="service-heading-{{ $loop->index }}"
                                    data-bs-parent="#servicesAccordion"
                                >
                                    <div class="accordion-body service-panel">
                                        <p>{{ $service['summary'] }}</p>
                                        <ul>
                                            @foreach ($service['details'] as $detail)
                                                <li>{{ $detail }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <footer class="footer-area pt-100 pb-70">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4 col-sm-6">
                        <div class="footer-widget">
                            <div class="logo">
                                <a href="{{ route('home') }}" class="eal-logo" aria-label="Excel Logistics home">
                                    <img src="{{ asset('assets/img/logo/excellogistics-logo1.png') }}" alt="Excel Logistics logo" class="eal-logo-image">
                                </a>
                            </div>
                            <p>Reliable home deliveries with clear pricing and fast rider assignment.</p>
                        </div>
                    </div>

                    <div class="col-lg-4 col-sm-6">
                        <div class="footer-widget pl-80">
                            <h3>Quick Links</h3>
                            <ul class="footer-text">
                                <li><a href="{{ route('index') }}">Home</a></li>
                                <li><a href="{{ route('services') }}">Services</a></li>
                                <li><a href="{{ route('blog.index') }}">Blog</a></li>
                                <li><a href="{{ route('about') }}">About</a></li>
                                <li><a href="{{ route('contact') }}">Contact</a></li>
                            </ul>
                        </div>
                    </div>

                    <div class="col-lg-4 col-sm-6">
                        <div class="footer-widget pl-50">
                            <h3>Admin</h3>
                            <ul class="footer-text">
                                @if (auth()->check() && auth()->user()->is_admin)
                                    <li><a href="{{ route('admin.requests.index') }}">Incoming Requests</a></li>
                                    <li><a href="{{ route('admin.blogs.index') }}">Manage Blogs</a></li>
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
                        </div>
                    </div>
                </div>
            </div>
        </footer>

        <div class="footer-bottom">
            <div class="container">
                <p>&copy; {{ date('Y') }} Excel Logisttics <span style="margin-inline: 10px;">|</span> Flat rate home delivery: N2,500</p>
            </div>
        </div>

        <div class="go-top">
            <i class='bx bx-chevrons-up'></i>
        </div>

        <script data-cfasync="false" src="../../cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script><script src="{{ $secondAsset }}/js/jquery.min.js"></script>
        <script src="{{ $secondAsset }}/js/bootstrap.bundle.min.js"></script>
        <script src="{{ $secondAsset }}/js/meanmenu.min.js"></script>
        <script src="{{ $secondAsset }}/js/owl.carousel.min.js"></script>
        <script src="{{ $secondAsset }}/js/jquery.magnific-popup.min.js"></script>
        <script src="{{ $secondAsset }}/js/odometer.min.js"></script>
        <script src="{{ $secondAsset }}/js/jquery.appear.js"></script>
        <script src="{{ $secondAsset }}/js/form-validator.min.js"></script>
        <script src="{{ $secondAsset }}/js/contact-form-script.js"></script>
        <script src="{{ $secondAsset }}/js/jquery.ajaxchimp.min.js"></script>
        <script src="{{ $secondAsset }}/js/wow.min.js"></script>
        <script src="{{ $secondAsset }}/js/custom.js"></script>
    </body>
</html>
