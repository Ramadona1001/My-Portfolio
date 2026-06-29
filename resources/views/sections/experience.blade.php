<!-- Experience Timeline Section -->
<section id="experience" class="section-padding bg-section" aria-labelledby="experience-title">
    <div class="container">
        <x-section-header :section="$section" />

        <div class="timeline mt-5">
            @foreach($experience as $index => $item)
                <div class="timeline-item" data-aos="fade-up" data-aos-delay="{{ ($index + 1) * 100 }}">
                    <div class="timeline-dot {{ $item->type === 'education' ? 'timeline-dot-edu' : '' }}"></div>
                    <div class="timeline-content glass-card">
                        @if($item->date_display)
                            <span class="timeline-date">{{ $item->date_display }}</span>
                        @endif
                        <h3>{{ $item->getTranslation('title', app()->getLocale()) }}</h3>
                        @if($item->organization)
                            <h4>{{ $item->organization }}</h4>
                        @endif
                        <p>{{ $item->getTranslation('description', app()->getLocale()) }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
