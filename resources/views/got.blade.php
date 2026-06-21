<!DOCTYPE html>
<html lang="en" dir="ltr">
    
<!-- Mirrored from templates.hibootstrap.com/ferry/rtl/index-2.html by HTTrack Website Copier/3.x [XR&CO'2014], Thu, 08 Jan 2026 17:06:28 GMT -->
<head>
        @php($secondAsset = asset('second/assets'))
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
            'title' => 'Home Delivery and Rider Dispatch | Excel Logistics',
            'description' => 'Excel Logistics offers local pickup and delivery services with flat-rate pricing, rider dispatch, parcel support, and simple online booking.',
            'canonical' => route('got'),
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

        <!-- Hero Slider Two Area -->
        <div class="hero-slider-two owl-carousel owl-theme">
            @foreach ([
                [
                    'image' => asset('assets/img/page-banner/excel-delivery1.jpeg'),
                    'eyebrow' => 'Fast Home Delivery',
                    'title' => 'Book a rider and send parcels across town with ease',
                    'text' => 'Excel Africa Logistics helps you request a rider quickly for documents, food packages, and same-day drop-offs.',
                ],
                [
                    'image' => asset('assets/img/page-banner/excel-delivery2.jpg'),
                    'eyebrow' => 'Reliable Pickup',
                    'title' => 'Doorstep pickup for business and personal deliveries',
                    'text' => 'Schedule pickups faster and keep your delivery process simple with a clear request flow and dependable riders.',
                ],
                [
                    'image' => asset('assets/img/page-banner/excel-delivery3.jpg'),
                    'eyebrow' => 'Same-Day Support',
                    'title' => 'Delivery service built for urgent packages',
                    'text' => 'From customer orders to office documents, we help you move items safely and on time.',
                ],
                [
                    'image' => asset('assets/img/page-banner/excel-delivery4.jpeg'),
                    'eyebrow' => 'City Logistics',
                    'title' => 'Track deliveries with a platform made for local logistics',
                    'text' => 'Use our rider request page for quick bookings and the admin dashboard for incoming delivery management.',
                ],
            ] as $slide)
                <div class="hero-slider-two-item" style="background-image: url('{{ $slide['image'] }}');">
                    <div class="d-table">
                        <div class="d-table-cell">
                            <div class="container">
                                <div class="row align-items-center">
                                    <div class="col-lg-6">
                                        <div class="banner-content">
                                            <span>{{ $slide['eyebrow'] }}</span>
                                            <h1>{{ $slide['title'] }}</h1>
                                            <p>{{ $slide['text'] }}</p>

                                            <a href="{{ route('delivery-requests.create') }}" class="default-btn-one me-3">Book a Rider</a>
                                        </div>
                                    </div>

                                    <div class="col-lg-6">
                                        <div class="order-form">
                                            <h2>Book a Rider</h2>
                                            <form method="GET" action="{{ route('delivery-requests.create') }}">
                                                <div class="form-group">
                                                    <input
                                                        type="text"
                                                        name="customer_name"
                                                        class="form-control"
                                                        placeholder="Enter your name"
                                                        required
                                                    >
                                                </div>

                                                <div class="form-group">
                                                    <input
                                                        type="text"
                                                        name="customer_phone"
                                                        class="form-control"
                                                        placeholder="Enter your phone number"
                                                        required
                                                    >
                                                </div>

                                                <div class="text-center">
                                                    <button type="submit" class="default-btn-one">Continue to Request Page</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <!-- End Hero Slider Two -->

        <!-- Freight Card Area -->
        <div class="freight-area pb-70">
            <div class="container">
                <div class="freight-inner">
                    <div class="row">
                        <div class="col-lg-4 col-md-6">
                            <div class="service-card-two">
                                <img class="freight-image" src="{{ $secondAsset }}/img/freight/freight1.jpg" alt="image">
                                <div class="service-caption">
                                    <h3>Road Freight</h3>
                                    <p>But I must explain to you how all this mistaken idea of denouncing  I will give you a complete account of the.</p>
                                    <a href="{{ route('services.accordion') }}" class="default-btn-two">Read More</a>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6">
                            <div class="service-card-two">
                                <img class="freight-image" src="{{ $secondAsset }}/img/freight/freight2.jpg" alt="image">
                                <div class="service-caption">
                                    <h3>Ocean Freight</h3>
                                    <p>But I must explain to you how all this mistaken idea of denouncing  I will give you a complete account of the.</p>
                                    <a href="{{ route('services.accordion') }}" class="default-btn-two">Read More</a>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 offset-md-3 offset-lg-0">
                            <div class="service-card-two">
                                <img class="freight-image" src="{{ $secondAsset }}/img/freight/freight3.jpg" alt="image">
                                <div class="service-caption">
                                    <h3>Air Freight</h3>
                                    <p>But I must explain to you how all this mistaken idea of denouncing  I will give you a complete account of the.</p>
                                    <a href="{{ route('services.accordion') }}" class="default-btn-two">Read More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Freight Card Area -->

        <!-- About Area Two -->
        <div class="about-area-two pt-100">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="about-two-img">
                            <img src="{{ asset('assets/img/page-banner/excel-delivery2.jpg') }}" alt="Delivery service">
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="about-contant-others">
                            <div class="section-title">
                                <span>About Us</span>
                                <h2>Safe and Faster Logistic Service Near You</h2>
                            </div>
                            <div class="about-two-text">
                                <ul>
                                    <li>
                                        <i class='bx bx-check'></i>
                                        We provide the best logistic service worldwide
                                    </li>
                                    <li>
                                        <i class='bx bx-check'></i>
                                        All payment methods we accept for ordering our service.
                                    </li>
                                    <li>
                                        <i class='bx bx-check'></i>
                                        We provide proper safety and security.
                                    </li>
                                </ul>
                                <a href="#" class="default-btn-one me-3">Contact Us</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End About Area Two -->

        <!-- Counter Area -->
        <div class="container">
            <div class="counter-area">
                <div class="counter-contant">
                    <div class="row">
                        <div class="col-lg-3 col-sm-6">
                            <div class="counter-card">
                                <i class='bx bxs-truck'></i>
                                <h3>
                                    <span class="odometer" data-count="3200">00</span>
                                </h3>
                                <p>Road Served</p>
                            </div>
                        </div>
    
                        <div class="col-lg-3 col-sm-6">
                            <div class="counter-card">
                                <i class='bx bxs-group'></i>
                                <h3>
                                    <span class="odometer" data-count="5000">00</span>
                                </h3>
                                <p>Happy Clients</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Counter Area -->

        <!-- Services Two Area -->
        <div class="services-area services-two pb-100">
            <div class="container">
                <div class="section-title">
                    <span>Our Services</span>
                    <h2>We Provide Best Logistic<br> Services</h2>
                </div>

                <div class="services-slider owl-carousel owl-theme"> 
                    <div class="service-card">
                        <i class='bx bxs-ship'></i>
                        <h3>Food Delivery</h3>
                        <p>Fast and hygienic food dispatch for restaurants, vendors, and customers who need meals delivered fresh and on time.</p>
                        <a href="{{ route('services.accordion') }}" class="default-btn-two">Read More</a>
                    </div>

                    <div class="service-card">
                        <i class='bx bxs-truck'></i>
                        <h3>Courier Delivery</h3>
                        <p>Reliable parcel pickup and drop-off service for documents, small packages, and urgent business deliveries across town.</p>
                        <a href="{{ route('services.accordion') }}" class="default-btn-two">Read More</a>
                    </div>
                    
                    <div class="service-card">
                        <i class='bx bx-transfer'></i>
                        <h3>Laundry Delivery</h3>
                        <p>Convenient laundry pickup and return service that helps homes and busy professionals save time without stress.</p>
                        <a href="{{ route('services.accordion') }}" class="default-btn-two">Read More</a>
                    </div>

                    <div class="service-card">
                        <i class='bx bxs-ship'></i>
                        <h3>Food Delivery</h3>
                        <p>We support food businesses with dependable rider coordination for quick customer delivery and repeat satisfaction.</p>
                        <a href="{{ route('services.accordion') }}" class="default-btn-two">Read More</a>
                    </div>

                    <div class="service-card">
                        <i class='bx bxs-truck'></i>
                        <h3>Courier Delivery</h3>
                        <p>Secure handling and prompt movement of personal and commercial items with clear communication from pickup to destination.</p>
                        <a href="{{ route('services.accordion') }}" class="default-btn-two">Read More</a>
                    </div>
                    
                    <div class="service-card">
                        <i class='bx bx-transfer'></i>
                        <h3>Laundry Delivery</h3>
                        <p>A smooth door-to-door laundry logistics option designed for convenience, careful handling, and timely return delivery.</p>
                        <a href="{{ route('services.accordion') }}" class="default-btn-two">Read More</a>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Services Two Area -->
        
        <!-- Choose Us Two Area -->
        <div class="choose-us-two">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="choose-content">
                            <div class="choose-us-text">
                                <div class="section-title">
                                    <span>Why Choose Us</span>
                                    <h2>Modern, Safe And Trusted Logistic Company</h2>
                                </div>
                            </div>

                            <p>But I must explain to you how all this mistaken idea of denouncing pleasure and praising pain was born and I will give you a complete account of the system, and expound the actual teachings of the great explorer of the truth, the master-builder of human happiness.</p>

                            <ul>
                                <li>
                                    <i class='bx bx-check'></i>
                                    Worldwide service
                                </li>
                                <li>
                                    <i class='bx bx-check'></i>
                                    24/7 support
                                </li>
                                <li>
                                    <i class='bx bx-check'></i>
                                    Tracking service
                                </li>
                                <li>
                                    <i class='bx bx-check'></i>
                                    First and reliable
                                </li>
                            </ul>
                            <a href="#" class="default-btn-one">Contact Us</a>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="choose-us-image">
                            <img src="{{ $secondAsset }}/img/choose/choose1.jpg" alt="image">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Choose Us Two Area -->

        <!-- Personal Data Area -->
        <div class="personal-data-area ptb-100">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-5">
                        <div class="safely-image">
                            <img src="{{ $secondAsset }}/img/safely/safely1.jpg" alt="image">
                            <div class="caption">
                                <div class="d-table">
                                    <div class="d-table-cell">
                                        <h3>Take Your Goods Anywhere Safely And In Time</h3>
                                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam deserunt mollit anim id est laborum.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="personal-data-form">
                            <h2>Book a Rider</h2>
                            <form method="GET" action="{{ route('delivery-requests.create') }}">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <input
                                                type="text"
                                                name="customer_name"
                                                class="form-control"
                                                placeholder="Enter your name"
                                                required
                                            >
                                        </div>
                                    </div>

                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <input
                                                type="text"
                                                name="customer_phone"
                                                class="form-control"
                                                placeholder="Enter your phone number"
                                                required
                                            >
                                        </div>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary">Continue to Request Page</button>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="shape-three">
                    <img src="{{ $secondAsset }}/img/shape/shape6.png" alt="Shape">
                </div>
            </div>
        </div>
        <!-- End Personal Data Area -->

        <!-- Feedback Slider
        <div class="feedback-area ptb-100">
            <div class="container">
                <div class="shape-four">
                    <img src="{{ $secondAsset }}/img/shape/shape3.png" alt="Image">
                </div>
                <div class="section-title">
                    <span>Clients Review</span>
                    <h2>Our Clients Around The World Makes Us Special</h2>
                </div>
                <div class="feedback-slider owl-carousel owl-theme">
                    <div class="feedback-slider-item">
                        <div class="feedback-icon-one">
                            <i class='bx bxs-quote-left'></i>
                        </div>
                        <div class="feedback-img">
                            <img src="{{ $secondAsset }}/img/feedback/feedback1.jpg" alt="image">
                            <h3>Jhon Smith</h3>
                            <span>CEO of LTD company</span>
                        </div>
                        
                        <div class="rating">
                            <i class='bx bxs-star'></i>
                            <i class='bx bxs-star'></i>
                            <i class='bx bxs-star'></i>
                            <i class='bx bxs-star'></i>
                            <i class='bx bxs-star'></i>
                        </div> 
                        
                        <div class="feedback-text">
                            <p>Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo.</p>
                        </div>
                        <div class="feedback-icon-two">
                            <i class='bx bxs-quote-right' ></i>
                        </div>
                    </div>

                    <div class="feedback-slider-item">
                        <div class="feedback-icon-one">
                            <i class='bx bxs-quote-left'></i>
                        </div>
                        <div class="feedback-img">
                            <img src="{{ $secondAsset }}/img/feedback/feedback2.jpg" alt="image">
                            <h3>Jhon Smith</h3>
                            <span>CEO of LTD company</span>
                        </div>
                        
                        <div class="rating">
                            <i class='bx bxs-star'></i>
                            <i class='bx bxs-star'></i>
                            <i class='bx bxs-star'></i>
                            <i class='bx bxs-star'></i>
                            <i class='bx bxs-star'></i>
                        </div> 
                        
                        <div class="feedback-text">
                            <p>Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo.</p>
                        </div>
                        <div class="feedback-icon-two">
                            <i class='bx bxs-quote-right' ></i>
                        </div>
                    </div>

                    <div class="feedback-slider-item">
                        <div class="feedback-icon-one">
                            <i class='bx bxs-quote-left'></i>
                        </div>
                        <div class="feedback-img">
                            <img src="{{ $secondAsset }}/img/feedback/feedback3.jpg" alt="image">
                            <h3>Jhon Smith</h3>
                            <span>CEO of LTD company</span>
                        </div>
                        
                        <div class="rating">
                            <i class='bx bxs-star'></i>
                            <i class='bx bxs-star'></i>
                            <i class='bx bxs-star'></i>
                            <i class='bx bxs-star'></i>
                            <i class='bx bxs-star'></i>
                        </div> 
                        
                        <div class="feedback-text">
                            <p>Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo.</p>
                        </div>
                        <div class="feedback-icon-two">
                            <i class='bx bxs-quote-right' ></i>
                        </div>
                    </div>

                    <div class="feedback-slider-item">
                        <div class="feedback-icon-one">
                            <i class='bx bxs-quote-left'></i>
                        </div>
                        <div class="feedback-img">
                            <img src="{{ $secondAsset }}/img/feedback/feedback4.jpg" alt="image">
                            <h3>Jhon Smith</h3>
                            <span>CEO of LTD company</span>
                        </div>
                        
                        <div class="rating">
                            <i class='bx bxs-star'></i>
                            <i class='bx bxs-star'></i>
                            <i class='bx bxs-star'></i>
                            <i class='bx bxs-star'></i>
                            <i class='bx bxs-star'></i>
                        </div> 
                        
                        <div class="feedback-text">
                            <p>Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo.</p>
                        </div>
                        <div class="feedback-icon-two">
                            <i class='bx bxs-quote-right' ></i>
                        </div>
                    </div>

                    <div class="feedback-slider-item">
                        <div class="feedback-icon-one">
                            <i class='bx bxs-quote-left'></i>
                        </div>
                        <div class="feedback-img">
                            <img src="{{ $secondAsset }}/img/feedback/feedback5.jpg" alt="image">
                            <h3>Jhon Smith</h3>
                            <span>CEO of LTD company</span>
                        </div>
                        
                        <div class="rating">
                            <i class='bx bxs-star'></i>
                            <i class='bx bxs-star'></i>
                            <i class='bx bxs-star'></i>
                            <i class='bx bxs-star'></i>
                            <i class='bx bxs-star'></i>
                        </div> 
                        
                        <div class="feedback-text">
                            <p>Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo.</p>
                        </div>
                        <div class="feedback-icon-two">
                            <i class='bx bxs-quote-right' ></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        End Feedback Slider -->

        <!-- Blog Area -->
        <div class="blog-area pt-100 pb-70">
            <div class="container">
                <div class="section-title ">
                    <span>Our Blog</span>
                    <h2>Read Our Latest News and Blogs on Logistic</h2>
                </div>

                <div class="row">
                    @forelse ($blogs ?? collect() as $blog)
                        <div class="col-lg-4 col-md-6">
                            <div class="blog-card">
                                <a class="blog-image" href="{{ route('blog.show', $blog) }}">
                                    <img
                                        src="{{ $blog->image_path ? asset('storage/' . $blog->image_path) : $secondAsset . '/img/blog/blog1.jpg' }}"
                                        alt="{{ $blog->title }}"
                                    >
                                </a>
                                <div class="blog-text">
                                    <span class="meta-tag">Blog</span>
                                    <div class="date">{{ optional($blog->published_at)->format('d F, Y') ?? $blog->created_at->format('d F, Y') }}</div>
                                    <h3>
                                        <a href="{{ route('blog.show', $blog) }}">
                                            {{ $blog->title }}
                                        </a>
                                    </h3>
                                    <p class="mb-20">{{ $blog->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($blog->content), 110) }}</p>

                                    <a href="{{ route('blog.show', $blog) }}" class="default-btn-two">Read More</a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="blog-card">
                                <div class="blog-text">
                                    <h3>No blog post has been published yet.</h3>
                                    <p class="mb-20">Published blog content will appear here below this section title as soon as posts are available.</p>
                                </div>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
        <!-- End Blog Area -->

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
                            <form class="newsletter-form" method="POST" action="{{ route('newsletter-subscriptions.store') }}">
                                @csrf
                                <input type="hidden" name="source_page" value="{{ url()->current() }}">
                                <input type="email" class="form-control" placeholder="Enter your email" name="email" value="{{ old('email') }}" required autocomplete="off">
                                <button type="submit" class="btn btn-primary">Subscribe</button>

                                @if (session('newsletter_success'))
                                    <div id="validator-newsletter" class="form-result" style="display: block; color: #28a745;">
                                        {{ session('newsletter_success') }}
                                    </div>
                                @elseif ($errors->newsletterSubscription->has('email'))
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
        <!-- End Newsletter Area -->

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
