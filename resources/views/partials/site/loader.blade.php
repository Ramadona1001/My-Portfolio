@if(($siteSettings ?? null)?->loaderEnabled() ?? true)
<!-- Loading Screen — Ramadona Tech Theme -->
<div id="loader" class="loader-screen" aria-hidden="true" aria-label="Loading portfolio">
    <div class="loader-tech-grid" aria-hidden="true"></div>
    <div class="loader-scan-line" aria-hidden="true"></div>
    <div class="loader-content">
        <p class="loader-tag">{{ ($siteSettings ?? null)?->loaderText('loader_tag', 'portfolio.loader.init') ?? __('portfolio.loader.init') }}</p>
        <div class="loader-orbit-ring" aria-hidden="true">
            <span class="loader-orbit-icon"><i class="fas fa-code"></i></span>
            <span class="loader-orbit-icon"><i class="fab fa-js-square"></i></span>
            <span class="loader-orbit-icon"><i class="fab fa-react"></i></span>
            <span class="loader-orbit-icon"><i class="fas fa-terminal"></i></span>
        </div>
        <h1 class="loader-brand" id="loaderBrand" aria-label="{{ ($siteSettings ?? null)?->loaderText('loader_brand', 'portfolio.loader.brand') ?? 'Ramadona' }}">
            @php
                $loaderBrand = ($siteSettings ?? null)?->loaderText('loader_brand', 'portfolio.loader.brand') ?? 'Ramadona';
            @endphp
            @foreach(preg_split('//u', $loaderBrand, -1, PREG_SPLIT_NO_EMPTY) as $char)
                <span class="loader-char">{{ $char === ' ' ? "\u{00A0}" : $char }}</span>
            @endforeach
        </h1>
        <div class="loader-brackets" aria-hidden="true">&lt;<span>/</span>&gt;</div>
        <div class="loader-bar">
            <div class="loader-progress" id="loaderProgressBar"></div>
        </div>
        <p class="loader-status" id="loaderStatus">{{ ($siteSettings ?? null)?->loaderText('loader_status', 'portfolio.loader.status') ?? __('portfolio.loader.status') }}</p>
    </div>
</div>
@endif
