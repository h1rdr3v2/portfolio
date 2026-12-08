@props([
    'title' => null,
    'description' => null,
    'image' => null,
    'type' => 'website',
    'publishedAt' => null,
    /** The bar of page links: 'top' (there from the start), 'late' (drops in once the homepage's market has scrolled away), or 'none'. */
    'nav' => 'top',
    /** Whether the closing block and the name-and-email prompt end the page. Error pages go without. */
    'footer' => true,
])

@php
    $site = config('site');
    $pageTitle = $title ? $title.' · '.$site['name'] : $site['name'].' · '.$site['role'];
    $pageDescription = $description ?? $site['description'];
    $pageImage = url($image ?? $site['og_image']);
    $canonical = url()->current();
@endphp
<!DOCTYPE html>
<html lang="en" class="antialiased">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    <meta name="author" content="{{ $site['name'] }}">
    <link rel="canonical" href="{{ $canonical }}">
    <meta name="theme-color" content="#f4f1ea">

    <meta property="og:type" content="{{ $type }}">
    <meta property="og:site_name" content="{{ $site['name'] }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:locale" content="en_NG">
    <meta property="og:image" content="{{ $pageImage }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="{{ $site['name'] }}">
    @if ($publishedAt)
        <meta property="article:published_time" content="{{ $publishedAt }}">
    @endif

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $pageDescription }}">
    <meta name="twitter:creator" content="{{ '@'.$site['handle'] }}">
    <meta name="twitter:image" content="{{ $pageImage }}">

    <link rel="icon" type="image/png" sizes="32x32" href="/icons/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/icons/favicon-16x16.png">
    <link rel="apple-touch-icon" sizes="180x180" href="/icons/apple-icon-180x180.png">
    <link rel="manifest" href="/manifest.json">
    <link rel="alternate" type="application/rss+xml" title="{{ $site['name'] }} · blog" href="{{ route('feed') }}">
    <link rel="sitemap" type="application/xml" href="{{ route('sitemap') }}">

    {{-- Who this site is about, for search engines' knowledge cards. --}}
    <script type="application/ld+json">{!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'Person',
        'name' => $site['name'],
        'url' => url('/'),
        'image' => url($site['photo']),
        'jobTitle' => $site['role'],
        'email' => $site['email'],
        'address' => ['@type' => 'PostalAddress', 'addressLocality' => 'Umuahia', 'addressCountry' => 'NG'],
        'sameAs' => collect($site['socials'])->pluck('url')->reject(fn ($url) => str_starts_with($url, 'mailto:'))->values()->all(),
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>

    {{-- Runs before first paint: `motion` is what lets the stylesheet hold things back to reveal them,
         so it is only set when scripts run and the reader has not asked for less movement. --}}
    <script>
        if (! window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            document.documentElement.classList.add('motion');
        }
    </script>

    @livewireStyles
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
{{-- `x-data` makes the whole page one Alpine tree, which is what lets `x-reveal` work on any element. --}}
<body x-data class="bg-background text-foreground">
    @if ($nav !== 'none')
        <x-site.nav :late="$nav === 'late'" />
    @endif

    <main>
        {{ $slot }}
    </main>

    @if ($footer)
        <x-site.footer />
        <livewire:lead-prompt />
    @endif

    @livewireScriptConfig
</body>
</html>
