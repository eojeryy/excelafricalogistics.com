<!DOCTYPE html>
<html lang="en" dir="ltr">
    
<!-- Mirrored from templates.hibootstrap.com/ferry/rtl/index-2.html by HTTrack Website Copier/3.x [XR&CO'2014], Thu, 08 Jan 2026 17:06:28 GMT -->
<head>
        @php($secondAsset = asset('second/assets'))
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <base href="{{ asset('second') }}/">
        <!-- Bootstrap CSS -->
        <link rel="stylesheet" href="{{ $secondAsset }}/css/bootstrap.rtl.min.css">
        <!-- Icofont CSS -->
        <link rel="stylesheet" href="{{ $secondAsset }}/css/boxicons.min.css">
        <!-- Meanmenu CSS -->
        <link rel="stylesheet" href="{{ $secondAsset }}/css/meanmenu.min.css">
        <!-- Magnific CSS -->
        <link rel="stylesheet" href="{{ $secondAsset }}/css/magnific-popup.min.css">
        <!-- Owl Carousel CSS -->
        <link rel="stylesheet" href="{{ $secondAsset }}/css/owl.carousel.min.css">
        <link rel="stylesheet" href="{{ $secondAsset }}/css/owl.theme.default.min.css">
        <!-- Odometer CSS -->
        <link rel="stylesheet" href="{{ $secondAsset }}/css/odometer.css">
        <!-- Animate CSS -->
        <link rel="stylesheet" href="{{ $secondAsset }}/css/animate.min.css">
        <!-- Stylesheet CSS -->
        <link rel="stylesheet" href="{{ $secondAsset }}/css/style.css">
        <!-- Stylesheet Dark CSS -->
        <link rel="stylesheet" href="{{ $secondAsset }}/css/dark.css">
        <!-- Stylesheet Responsive CSS -->
        <link rel="stylesheet" href="{{ $secondAsset }}/css/responsive.css">
        <!-- RTL CSS -->
        <link rel="stylesheet" href="{{ $secondAsset }}/css/rtl.css">
        <!-- Favicon -->
        <link rel="icon" type="image/png" href="{{ asset('assets/img/logo/excellogistics-logo1.png') }}">
        @include('partials.seo', [
            'title' => 'About Excel Logistics | Delivery Company Overview',
            'description' => 'Learn about Excel Logistics, our delivery mission, and how we support reliable rider dispatch, parcel movement, and local logistics operations.',
            'canonical' => route('about'),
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

            .hero-slider-two.owl-theme .owl-dots {
                display: none !important;
            }

            .hero-slider-two .hero-slider-two-item .order-form {
                background: rgba(255, 255, 255, 0.18);
                backdrop-filter: blur(10px);
                -webkit-backdrop-filter: blur(10px);
                border: 1px solid rgba(255, 255, 255, 0.28);
                box-shadow: 0 18px 40px rgba(7, 24, 56, 0.18);
            }

            .hero-slider-two .hero-slider-two-item .order-form .form-control {
                background: rgba(255, 255, 255, 0.78);
                border-color: rgba(255, 255, 255, 0.5);
            }

            .footer-simple {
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

            .about-ceo-image {
                width: 90px;
                height: 90px;
                overflow: hidden;
                border-radius: 50%;
            }

            .about-ceo-image img {
                width: 100%;
                height: 100%;
                display: block;
                object-fit: cover;
                border-radius: 50%;
            }
        </style>
    </head>

    <body>
              <!-- Preloder -->
        <div class="preloader">
            <div class="d-table">
                <div class="d-table-cell">
                    <div class="lds-ring"><div></div><div></div><div></div><div></div></div>
                </div>
            </div>
        </div>
        <!-- End Preloder -->
        
        <!-- Heder Area -->
        <header class="header-area">
            <div class="top-header">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-lg-6 col-sm-6">
                            <ul class="left-info">
                                <li>
                                    <a href="https://templates.hibootstrap.com/cdn-cgi/l/email-protection#f69e939a9a99b6909384848fd895999b">
                                        <i class='bx bxs-envelope'></i>
                                        <span class="__cf_email__" data-cfemail="d7bfb2bbbbb897b1b2a5a5aef9b4b8ba">[email&#160;protected]</span>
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
                                <li  class="mr-20">
                                    <a href="#">Career</a>
                                </li>
                                <li  class="mr-20">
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

            <!-- Start Navbar Area -->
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
                                        <a href="{{ route('services') }}" class="nav-link {{ request()->routeIs('services') ? 'active' : '' }}">
                                            Services
                                        </a>
                                    </li>
                                    
                                    <li class="nav-item">
                                        <a href="{{ route('blog.index') }}" class="nav-link {{ request()->routeIs('blog.*') ? 'active' : '' }}">
                                            Blog
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="{{ route('about') }}" class="nav-link active">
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

                <div class="others-option-for-responsive">
                    <div class="container">
                        <div class="dot-menu">
                            <div class="inner">
                                <div class="circle circle-one"></div>
                                <div class="circle circle-two"></div>
                                <div class="circle circle-three"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Navbar Area -->
        </header>
        <!-- End Heder Area -->

        <!-- Search Overlay -->
        <div class="search-overlay">
            <div class="d-table">
                <div class="d-table-cell">
                    <div class="search-overlay-layer"></div>
                    <div class="search-overlay-layer"></div>
                    <div class="search-overlay-layer"></div>
                    
                    <div class="search-overlay-close">
                        <span class="search-overlay-close-line"></span>
                        <span class="search-overlay-close-line"></span>
                    </div>

                    <div class="search-overlay-form">
                        <form>
                            <input type="text" class="input-search" placeholder="Search here...">
                            <button type="submit"><i class='bx bx-search' ></i></button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Search Overlay -->

        <!-- Page banner Area -->
        <div class="page-banner bg-1">
            <div class="d-table">
                <div class="d-table-cell">
                    <div class="container">
                        <div class="page-content">
                            <h2>About Us</h2>
                            <ul>
                                <li><a href="index.html">Home</a></li>
                                <li>About Us</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Page banner Area -->

        <!-- About Safe Area -->
        <div class="about-text-area ptb-100">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="about-safe-text">
                            <h2>Safe, Fast and Easy Delivery Solutions</h2>
                            <p>We provide fast, secure, and reliable logistics solutions that connect people, businesses, and markets across borders through smart systems and customer-focused service delivery.</p>
                        </div>

                        <div class="shipping-card">
                            <div class="shipping-contant">
                                <div class="shipping-sign">
                                    <img src="assets/img/sign.png" alt="image">
                                </div>
                                <div class="shipping-image about-ceo-image">
                                    <img src="{{ asset('assets/img/clients/ceoexcellogisticsafrica.jpeg') }}" alt="Excel Logistics Africa CEO">
                                </div>
                                <h3>Eneojo Joshua Chisom</h3>
                                <span>Operations Lead</span>
                                <p>We are building a world-class logistics network powered by transparency, professionalism, and consistent excellence at every stage of delivery.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="safe-image">
                            <img src="{{ asset('assets/img/page-banner/excel-delivery2.jpg') }}" alt="Delivery service">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End About Safe Area -->
        
        <!-- About Info -->
        <div class="about-info-area pb-70">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4 col-md-6">
                        <div class="about-info-card">
                            <h3>Our Mission</h3>
                            <ul>
                                <li>
                                    <i class='bx bx-check'></i>
                                    To provide fast, secure, and reliable logistics solutions that connect people, businesses, and markets across borders.
                                </li>
                                <li>
                                    <i class='bx bx-check'></i>
                                    To simplify the movement of goods through efficient systems, smart technology, and customer-focused service delivery.
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <div class="about-info-card">
                            <h3>Our Promises</h3>
                            <ul>
                                <li>
                                    <i class='bx bx-check'></i>
                                    We guarantee timely delivery, secure handling, and dependable service on every shipment.
                                </li>
                                <li>
                                    <i class='bx bx-check'></i>
                                    We are committed to transparency, professionalism, and consistent excellence at every stage of the delivery process.
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 offset-md-3 offset-lg-0">
                        <div class="about-info-card">
                            <h3>Our Vision</h3>
                            <ul>
                                <li>
                                    <i class='bx bx-check'></i>
                                    To become a globally recognized logistics brand, delivering excellence across Africa and the international market.
                                </li>
                                <li>
                                    <i class='bx bx-check'></i>
                                    To build a world-class logistics network that powers trade, accessibility, and growth everywhere we operate.
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End About Info -->

        <!-- Digital Area -->
        <div class="digital-area ptb-100">
            <div class="container">
                <div class="digital-top-contant">
                    <div class="row align-items-center">
                        <div class="col-lg-6">
                            <div class="digital-image">
                                <img src="assets/img/blog/blog7.jpg" alt="image">
                            </div>
                        </div>
    
                        <div class="col-lg-6">
                            <div class="digital-text">
                                <h2>Trusted Delivery Support Since <span>2025</span></h2>
                                <p>Our journey reflects steady growth, stronger delivery operations, and a continued commitment to reliable logistics service in Enugu.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="digital-card-contant">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="digital-card">
                                <div class="card-text">
                                    <i class='bx bx-cart-alt'></i>
                                    <h3><span>2025</span> - Company Started</h3>
                                    <p>We launched our operations with a focus on practical, customer-friendly delivery services.</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="digital-card">
                                <div class="card-text">
                                    <i class='bx bx-map-alt'></i>
                                    <h3><span>2025</span> - Office Enugu</h3>
                                    <p>We expanded our presence in Enugu to serve more homes, shops, and business locations.</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="digital-card">
                                <div class="card-text">
                                    <i class='bx bxs-truck' ></i>
                                    <h3><span>2025</span> - Fleet Expansion</h3>
                                    <p>We added more delivery vehicles to improve response time and increase service coverage.</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="digital-card">
                                <div class="card-text">
                                    <i class='bx bx-award'></i>
                                    <h3><span>2025</span> - Award Of The Year Won</h3>
                                    <p>Our commitment to service quality earned recognition for consistency and operational excellence.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Digital Area -->

        <!-- partner Slider Area -->
        <!-- Newsletter Area -->
        <div class="newsletter-area">
            <div class="container">
                <div class="newsletter-content">
                    <div class="row align-items-center">
                        <div class="col-lg-5">
                            <div class="newsletter-title">
                                <h3>Subscribe to our newsletter:</h3>
                                <p>Focused on the transport and logistic industry</p>
                            </div>
                        </div>
                        <div class="col-lg-7">
                            <div class="newsletter-form">
                                @if (session('newsletter_success'))
                                    <div class="alert alert-success" style="margin-bottom: 15px;">
                                        {{ session('newsletter_success') }}
                                    </div>
                                @endif
                                <form method="POST" action="{{ route('newsletter-subscriptions.store') }}">
                                    @csrf
                                    <input type="hidden" name="source_page" value="{{ url()->current() }}">
                                    <input type="email" class="form-control" placeholder="Email Address" name="email" value="{{ old('email') }}" required autocomplete="off">
                                    <button type="submit" class="btn btn-primary">Subscribe</button>

                                    @if ($errors->newsletterSubscription->has('email'))
                                        <div id="validator-newsletter" class="form-result" style="display: block; color: #dc3545;">
                                            {{ $errors->newsletterSubscription->first('email') }}
                                        </div>
                                    @else
                                        <div id="validator-newsletter" class="form-result"></div>
                                    @endif
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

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

        <!-- Go Top -->
        <div class="go-top">
            <i class='bx bx-chevrons-up'></i>
        </div>
        <!-- End Go Top -->

        <!-- Optional JavaScript -->
        <!-- jQuery first, then Popper.js, then Bootstrap JS -->
        <script data-cfasync="false" src="../../cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script><script src="{{ $secondAsset }}/js/jquery.min.js"></script>
        <script src="{{ $secondAsset }}/js/bootstrap.bundle.min.js"></script>
        <!-- Meanmenu JS -->
        <script src="{{ $secondAsset }}/js/meanmenu.min.js"></script>
        <!-- Owl carousel JS -->
        <script src="{{ $secondAsset }}/js/owl.carousel.min.js"></script>
        <!-- Magnific JS -->
        <script src="{{ $secondAsset }}/js/jquery.magnific-popup.min.js"></script>
        <!-- Odometer JS -->
        <script src="{{ $secondAsset }}/js/odometer.min.js"></script>
        <script src="{{ $secondAsset }}/js/jquery.appear.js"></script>
        <!-- Form Validator JS -->
		<script src="{{ $secondAsset }}/js/form-validator.min.js"></script>
		<!-- Contact JS -->
		<script src="{{ $secondAsset }}/js/contact-form-script.js"></script>
		<!-- Ajaxchimp JS -->
		<script src="{{ $secondAsset }}/js/jquery.ajaxchimp.min.js"></script>
        <!--Animate JS -->
        <script src="{{ $secondAsset }}/js/wow.min.js"></script>
        <!-- Custom JS -->
        <script src="{{ $secondAsset }}/js/custom.js"></script>
    </body>

<!-- Mirrored from templates.hibootstrap.com/ferry/rtl/index-2.html by HTTrack Website Copier/3.x [XR&CO'2014], Thu, 08 Jan 2026 17:06:35 GMT -->
</html>
