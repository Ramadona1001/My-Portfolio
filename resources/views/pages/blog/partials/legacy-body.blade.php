@php $locale = app()->getLocale(); @endphp

@if($post->getTranslation('heading_1', $locale))
    <h2>{{ $post->getTranslation('heading_1', $locale) }}</h2>
@endif

@foreach(['paragraph_1', 'paragraph_2'] as $paragraph)
    @if($post->getTranslation($paragraph, $locale))
        <p>{{ $post->getTranslation($paragraph, $locale) }}</p>
    @endif
@endforeach

@if($post->getTranslation('heading_2', $locale))
    <h2>{{ $post->getTranslation('heading_2', $locale) }}</h2>
@endif

@if($post->getTranslation('paragraph_3', $locale))
    <p>{{ $post->getTranslation('paragraph_3', $locale) }}</p>
@endif

@if(collect(['list_item_1', 'list_item_2', 'list_item_3'])->some(fn ($item) => $post->getTranslation($item, $locale)))
    <ul>
        @foreach(['list_item_1', 'list_item_2', 'list_item_3'] as $item)
            @if($post->getTranslation($item, $locale))
                <li>{{ $post->getTranslation($item, $locale) }}</li>
            @endif
        @endforeach
    </ul>
@endif

@if($post->getTranslation('quote', $locale))
    <blockquote>{{ $post->getTranslation('quote', $locale) }}</blockquote>
@endif

@if($post->getTranslation('paragraph_4', $locale))
    <p>{{ $post->getTranslation('paragraph_4', $locale) }}</p>
@endif