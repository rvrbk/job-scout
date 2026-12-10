<!doctype html>
<html lang="{{ $language->value }}">
<head>
    <meta charset="utf-8">
    <title>{{ $name }}</title>
    <style>@include('pdf.styles')</style>
</head>
<body class="style-{{ $style }} font-{{ $font }}">
    @include('pdf.header')

    @if ($summary)
        <p class="summary">{{ $summary }}</p>
    @endif

    @if ($about)
        <h2>{{ $language->term('about') }}</h2>
        <p class="summary">{{ $about }}</p>
    @endif

    @if (count($experience))
        <h2>{{ $language->term('experience') }}</h2>
        @foreach ($experience as $entry)
            <div class="entry">
                <div class="entry-head">
                    @if ($entry['period'])<span class="period">{{ $entry['period'] }}</span>@endif
                    <span class="entry-title">@if ($entry['url'])<a href="{{ $entry['url'] }}">{{ $entry['title'] }}</a>@else{{ $entry['title'] }}@endif</span>@if ($entry['organization']) <span class="muted">&middot;</span> <span class="entry-org">{{ $entry['organization'] }}</span>@endif
                </div>
                <ul>
                    @foreach ($entry['bullets'] as $bullet)
                        <li>{{ $bullet['text'] }}@if ($bullet['url']) <a href="{{ $bullet['url'] }}">{{ $language->term('source') }}</a>@endif</li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    @endif

    @if (count($skills))
        <h2>{{ $language->term('skills') }}</h2>
        <div>
            @foreach ($skills as $skill)<span class="chip">{{ $skill }}</span> @endforeach
        </div>
    @endif

    @if (count($credentials))
        <h2>{{ $language->term('education') }}</h2>
        @foreach ($credentials as $credential)
            <div class="credential">
                @if ($credential['period'])<span class="period">{{ $credential['period'] }}</span>@endif
                <strong>@if ($credential['url'])<a href="{{ $credential['url'] }}">{{ $credential['title'] }}</a>@else{{ $credential['title'] }}@endif</strong>@if ($credential['organization']) <span class="muted">&middot; {{ $credential['organization'] }}</span>@endif
            </div>
        @endforeach
    @endif
</body>
</html>
