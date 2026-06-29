@extends('layouts.app')

@section('content')
    @include('partials.site.loader')

    <div id="scroll-progress" class="scroll-progress" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" aria-label="Page scroll progress"></div>

    @include('partials.site.nav', [
        'profileName' => $profileName,
        'brandInitials' => $brandInitials,
        'brandHtml' => $brandHtml,
    ])

    <main>
        @foreach($sections as $section)
            @if($section->is_enabled && view()->exists('sections.'.$section->key))
                @include('sections.'.$section->key, [
                    'section' => $section,
                    'profile' => $profile,
                    'profileHighlights' => $profileHighlights,
                    'heroStats' => $heroStats,
                    'heroTypingPhrases' => $heroTypingPhrases,
                    'heroSocialLinks' => $heroSocialLinks,
                    'contactSocialLinks' => $contactSocialLinks,
                    'footerSocialLinks' => $footerSocialLinks,
                    'statistics' => $statistics,
                    'services' => $services,
                    'skills' => $skills,
                    'techStack' => $techStack,
                    'projects' => $projects,
                    'testimonials' => $testimonials,
                    'experience' => $experience,
                    'pricingPlans' => $pricingPlans,
                    'posts' => $posts,
                    'settings' => $settings,
                ])
            @endif
        @endforeach
    </main>

    @include('partials.site.footer', [
        'profile' => $profile,
        'profileName' => $profileName,
        'brandInitials' => $brandInitials,
        'brandHtml' => $brandHtml,
        'footerSocialLinks' => $footerSocialLinks,
        'services' => $services,
    ])

    @include('partials.site.mobile-nav')

    <button id="backToTop" class="back-to-top" aria-label="Back to top"><i class="fas fa-arrow-up"></i></button>
@endsection

@push('scripts')
<script>
    window.HERO_TYPING_PHRASES = {
        en: @json($heroTypingPhrases->map(fn ($p) => $p->getTranslation('phrase', 'en'))->values()),
        ar: @json($heroTypingPhrases->map(fn ($p) => $p->getTranslation('phrase', 'ar'))->values()),
    };
</script>
@endpush
