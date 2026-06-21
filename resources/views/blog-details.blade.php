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
                            <h2>Single Blog</h2>
                            <ul>
                                <li><a href="index.html">Home</a></li>
                                <li>Single Blog</li>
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
                                <img src="assets/img/blog/blog-details.jpg" alt="image">
                            </div>

                            <div class="article-content">
                                <div class="entry-meta">
                                    <ul>
                                        <li>
                                            <i class='bx bx-folder-open'></i>
                                            <span>Category</span>
                                            <a href="#">Transport</a>
                                        </li>
                                        <li>
                                            <i class='bx bx-group'></i>
                                            <span>View</span>
                                            813,454
                                        </li>
                                        <li>
                                            <i class='bx bx-calendar'></i>
                                            <span>Last Updated</span>
                                            Jun 21, 2024
                                        </li>
                                    </ul>
                                </div>

                                <h3>We ensure you best the quality services</h3>
 
                                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in  sed quia non numquam eius modi tempora incidunt ut labore et dolore magnam.</p>

                                <ul class="wp-block-gallery columns-3">
                                    <li class="blocks-gallery-item">
                                        <figure>
                                            <img src="assets/img/blog/blog1.jpg" alt="image">
                                        </figure>
                                    </li>

                                    <li class="blocks-gallery-item">
                                        <figure>
                                            <img src="assets/img/blog/blog2.jpg" alt="image">
                                        </figure>
                                    </li>

                                    <li class="blocks-gallery-item">
                                        <figure>
                                            <img src="assets/img/blog/blog3.jpg" alt="image">
                                        </figure>
                                    </li>
                                </ul>
                                
                                <p>Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo. Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit, sed quia consequuntur magni dolores eos qui ratione voluptatem sequi nesciunt.</p>
                                
 
                                <blockquote class="wp-block-quote">
                                    <p>It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout.</p>

                                    <cite>Tom Cruise</cite>
                                </blockquote>
     
                                <p>Neque porro quisquam est, qui dolorem ipsum quia dolor sit amet, consectetur, adipisci velit, sed quia non numquam eius modi tempora incidunt ut labore et dolore magnam aliquam quaerat voluptatem. Ut enim ad minima veniam, quis nostrum exercitationem ullam corporis suscipit laboriosam, nisi ut aliquid ex ea commodi consequatur? Quis autem vel eum iure reprehenderit qui in ea voluptate velit esse quam nihil molestiae consequatur, vel illum qui dolorem eum fugiat quo voluptas nulla pariatur?</p>

                                <p>But I must explain to you how all this mistaken idea of denouncing pleasure and praising pain was born and I will give you a complete account of the system, and expound the actual teachings of the great explorer of the truth, the master-builder of human happiness. No one rejects, dislikes, or avoids pleasure itself, because it is pleasure, but because those who do not know how to pursue pleasure rationally encounter consequences.</p>
                                    
                                <p>Nor again is there anyone who loves or pursues or desires to obtain pain of itself, because it is pain, but because occasionally circumstances occur in which toil and pain can procure him some great pleasure. To take a trivial example, which of us ever undertakes laborious physical exercise, except to obtain some advantage from it? But who has any right to find fault with a man who chooses to enjoy a pleasure that has no annoying consequences, or one who avoids a pain that produces no resultant pleasure</p>
                            </div>

                            <div class="article-footer">
                                <div class="article-tags">
                                    <span><i class='bx bx-purchase-tag'></i></span>
                                    <a href="#">Fashion</a>,
                                    <a href="#">Games</a>,
                                    <a href="#">Travel</a>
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
                                <h3 class="comments-title">2 Comments:</h3>

                                <ol class="comment-list">
                                    <li class="comment">
                                        <div class="comment-body">
                                            <footer class="comment-meta">
                                                <div class="comment-author vcard">
                                                    <img src="assets/img/blog/blog-comments1.jpg" class="avatar" alt="image">
                                                    <b class="fn">John Jones</b>
                                                    <span class="says">says:</span>
                                                </div>

                                                <div class="comment-metadata">
                                                    <span>April 24, 2024 at 10:59 am</span>
                                                </div>
                                            </footer>

                                            <div class="comment-content">
                                                <p>Lorem Ipsum has been the industry’s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen.</p>
                                            </div>

                                            <div class="reply">
                                                <a href="#" class="comment-reply-link">Reply</a>
                                            </div>
                                        </div>

                                        <ol class="children">
                                            <li class="comment">
                                                <div class="comment-body">
                                                    <footer class="comment-meta">
                                                        <div class="comment-author vcard">
                                                            <img src="assets/img/blog/blog-comments2.jpg" class="avatar" alt="image">
                                                            <b class="fn">Steven Smith</b>
                                                            <span class="says">says:</span>
                                                        </div>
            
                                                        <div class="comment-metadata">
                                                            <span>April 24, 2024 at 10:59 am</span>
                                                        </div>
                                                    </footer>
            
                                                    <div class="comment-content">
                                                        <p>Lorem Ipsum has been the industry’s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen.</p>
                                                    </div>
            
                                                    <div class="reply">
                                                        <a href="#" class="comment-reply-link">Reply</a>
                                                    </div>
                                                </div>

                                                <ol class="children">
                                                    <li class="comment">
                                                        <div class="comment-body">
                                                            <footer class="comment-meta">
                                                                <div class="comment-author vcard">
                                                                    <img src="assets/img/blog/blog-comments3.jpg" class="avatar" alt="image">
                                                                    <b class="fn">Sarah Taylor</b>
                                                                    <span class="says">says:</span>
                                                                </div>
                    
                                                                <div class="comment-metadata">
                                                                    <span>April 24, 2024 at 10:59 am</span>
                                                                </div>
                                                            </footer>
                    
                                                            <div class="comment-content">
                                                                <p>Lorem Ipsum has been the industry’s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen.</p>
                                                            </div>
                    
                                                            <div class="reply">
                                                                <a href="#" class="comment-reply-link">Reply</a>
                                                            </div>
                                                        </div>
                                                    </li>
                                                </ol>
                                            </li>
                                        </ol>
                                    </li>

                                    <li class="comment">
                                        <div class="comment-body">
                                            <footer class="comment-meta">
                                                <div class="comment-author vcard">
                                                    <img src="assets/img/blog/blog-comments1.jpg" class="avatar" alt="image">
                                                    <b class="fn">John Doe</b>
                                                    <span class="says">says:</span>
                                                </div>

                                                <div class="comment-metadata">
                                                    <span>April 24, 2024 at 10:59 am</span>
                                                </div>
                                            </footer>

                                            <div class="comment-content">
                                                <p>Lorem Ipsum has been the industry’s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen.</p>
                                            </div>

                                            <div class="reply">
                                                <a href="#" class="comment-reply-link">Reply</a>
                                            </div>
                                        </div>

                                        <ol class="children">
                                            <li class="comment">
                                                <div class="comment-body">
                                                    <footer class="comment-meta">
                                                        <div class="comment-author vcard">
                                                            <img src="assets/img/blog/blog-comments2.jpg" class="avatar" alt="image">
                                                            <b class="fn">James Anderson</b>
                                                            <span class="says">says:</span>
                                                        </div>
            
                                                        <div class="comment-metadata">
                                                            <span>April 24, 2024 at 10:59 am</span>
                                                        </div>
                                                    </footer>
            
                                                    <div class="comment-content">
                                                        <p>Lorem Ipsum has been the industry’s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen.</p>
                                                    </div>
            
                                                    <div class="reply">
                                                        <a href="#" class="comment-reply-link">Reply</a>
                                                    </div>
                                                </div>
                                            </li>
                                        </ol>
                                    </li>
                                </ol>

                                <div class="comment-respond">
                                    <h3 class="comment-reply-title">Leave a Reply</h3>

                                    <form class="comment-form">
                                        <p class="comment-notes">
                                            <span id="email-notes">Your email address will not be published.</span>
                                            Required fields are marked 
                                            <span class="required">*</span>
                                        </p>
                                        <p class="comment-form-author">
                                            <label>Name <span class="required">*</span></label>
                                            <input type="text" id="author" placeholder="Your Name*" name="author" required="required">
                                        </p>
                                        <p class="comment-form-email">
                                            <label>Email <span class="required">*</span></label>
                                            <input type="email" id="email" placeholder="Your Email*" name="email" required="required">
                                        </p>
                                        <p class="comment-form-url">
                                            <label>Website</label>
                                            <input type="url" id="url" placeholder="Website" name="url">
                                        </p>
                                        <p class="comment-form-comment">
                                            <label>Comment</label>
                                            <textarea name="comment" id="comment" cols="45" placeholder="Your Comment..." rows="5" maxlength="65525" required="required"></textarea>
                                        </p>
                                        <p class="comment-form-cookies-consent">
                                            <input type="checkbox" value="yes" name="wp-comment-cookies-consent" id="wp-comment-cookies-consent">
                                            <label for="wp-comment-cookies-consent">Save my name, email, and website in this browser for the next time I comment.</label>
                                        </p>
                                        <p class="form-submit">
                                            <input type="submit" name="submit" id="submit" class="submit" value="Post A Comment">
                                        </p>
                                    </form>
                                </div>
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
                                <h3 class="widget-title">Popular Posts</h3>

                                <div class="item">
                                    <a href="#" class="thumb">
                                        <span class="fullimage cover bg1" role="img"></span>
                                    </a>
                                    <div class="info">
                                        <span>June 10, 2024</span>
                                        <h4 class="title usmall"><a href="#">The Data Surrounding Higher Education</a></h4>
                                    </div>

                                    <div class="clear"></div>
                                </div>

                                <div class="item">
                                    <a href="#" class="thumb">
                                        <span class="fullimage cover bg2" role="img"></span>
                                    </a>
                                    <div class="info">
                                        <span>June 21, 2024</span>
                                        <h4 class="title usmall"><a href="#">Conversion Rate the Sales Funnel Optimization</a></h4>
                                    </div>

                                    <div class="clear"></div>
                                </div>

                                <div class="item">
                                    <a href="#" class="thumb">
                                        <span class="fullimage cover bg3" role="img"></span>
                                    </a>
                                    <div class="info">
                                        <span>June 30, 2024</span>
                                        <h4 class="title usmall"><a href="#">Business Data is changing the world’s Energy</a></h4>
                                    </div>

                                    <div class="clear"></div>
                                </div>
                            </div>

                            <div class="widget widget_categories">
                                <h3 class="widget-title">Categories</h3>

                                <ul>
                                    <li><a href="#">Design <span class="post-count">(03)</span></a></li>
                                    <li><a href="#">Lifestyle <span class="post-count">(05)</span></a></li>
                                    <li><a href="#">Script <span class="post-count">(10)</span></a></li>
                                    <li><a href="#">Device <span class="post-count">(08)</span></a></li>
                                    <li><a href="#">Tips <span class="post-count">(01)</span></a></li>
                                </ul>
                            </div>

                            <div class="widget widget_tag_cloud">
                                <h3 class="widget-title">Popular Tags</h3>

                                <div class="tagcloud">
                                    <a href="#">Business <span class="tag-link-count"> (3)</span></a>
                                    <a href="#">Design <span class="tag-link-count"> (3)</span></a>
                                    <a href="#">Aike <span class="tag-link-count"> (2)</span></a>
                                    <a href="#">Fashion <span class="tag-link-count"> (2)</span></a>
                                    <a href="#">Travel <span class="tag-link-count"> (1)</span></a>
                                    <a href="#">Smart <span class="tag-link-count"> (1)</span></a>
                                    <a href="#">Marketing <span class="tag-link-count"> (1)</span></a>
                                    <a href="#">Tips <span class="tag-link-count"> (2)</span></a>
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
