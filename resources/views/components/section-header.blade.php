@props(['section'])

@php
    $locale = app()->getLocale();
    $badge = $section?->getTranslation('badge', $locale, false) ?: null;
    $title = $section?->getTranslation('title', $locale, false) ?: null;
    $subtitle = $section?->getTranslation('subtitle', $locale, false) ?: null;
@endphp

@if($badge || $title || $subtitle)
    <div class="section-header text-center" data-aos="fade-up">
        @if($badge)
            <span class="section-badge">{{ $badge }}</span>
        @endif
        @if($title)
            <h2 class="section-title">{{ $title }}</h2>
        @endif
        @if($subtitle)
            <p class="section-subtitle">{{ $subtitle }}</p>
        @endif
    </div>
@endif
