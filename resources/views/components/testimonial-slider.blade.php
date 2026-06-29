@props(['testimonials'])

<div class="testimonial-slider-wrapper mt-5" data-aos="fade-up">
    <div class="testimonial-slider" id="testimonialSlider" aria-live="polite">
        <div class="testimonial-track">
            @foreach($testimonials as $index => $testimonial)
                @php $locale = app()->getLocale(); @endphp
                <div class="testimonial-slide {{ $index === 0 ? 'active' : '' }}">
                    <blockquote class="testimonial-card glass-card">
                        <div class="testimonial-rating" aria-label="{{ $testimonial->rating }} out of 5 stars">
                            @for($i = 0; $i < $testimonial->rating; $i++)
                                <i class="fas fa-star"></i>
                            @endfor
                        </div>
                        <p class="testimonial-text">{{ $testimonial->getTranslation('quote', $locale) }}</p>
                        <footer class="testimonial-author">
                            <img src="{{ media_url($testimonial, 'avatar', $testimonial->author_image, 'thumb') }}" alt="{{ $testimonial->author_name }}" width="60" height="60" loading="lazy">
                            <div>
                                <cite>{{ $testimonial->author_name }}</cite>
                                <span>{{ $testimonial->getTranslation('author_role', $locale) }}</span>
                            </div>
                        </footer>
                    </blockquote>
                </div>
            @endforeach
        </div>
    </div>
    <div class="testimonial-controls">
        <button class="testimonial-btn prev" id="testimonialPrev" aria-label="Previous testimonial"><i class="fas fa-chevron-left"></i></button>
        <div class="testimonial-dots" id="testimonialDots" role="tablist" aria-label="Testimonial navigation"></div>
        <button class="testimonial-btn next" id="testimonialNext" aria-label="Next testimonial"><i class="fas fa-chevron-right"></i></button>
    </div>
</div>
