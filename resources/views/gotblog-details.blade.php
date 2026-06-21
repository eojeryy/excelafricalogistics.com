<!DOCTYPE html>
<html lang="en" dir="ltr">
    
<!-- Mirrored from templates.hibootstrap.com/ferry/rtl/blog-details.html by HTTrack Website Copier/3.x [XR&CO'2014], Thu, 08 Jan 2026 17:06:58 GMT -->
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
            'title' => $blog->title . ' | Excel Logistics Blog',
            'description' => $blog->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($blog->content), 160),
            'canonical' => route('blog.show', $blog),
            'type' => 'article',
            'image' => $blog->image_path ? asset('storage/' . $blog->image_path) : asset('assets/img/logo/excellogistics-logo1.png'),
            'jsonLd' => [
                '@context' => 'https://schema.org',
                '@type' => 'BlogPosting',
                'headline' => $blog->title,
                'description' => $blog->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($blog->content), 160),
                'image' => [$blog->image_path ? asset('storage/' . $blog->image_path) : asset('assets/img/logo/excellogistics-logo1.png')],
                'url' => route('blog.show', $blog),
                'datePublished' => optional($blog->published_at)->toIso8601String(),
                'dateModified' => optional($blog->updated_at)->toIso8601String(),
                'author' => [
                    '@type' => 'Organization',
                    'name' => 'Excel Logistics',
                ],
                'publisher' => [
                    '@type' => 'Organization',
                    'name' => 'Excel Logistics',
                    'logo' => [
                        '@type' => 'ImageObject',
                        'url' => asset('assets/img/logo/excellogistics-logo1.png'),
                    ],
                ],
            ],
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
                                    <a href="https://templates.hibootstrap.com/cdn-cgi/l/email-protection#f9919c959596b99f9c8b8b80d79a9694">
                                        <i class='bx bxs-envelope'></i>
                                        <span class="__cf_email__" data-cfemail="93fbf6fffffcd3f5f6e1e1eabdf0fcfe">[email&#160;protected]</span>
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
                                        <a href="{{ route('blog.index') }}" class="nav-link active">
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
        <div class="page-banner bg-1">
            <div class="d-table">
                <div class="d-table-cell">
                    <div class="container">
                        <div class="page-content">
                            <h2>{{ $blog->title }}</h2>
                            <ul>
                                <li><a href="{{ route('home') }}">Home</a></li>
                                <li>{{ $blog->title }}</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Page banner Area -->

        <div class="blog-details-area bg-f9f9f9 ptb-100">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8 col-md-12">
                        <div class="blog-details-desc">
                            <div class="article-image">
                                <img
                                    src="{{ $blog->image_path ? asset('storage/' . $blog->image_path) : $secondAsset . '/img/blog/blog-details.jpg' }}"
                                    alt="{{ $blog->title }}"
                                >
                            </div>

                            <div class="article-content">
                                <div class="entry-meta">
                                    <ul>
                                        <li>
                                            <i class='bx bx-folder-open'></i>
                                            <span>Section</span>
                                            <a href="{{ route('blog.index') }}">Blog</a>
                                        </li>
                                        <li>
                                            <i class='bx bx-calendar'></i>
                                            <span>Last Updated</span>
                                            {{ optional($blog->published_at)->format('M d, Y') ?? $blog->created_at->format('M d, Y') }}
                                        </li>
                                    </ul>
                                </div>

                                <h3>{{ $blog->title }}</h3>

                                @if ($blog->excerpt)
                                    <p>{{ $blog->excerpt }}</p>
                                @endif

                                <div style="line-height: 1.8; color: #555; white-space: pre-line;">
                                    {{ $blog->content }}
                                </div>
                            </div>

                            <div class="article-footer">
                                <div class="article-tags">
                                    <span><i class='bx bx-purchase-tag'></i></span>
                                    <a href="{{ route('blog.index') }}">Blog</a>
                                </div>

                                <div class="article-share">
                                    <ul class="social">
                                        <li><span>Share:</span></li>
                                        <li><a href="#" class="facebook" target="_blank"><i class='bx bxl-facebook'></i></a></li>
                                        <li><a href="#" class="twitter" target="_blank"><i class='bx bxl-twitter'></i></a></li>
                                        <li><a href="#" class="linkedin" target="_blank"><i class='bx bxl-linkedin'></i></a></li>
                                        <li><a href="#" class="instagram" target="_blank"><i class='bx bxl-instagram'></i></a></li>
                                    </ul>
                                </div>
                            </div>
  
                            <div class="comments-area">
                                <h3 class="comments-title">Continue Reading</h3>
                                <p>Explore more updates from Excel Africa Logistics through the related posts in the sidebar.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-12">
                        <div class="widget-area">
                            <div class="widget widget_search">
                                <h3 class="widget-title">Search</h3>

                                <form class="search-form">
                                    <label>
                                        <span class="screen-reader-text">Search for:</span>
                                        <input type="search" class="search-field" placeholder="Search...">
                                    </label>
                                    <button type="submit"><i class="bx bx-search-alt"></i></button>
                                </form>
                            </div>

                            <div class="widget widget_posts_thumb">
                                <h3 class="widget-title">Related Posts</h3>

                                @forelse ($relatedBlogs as $related)
                                    <div class="item">
                                        <a href="{{ route('blog.show', $related) }}" class="thumb">
                                            <span
                                                class="fullimage cover"
                                                role="img"
                                                style="background-image: url('{{ $related->image_path ? asset('storage/' . $related->image_path) : $secondAsset . '/img/blog/blog2.jpg' }}');"
                                            ></span>
                                        </a>
                                        <div class="info">
                                            <span>{{ optional($related->published_at)->format('M d, Y') ?? $related->created_at->format('M d, Y') }}</span>
                                            <h4 class="title usmall"><a href="{{ route('blog.show', $related) }}">{{ $related->title }}</a></h4>
                                        </div>

                                        <div class="clear"></div>
                                    </div>
                                @empty
                                    <p>No related posts available yet.</p>
                                @endforelse
                            </div>

                            <div class="widget widget_categories">
                                <h3 class="widget-title">Details</h3>

                                <ul>
                                    <li><a href="{{ route('blog.index') }}">Section <span class="post-count">(Blog)</span></a></li>
                                    <li><a href="{{ route('blog.index') }}">Published <span class="post-count">({{ optional($blog->published_at)->format('Y') ?? $blog->created_at->format('Y') }})</span></a></li>
                                </ul>
                            </div>

                            <div class="widget widget_tag_cloud">
                                <h3 class="widget-title">Quick Links</h3>

                                <div class="tagcloud">
                                    <a href="{{ route('blog.index') }}">Back to Blog</a>
                                    <a href="{{ route('contact') }}">Contact</a>
                                    <a href="{{ route('services') }}">Services</a>
                                </div>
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
        <!-- Animate JS -->
        <script src="{{ $secondAsset }}/js/wow.min.js"></script>
        <!-- Custom JS -->
        <script src="{{ $secondAsset }}/js/custom.js"></script>
    </body>

<!-- Mirrored from templates.hibootstrap.com/ferry/rtl/blog-details.html by HTTrack Website Copier/3.x [XR&CO'2014], Thu, 08 Jan 2026 17:07:00 GMT -->
</html>
