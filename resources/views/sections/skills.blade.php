<!-- Skills Section -->
<section id="skills" class="section-padding" aria-labelledby="skills-title">
    <div class="container">
        <x-section-header :section="$section" />

        <div class="row g-5 mt-4">
            @foreach(['technical' => ['icon' => 'fa-code', 'label' => 'portfolio.skills.technical'], 'soft' => ['icon' => 'fa-brain', 'label' => 'portfolio.skills.soft']] as $type => $meta)
                <div class="col-lg-6" data-aos="fade-{{ $type === 'technical' ? 'right' : 'left' }}">
                    <h3 class="skills-category-title">
                        <i class="fas {{ $meta['icon'] }} me-2" aria-hidden="true"></i>
                        <span>{{ __($meta['label']) }}</span>
                    </h3>
                    @foreach($skills->where('type', $type) as $skill)
                        <div class="skill-item">
                            <div class="skill-header">
                                <span>{{ $skill->getTranslation('name', app()->getLocale()) }}</span>
                                <span class="skill-percent">{{ $skill->percent }}%</span>
                            </div>
                            <div class="skill-bar">
                                <div class="skill-progress" data-width="{{ $skill->percent }}"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>

        @if($techStack->isNotEmpty())
            <div class="tech-stack mt-5" data-aos="zoom-in">
                <div class="tech-stack-inner">
                    @foreach($techStack as $item)
                        <div class="tech-icon" title="{{ $item->title }}"><i class="{{ $item->icon_class }}"></i></div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
