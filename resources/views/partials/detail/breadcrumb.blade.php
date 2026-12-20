@props([
    'items' => [],
    'variant' => 'default',
    'container' => true,
])

@php
    $variantClass = $variant === 'glass' ? 'detail-breadcrumb--glass' : '';
@endphp

@if($container)
    <div class="container detail-breadcrumb-wrap">
@endif

<nav class="detail-breadcrumb {{ $variantClass }}" aria-label="{{ __('portfolio.breadcrumb.label') }}">
    <ol itemscope itemtype="https://schema.org/BreadcrumbList">
        @foreach($items as $item)
            <li
                itemprop="itemListElement"
                itemscope
                itemtype="https://schema.org/ListItem"
                @if($loop->last) aria-current="page" @endif
            >
                @if($loop->last)
                    <span class="detail-breadcrumb-current" itemprop="name">{{ $item['label'] }}</span>
                @else
                    <a href="{{ $item['url'] }}" itemprop="item">
                        @if(! empty($item['icon']))
                            <i class="fas fa-{{ $item['icon'] }}" aria-hidden="true"></i>
                        @endif
                        <span itemprop="name">{{ $item['label'] }}</span>
                    </a>
                @endif
                <meta itemprop="position" content="{{ $loop->iteration }}">
            </li>
        @endforeach
    </ol>
</nav>

@if($container)
    </div>
@endif