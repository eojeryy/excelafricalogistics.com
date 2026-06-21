<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\Admin\DeliveryRequestAdminController;
use App\Http\Controllers\Admin\NewsletterSubscriptionController as AdminNewsletterSubscriptionController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\DeliveryRequestController;
use App\Http\Controllers\NewsletterSubscriptionController;
use App\Http\Controllers\RiderTrackingController;
use App\Models\Blog;
use Illuminate\Http\Response as HttpResponse;
use Illuminate\Support\Facades\Route;

Route::get('/', [DeliveryRequestController::class, 'index'])->name('home');
Route::get('/index', [DeliveryRequestController::class, 'index'])->name('index');
Route::get('/request-rider', [DeliveryRequestController::class, 'create'])->name('delivery-requests.create');
Route::post('/delivery-requests', [DeliveryRequestController::class, 'store'])->name('delivery-requests.store');

Route::view('/about', 'about')->name('about');
Route::view('/services', 'services')->name('services');
Route::get('/services/all', function () {
    $services = [
        [
            'icon' => 'bx bxs-ship',
            'title' => 'Food Delivery',
            'summary' => 'Fast and hygienic food dispatch for restaurants, vendors, and customers who need meals delivered fresh and on time.',
            'details' => [
                'Restaurant and vendor pickup coordination.',
                'Fresh meal dispatch with prompt last-mile delivery.',
                'Suitable for daily food orders, office lunch runs, and customer deliveries.',
            ],
        ],
        [
            'icon' => 'bx bxs-truck',
            'title' => 'Courier Delivery',
            'summary' => 'Reliable parcel pickup and drop-off service for documents, small packages, and urgent business deliveries across town.',
            'details' => [
                'Doorstep pickup for documents and parcels.',
                'Clear handoff from sender to receiver.',
                'Well-suited for personal packages and time-sensitive business movement.',
            ],
        ],
        [
            'icon' => 'bx bx-transfer',
            'title' => 'Laundry Delivery',
            'summary' => 'Convenient laundry pickup and return service that helps homes and busy professionals save time without stress.',
            'details' => [
                'Scheduled pickup and return delivery support.',
                'Useful for households, hostels, and busy working professionals.',
                'Built around convenience and predictable turnaround.',
            ],
        ],
        [
            'icon' => 'bx bxs-ship',
            'title' => 'Food Delivery for Businesses',
            'summary' => 'We support food businesses with dependable rider coordination for quick customer delivery and repeat satisfaction.',
            'details' => [
                'Helps food brands handle peak order periods.',
                'Supports rider coordination for repeated daily dispatch.',
                'Improves customer satisfaction with faster fulfillment.',
            ],
        ],
        [
            'icon' => 'bx bxs-truck',
            'title' => 'Secure Courier Handling',
            'summary' => 'Secure handling and prompt movement of personal and commercial items with clear communication from pickup to destination.',
            'details' => [
                'Focused on careful movement of sensitive items.',
                'Works for both individual and commercial dispatch needs.',
                'Built around pickup-to-destination visibility and reliability.',
            ],
        ],
        [
            'icon' => 'bx bx-transfer',
            'title' => 'Door-to-Door Laundry Logistics',
            'summary' => 'A smooth door-to-door laundry logistics option designed for convenience, careful handling, and timely return delivery.',
            'details' => [
                'Supports repeat laundry transport needs.',
                'Designed for careful item handling from pickup to return.',
                'Makes routine laundry movement easier for customers and providers.',
            ],
        ],
    ];

    return view('services-accordion', [
        'services' => $services,
    ]);
})->name('services.accordion');
Route::view('/contact', 'contact')->name('contact');
Route::view('/got', 'got')->name('got');
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{blog}', [BlogController::class, 'show'])->name('blog.show');
Route::post('/newsletter-subscriptions', [NewsletterSubscriptionController::class, 'store'])->name('newsletter-subscriptions.store');

Route::get('/sitemap.xml', function () {
    $urls = [
        [
            'loc' => route('home'),
            'lastmod' => now()->toAtomString(),
            'changefreq' => 'daily',
            'priority' => '1.0',
        ],
        [
            'loc' => route('delivery-requests.create'),
            'lastmod' => now()->toAtomString(),
            'changefreq' => 'weekly',
            'priority' => '0.9',
        ],
        [
            'loc' => route('services'),
            'lastmod' => now()->toAtomString(),
            'changefreq' => 'weekly',
            'priority' => '0.8',
        ],
        [
            'loc' => route('about'),
            'lastmod' => now()->toAtomString(),
            'changefreq' => 'monthly',
            'priority' => '0.7',
        ],
        [
            'loc' => route('contact'),
            'lastmod' => now()->toAtomString(),
            'changefreq' => 'monthly',
            'priority' => '0.7',
        ],
        [
            'loc' => route('blog.index'),
            'lastmod' => now()->toAtomString(),
            'changefreq' => 'weekly',
            'priority' => '0.8',
        ],
    ];

    $blogs = Blog::query()
        ->where('is_published', true)
        ->latest('updated_at')
        ->get()
        ->map(fn (Blog $blog) => [
            'loc' => route('blog.show', $blog),
            'lastmod' => optional($blog->updated_at)->toAtomString() ?? optional($blog->published_at)->toAtomString(),
            'changefreq' => 'monthly',
            'priority' => '0.6',
        ]);

    return response()
        ->view('sitemap', ['urls' => array_merge($urls, $blogs->all())])
        ->header('Content-Type', 'application/xml');
})->name('sitemap');

Route::get('/rider/takeoff/{deliveryRequest}/{token}', [RiderTrackingController::class, 'showTakeoff'])->name('rider.takeoff');
Route::post('/rider/takeoff/{deliveryRequest}/{token}/start', [RiderTrackingController::class, 'startTakeoff'])->name('rider.takeoff.start');
Route::post('/rider/takeoff/{deliveryRequest}/{token}/location', [RiderTrackingController::class, 'updateLocation'])->name('rider.takeoff.location');

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::middleware('guest')->group(function (): void {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
        Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
        Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
    });

    Route::middleware('admin.auth')->group(function (): void {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/requests', [DeliveryRequestAdminController::class, 'index'])->name('requests.index');
        Route::patch('/requests/{deliveryRequest}/assign', [DeliveryRequestAdminController::class, 'assign'])->name('requests.assign');
        Route::get('/newsletter-subscriptions', [AdminNewsletterSubscriptionController::class, 'index'])->name('newsletter-subscriptions.index');
        Route::resource('blogs', AdminBlogController::class)->except(['show']);
    });
});
