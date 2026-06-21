<!DOCTYPE html>
<html lang="en" dir="ltr">
    
<!-- Mirrored from templates.hibootstrap.com/ferry/rtl/blog.html by HTTrack Website Copier/3.x [XR&CO'2014], Thu, 08 Jan 2026 17:06:55 GMT -->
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
            'title' => 'Delivery Services | Excel Logistics',
            'description' => 'Explore Excel Logistics delivery services including home delivery, rider pickup, parcel dropoff, and transparent flat-rate dispatch for local deliveries.',
            'canonical' => route('services'),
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

            .services-grid {
                margin-top: 12px;
            }

            .services-panel {
                height: 100%;
                border: 1px solid rgba(17, 34, 68, 0.08);
                border-radius: 18px;
                padding: 28px;
                background: #fff;
                box-shadow: 0 14px 35px rgba(17, 32, 70, 0.06);
            }

            .services-panel h3 {
                margin-bottom: 14px;
            }

            .services-panel ul {
                margin: 0;
                padding-left: 18px;
                color: #677791;
            }

            .services-panel li + li {
                margin-top: 8px;
            }

            .services-price {
                font-size: 2rem;
                font-weight: 800;
                color: #12233f;
                margin: 8px 0 16px;
            }

            .services-cta-card {
                margin-top: 26px;
                border-radius: 20px;
                padding: 30px;
                background: linear-gradient(135deg, #eef5ff 0%, #f8f2ff 100%);
            }

            .services-cta-card p {
                margin-bottom: 18px;
                color: #5f718c;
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
                                        <a href="{{ route('services') }}" class="nav-link active">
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
        <div class="page-banner bg-3">
            <div class="d-table">
                <div class="d-table-cell">
                    <div class="container-fluid px-0">
                        <div class="page-content">
                            <h2>Our Services</h2>
                            <ul>
                                <li><a href="{{ route('home') }}">Home</a></li>
                                <li>Services</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Page banner Area -->

        <div class="services-area ptb-100">
            <div class="container">
                <div class="section-title">
                    <span>Our Services</span>
                    <h2>Delivery Services Built for Everyday Logistics</h2>
                    <p>We currently focus on home delivery requests with rider pickup and same-flow dispatch from pickup to delivery point.</p>
                </div>

                <div class="row services-grid">
                    <div class="col-lg-6">
                        <div class="services-panel">
                            <h3>Home Delivery Service</h3>
                            <ul>
                                <li>Rider pickup from your preferred location.</li>
                                <li>Delivery to your selected destination.</li>
                                <li>Package description captured for rider context.</li>
                                <li>Admin-side rider assignment dashboard.</li>
                            </ul>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="services-panel">
                            <h3>Pricing</h3>
                            <p class="mb-0">Flat rate for each home delivery request:</p>
                            <div class="services-price">N2,500</div>
                            <a href="{{ route('delivery-requests.create') }}" class="default-btn-one">Request a Rider</a>
                        </div>
                    </div>
                </div>

                <div class="services-cta-card">
                    <h3>Need Full Service Details?</h3>
                    <p>Browse the full service directory in our accordion view to see each logistics offering expanded with more context and use cases.</p>
                    <a href="{{ route('services.accordion') }}" class="default-btn-two">View All Service Details</a>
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

<!-- Mirrored from templates.hibootstrap.com/ferry/rtl/blog.html by HTTrack Website Copier/3.x [XR&CO'2014], Thu, 08 Jan 2026 17:06:58 GMT -->
</html>
