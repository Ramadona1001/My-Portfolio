@props(['statistics'])

<div class="row stats-row g-4 mt-5">
    @foreach($statistics as $index => $stat)
        <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="{{ ($index + 1) * 100 }}">
            <div class="stat-card glass-card text-center">
                @if($stat->icon)
                    <div class="stat-icon"><i class="{{ $stat->icon }}" aria-hidden="true"></i></div>
                @endif
                <span class="stat-number" data-count="{{ $stat->value }}">0</span>
                @if($stat->suffix)
                    <span class="stat-suffix">{{ $stat->suffix }}</span>
                @endif
                <p class="stat-label">{{ $stat->getTranslation('label', app()->getLocale()) }}</p>
            </div>
        </div>
    @endforeach
</div>
