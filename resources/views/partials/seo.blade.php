@php
    $siteName = $siteName ?? 'Excel Logistics';
    $metaTitle = trim($title ?? $siteName);
    $metaDescription = trim($description ?? 'Excel Logistics handles local pickup and delivery requests with clear pricing, fast rider assignment, and reliable parcel delivery.');
    $metaCanonical = $canonical ?? url()->current();
    $metaRobots = $robots ?? 'index,follow';
    $metaType = $type ?? 'website';
    $metaImage = $image ?? asset('assets/img/logo/excellogistics-logo1.png');
    $metaKeywords = $keywords ?? 'logistics, delivery service, rider dispatch, parcel delivery, home delivery, Lagos logistics';
    $jsonLd = $jsonLd ?? [
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => $siteName,
        'url' => url('/'),
        'logo' => asset('assets/img/logo/excellogistics-logo1.png'),
        'telephone' => '+2348030593529',
        'sameAs' => [],
    ];
@endphp
<title>{{ $metaTitle }}</title>
<meta name="description" content="{{ $metaDescription }}">
<meta name="keywords" content="{{ $metaKeywords }}">
<meta name="robots" content="{{ $metaRobots }}">
<meta name="author" content="{{ $siteName }}">
<meta name="theme-color" content="#9556E1">
<link rel="canonical" href="{{ $metaCanonical }}">
<meta property="og:site_name" content="{{ $siteName }}">
<meta property="og:title" content="{{ $metaTitle }}">
<meta property="og:description" content="{{ $metaDescription }}">
<meta property="og:type" content="{{ $metaType }}">
<meta property="og:url" content="{{ $metaCanonical }}">
<meta property="og:image" content="{{ $metaImage }}">
<meta property="og:locale" content="en_NG">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $metaTitle }}">
<meta name="twitter:description" content="{{ $metaDescription }}">
<meta name="twitter:image" content="{{ $metaImage }}">
<script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
