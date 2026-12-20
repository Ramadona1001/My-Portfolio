@props(['seo' => []])

<title>{{ $seo['title'] ?? config('app.name') }}</title>
<meta name="description" content="{{ $seo['description'] ?? '' }}">
<meta name="keywords" content="{{ $seo['keywords'] ?? '' }}">
<meta name="author" content="{{ config('app.name') }}">
<meta name="robots" content="{{ $seo['robots'] ?? 'index, follow' }}">
<link rel="canonical" href="{{ $seo['canonical'] ?? url()->current() }}">

<meta property="og:type" content="website">
<meta property="og:url" content="{{ $seo['canonical'] ?? url()->current() }}">
<meta property="og:title" content="{{ $seo['og_title'] ?? $seo['title'] ?? config('app.name') }}">
<meta property="og:description" content="{{ $seo['og_description'] ?? $seo['description'] ?? '' }}">
<meta property="og:image" content="{{ $seo['og_image'] ?? asset('assets/images/og-image.jpg') }}">
<meta property="og:locale" content="{{ app()->getLocale() === 'ar' ? 'ar_SA' : 'en_US' }}">
<meta property="og:locale:alternate" content="{{ app()->getLocale() === 'ar' ? 'en_US' : 'ar_SA' }}">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $seo['twitter_title'] ?? $seo['title'] ?? config('app.name') }}">
<meta name="twitter:description" content="{{ $seo['twitter_description'] ?? $seo['description'] ?? '' }}">
<meta name="twitter:image" content="{{ $seo['twitter_image'] ?? $seo['og_image'] ?? asset('assets/images/og-image.jpg') }}">

@if(!empty($seo['hreflang']) && is_array($seo['hreflang']))
    @foreach($seo['hreflang'] as $localeCode => $href)
        <link rel="alternate" hreflang="{{ $localeCode }}" href="{{ $href }}">
    @endforeach
    @if(!empty($seo['hreflang']['en']))
        <link rel="alternate" hreflang="x-default" href="{{ $seo['hreflang']['en'] }}">
    @endif
@else
    @foreach(LaravelLocalization::getSupportedLanguagesKeys() as $localeCode)
        @if($localeCode !== app()->getLocale())
            <link rel="alternate" hreflang="{{ $localeCode }}" href="{{ localized_url(request()->path(), $localeCode) }}">
        @endif
    @endforeach
@endif
