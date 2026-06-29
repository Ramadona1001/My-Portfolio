@props(['items' => []])

<div class="container detail-breadcrumb" data-aos="fade-up">
    <nav aria-label="Breadcrumb">
        <ol>
            @foreach($items as $item)
                @if($loop->last)
                    <li aria-current="page">{{ $item['label'] }}</li>
                @else
                    <li><a href="{{ $item['url'] }}">{{ $item['label'] }}</a></li>
                @endif
            @endforeach
        </ol>
    </nav>
</div>
