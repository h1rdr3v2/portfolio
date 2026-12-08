@php
    $site = config('site');
    /** The names that are not simply their key with a capital. */
    $labels = ['github' => 'GitHub', 'linkedin' => 'LinkedIn'];
@endphp

{{-- Where else to find me, as words: the profiles from the site config, then the résumé. --}}
<ul {{ $attributes->class('social') }}>
    @foreach ($site['socials'] as $social)
        <li>
            <a href="{{ $social['url'] }}" @unless (str_starts_with($social['url'], 'mailto:')) target="_blank" rel="noopener noreferrer" @endunless>{{ $labels[$social['name']] ?? Str::ucfirst($social['name']) }}</a>
        </li>
    @endforeach
    <li><a href="{{ $site['resume_url'] }}" download>Résumé</a></li>
</ul>
