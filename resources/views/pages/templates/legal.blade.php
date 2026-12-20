@extends('layouts.detail')

@section('main')
    @php
        $locale = app()->getLocale();
        $title = $page->getTranslation('title', $locale);
        $legal = prepare_legal_page_content($page->getTranslation('content', $locale) ?? '');
    @endphp

    <section class="legal-page-hero">
        <div class="legal-page-hero-glow" aria-hidden="true"></div>
        <div class="container">
            @include('partials.detail.breadcrumb', [
                'container' => false,
                'items' => [
                    ['url' => localized_url('/'), 'label' => __('portfolio.nav.home'), 'icon' => 'home'],
                    ['label' => $title],
                ],
            ])

            <div class="legal-page-hero-content" data-aos="fade-up">
                <span class="section-badge">{{ __('portfolio.legal.badge') }}</span>
                <h1 class="legal-page-title">{{ $title }}</h1>

                @if($legal['updated'])
                    <p class="legal-page-meta">
                        <i class="far fa-calendar-check" aria-hidden="true"></i>
                        <span>{{ __('portfolio.legal.updated') }}: {{ $legal['updated'] }}</span>
                    </p>
                @endif
            </div>
        </div>
    </section>

    <section class="legal-page-body">
        <div class="container">
            <div class="legal-page-layout">
                @if(count($legal['toc']) > 0)
                    <aside class="legal-page-nav" data-aos="fade-right">
                        <div class="legal-page-nav-card glass-card">
                            <h2 class="legal-page-nav-title">{{ __('portfolio.legal.onThisPage') }}</h2>
                            <nav aria-label="{{ __('portfolio.legal.onThisPage') }}">
                                <ul class="legal-page-toc">
                                    @foreach($legal['toc'] as $item)
                                        <li>
                                            <a href="#{{ $item['id'] }}">{{ $item['label'] }}</a>
                                        </li>
                                    @endforeach
                                </ul>
                            </nav>
                            <a href="{{ localized_url('/#contact') }}" class="btn btn-outline-light btn-sm legal-page-nav-cta">
                                {{ __('portfolio.legal.contact') }}
                            </a>
                        </div>
                    </aside>
                @endif

                <article class="legal-page-content glass-card legal-prose" data-aos="fade-up">
                    {!! $legal['content'] !!}
                </article>
            </div>
        </div>
    </section>

    <section class="legal-page-cta">
        <div class="container">
            <div class="legal-page-cta-box glass-card" data-aos="zoom-in">
                <div>
                    <h2>{{ __('portfolio.legal.questionsTitle') }}</h2>
                    <p>{{ __('portfolio.legal.questionsDesc') }}</p>
                </div>
                <div class="legal-page-cta-actions">
                    <a href="{{ localized_url('/#contact') }}" class="btn btn-primary btn-glow">{{ __('portfolio.legal.contact') }}</a>
                    <a href="{{ localized_url('/') }}" class="btn btn-outline-light">{{ __('portfolio.legal.backHome') }}</a>
                </div>
            </div>
        </div>
    </section>

    @include('partials.detail.footer', ['type' => 'project', 'activeSection' => 'contact', 'profileName' => $profileName ?? null])
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.legal-page-toc a').forEach((link) => {
        link.addEventListener('click', (event) => {
            const target = document.querySelector(link.getAttribute('href'));

            if (!target) {
                return;
            }

            event.preventDefault();
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            history.replaceState(null, '', link.getAttribute('href'));
        });
    });
</script>
@endpush
