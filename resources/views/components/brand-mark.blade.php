@if(($siteSettings ?? null)?->useLogo() && ($logoUrl = ($siteSettings ?? null)?->logoUrl()))
    <img src="{{ $logoUrl }}" alt="{{ $profileName ?? config('app.name') }}" class="brand-logo-img" height="40">
@else
    <span class="brand-icon">{{ $brandInitials ?? 'AM' }}</span>
    <span class="brand-text">{!! $brandHtml ?? 'Alex<span class="gradient-text">Morgan</span>' !!}</span>
@endif
