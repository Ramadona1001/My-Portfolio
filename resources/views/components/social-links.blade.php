@props(['links', 'context' => 'hero'])

<div class="{{ $context === 'hero' ? 'hero-social' : ($context === 'contact' ? 'social-links' : 'footer-social') }}">
    @foreach($links as $link)
        <a href="{{ $link->url }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $link->platform }}">
            <i class="{{ $link->icon_class }}"></i>
        </a>
    @endforeach
</div>
