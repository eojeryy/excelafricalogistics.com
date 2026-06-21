@extends('layouts.app')

@section('title', 'Home | Excel Logisttics')
@section('meta_title', 'Home Delivery and Rider Dispatch | Excel Logistics')
@section('meta_description', 'Book a rider with Excel Logistics for fast local pickup and parcel delivery. Clear flat-rate pricing, simple request flow, and dependable dispatch for personal and business deliveries.')

@section('content')
    <section class="hero hero-large">
        <div class="hero-carousel" aria-hidden="true">
            <div class="hero-slide is-active">
                <img src="{{ asset('assets/img/page-banner/excel-delivery1.jpeg') }}" alt="">
            </div>
            <div class="hero-slide">
                <img src="{{ asset('assets/img/page-banner/excel-delivery2.jpg') }}" alt="">
            </div>
            <div class="hero-slide">
                <img src="{{ asset('assets/img/page-banner/excel-delivery4.jpeg') }}" alt="">
            </div>
        </div>

        <a class="hero-floating-cta" href="{{ route('delivery-requests.create') }}">Request a Rider</a>
        <div class="hero-controls">
            <button class="hero-control" type="button" data-hero-prev aria-label="Previous slide">&#10094;</button>
            <button class="hero-control" type="button" data-hero-next aria-label="Next slide">&#10095;</button>
        </div>

        <div class="hero-large-content">
            <div class="hero-caption is-active">
                <h1>Home Delivery Made Simple</h1>
                <p>Request a rider in minutes. Tell us what you are sending, where to pick it up, and where to deliver it. Every request uses a flat delivery fee so pricing stays clear.</p>
            </div>
            <div class="hero-caption">
                <h1>Fast Pickup. Safe Dropoff.</h1>
                <p>From documents to business packages, Excel Logisttics connects you with a rider quickly and delivers to your destination with clear status flow.</p>
            </div>
            <div class="hero-caption">
                <h1>Flat Rate You Can Trust</h1>
                <p>Every home delivery request uses one transparent fee of N2,500, giving you predictable pricing and a smoother request experience.</p>
            </div>
        </div>
    </section>

    <div class="grid">
        <section class="page-card">
            <h2>Request a Rider</h2>
            <p class="muted">Use the new dedicated request page for a cleaner booking flow.</p>
            <div class="rate">Flat rate: <strong>N2,500</strong></div>
            <a class="btn" href="{{ route('delivery-requests.create') }}">Open Request Form</a>
        </section>

        <section class="page-card">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 1rem; flex-wrap: wrap;">
                <div>
                    <h2 style="margin-bottom: 0.35rem;">Why Customers Use Excel Logisttics</h2>
                    <p class="muted" style="margin: 0;">Built for speed, clarity, and easy order tracking.</p>
                </div>
                <span style="background: #eaf2ff; color: #0f3f8e; border: 1px solid #c7dcfb; border-radius: 999px; padding: 0.35rem 0.7rem; font-weight: 700; font-size: 0.85rem;">Flat Rate: N2,500</span>
            </div>

            <div class="grid grid-2" style="margin-top: 1rem;">
                <div style="background: #f8fbff; border: 1px solid var(--border); border-radius: 12px; padding: 0.9rem;">
                    <h3 style="margin: 0 0 0.55rem;">Core Benefits</h3>
                    <ul class="list">
                        <li>One fixed delivery price for home delivery orders.</li>
                        <li>Fast rider dispatch after request submission.</li>
                        <li>Simple process: package details, pickup, and dropoff.</li>
                        <li>Instant request reference after submission.</li>
                    </ul>
                </div>

                <div style="background: #f8fbff; border: 1px solid var(--border); border-radius: 12px; padding: 0.9rem;">
                    <h3 style="margin: 0 0 0.55rem;">What Can Be Delivered?</h3>
                    <ul class="list">
                        <li>Documents and parcels.</li>
                        <li>Small business orders.</li>
                        <li>Personal pickups and dropoffs.</li>
                    </ul>
                </div>
            </div>

            <div style="margin-top: 1rem; padding: 0.9rem; border-radius: 12px; border: 1px solid #d7e8ff; background: #edf4ff;">
                <h3 style="margin: 0 0 0.35rem;">Admin and Rider Assignment</h3>
                <p class="muted" style="margin: 0 0 0.75rem;">Rider assignment logic and admin dashboard for incoming requests are now active.</p>
                <a class="btn" href="{{ route('admin.requests.index') }}">Open Admin Dashboard</a>
            </div>
        </section>

        <section class="page-card">
            <div style="display: flex; justify-content: space-between; align-items: center; gap: 1rem; flex-wrap: wrap; margin-bottom: 0.7rem;">
                <h2 style="margin: 0;">Latest From Our Blog</h2>
                <a class="btn" href="{{ route('blog.index') }}">View All Blog Posts</a>
            </div>

            @if (($blogs ?? collect())->isEmpty())
                <p class="muted">No blog post has been published yet.</p>
            @else
                <div class="blog-grid">
                    @foreach ($blogs as $blog)
                        <article class="blog-card">
                            <img
                                class="blog-card-image"
                                src="{{ $blog->image_path ? asset('storage/'.$blog->image_path) : asset('assets/img/blog/blog1.jpg') }}"
                                alt="{{ $blog->title }}"
                            >
                            <div class="blog-card-body">
                                <h3 class="blog-card-title">{{ $blog->title }}</h3>
                                <p class="muted">{{ $blog->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($blog->content), 120) }}</p>
                                <a href="{{ route('blog.show', $blog) }}">Read details</a>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    </div>

    <script>
        (() => {
            const hero = document.querySelector('.hero-large');
            if (!hero) return;

            const slides = Array.from(hero.querySelectorAll('.hero-slide'));
            const captions = Array.from(hero.querySelectorAll('.hero-caption'));
            const nextBtn = hero.querySelector('[data-hero-next]');
            const prevBtn = hero.querySelector('[data-hero-prev]');
            if (!slides.length || slides.length !== captions.length) return;

            let current = 0;
            let timerId = null;

            const show = (index) => {
                current = (index + slides.length) % slides.length;
                slides.forEach((slide, idx) => slide.classList.toggle('is-active', idx === current));
                captions.forEach((cap, idx) => cap.classList.toggle('is-active', idx === current));
            };

            const startAuto = () => {
                clearInterval(timerId);
                timerId = setInterval(() => show(current + 1), 5000);
            };

            nextBtn?.addEventListener('click', () => {
                show(current + 1);
                startAuto();
            });

            prevBtn?.addEventListener('click', () => {
                show(current - 1);
                startAuto();
            });

            startAuto();
        })();
    </script>
@endsection
