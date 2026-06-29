@if($mainMenuItems->isNotEmpty())
    @foreach($mainMenuItems as $item)
        <li class="nav-item">
            <a class="nav-link" href="{{ menu_url($item->url) }}" @if($item->open_in_new_tab) target="_blank" rel="noopener" @endif>
                @if($item->icon)
                    <i class="{{ $item->icon }} me-1" aria-hidden="true"></i>
                @endif
                {{ $item->getTranslation('label', app()->getLocale()) }}
            </a>
        </li>
    @endforeach
@else
    <li class="nav-item"><a class="nav-link" href="{{ localized_url('/#hero') }}">{{ __('portfolio.nav.home') }}</a></li>
    <li class="nav-item"><a class="nav-link" href="{{ localized_url('/#about') }}">{{ __('portfolio.nav.about') }}</a></li>
    <li class="nav-item"><a class="nav-link" href="{{ localized_url('/#services') }}">{{ __('portfolio.nav.services') }}</a></li>
    <li class="nav-item"><a class="nav-link" href="{{ localized_url('/#skills') }}">{{ __('portfolio.nav.skills') }}</a></li>
    <li class="nav-item"><a class="nav-link" href="{{ localized_url('/#portfolio') }}">{{ __('portfolio.nav.portfolio') }}</a></li>
    <li class="nav-item"><a class="nav-link" href="{{ localized_url('/#experience') }}">{{ __('portfolio.nav.experience') }}</a></li>
    <li class="nav-item"><a class="nav-link" href="{{ localized_url('/#blog') }}">{{ __('portfolio.nav.blog') }}</a></li>
    <li class="nav-item"><a class="nav-link" href="{{ localized_url('/#contact') }}">{{ __('portfolio.nav.contact') }}</a></li>
@endif
