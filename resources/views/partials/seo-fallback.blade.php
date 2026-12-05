@php
    $fallbackKey = \App\Support\Landing::currentKey();
    $fallbackPage = $fallbackKey ? \App\Support\Landing::page($fallbackKey) : null;
    $fallbackCopy = $fallbackKey === null ? null : \App\Support\Landing::copy();
@endphp
@if ($fallbackCopy)
<noscript>
    <main>
@if ($fallbackPage)
        <h1>{{ $fallbackPage['heading'] }}</h1>
        <p>{{ $fallbackPage['intro'] }}</p>
@foreach ($fallbackPage['sections'] as $section)
        <h2>{{ $section['heading'] }}</h2>
        <p>{{ $section['body'] }}</p>
@endforeach
@isset($fallbackPage['example'])
        <h2>{{ $fallbackPage['example']['heading'] }}</h2>
        <p>{{ $fallbackPage['example']['intro'] }}</p>
        <h3>{{ $fallbackPage['example']['ad_label'] }}</h3>
        <ul>
@foreach ($fallbackPage['example']['ad'] as $requirement)
            <li>{{ $requirement }}</li>
@endforeach
        </ul>
        <h3>{{ $fallbackPage['example']['facts_label'] }}</h3>
        <ul>
@foreach ($fallbackPage['example']['facts'] as $fact)
            <li>{{ $fact }}</li>
@endforeach
        </ul>
        <h3>{{ $fallbackPage['example']['lines_label'] }}</h3>
        <ul>
@foreach ($fallbackPage['example']['lines'] as $line)
            <li>{{ $line['text'] }} ({{ $fallbackPage['example'][$line['supported'] ? 'supported_label' : 'flagged_label'] }}: {{ $line['note'] }})</li>
@endforeach
        </ul>
        <p>{{ $fallbackPage['example']['outcome'] }}</p>
@endisset
@isset($fallbackPage['cta'])
        <h2>{{ $fallbackPage['cta']['heading'] }}</h2>
        <p>{{ $fallbackPage['cta']['body'] }}</p>
@endisset
@else
        <h1>{{ $fallbackCopy['home']['headline'] }} {{ $fallbackCopy['home']['headline_accent'] }}</h1>
        <p>{{ $fallbackCopy['home']['lead'] }}</p>
        <h2>{{ $fallbackCopy['ui']['how_it_works'] }}</h2>
@foreach ($fallbackCopy['steps'] as $step)
        <h3>{{ $step['title'] }}</h3>
        <p>{{ $step['description'] }}</p>
@endforeach
        <h2>{{ $fallbackCopy['ui']['questions'] }}</h2>
@foreach ($fallbackCopy['faqs'] as $faq)
        <h3>{{ $faq['question'] }}</h3>
        <p>{{ $faq['answer'] }}</p>
@endforeach
@endif
        <nav>
            <a href="{{ \App\Support\Landing::url('') }}">{{ $fallbackCopy['ui']['home'] }}</a>
            <a href="{{ \App\Support\Landing::url('cv-from-job-ad') }}">{{ $fallbackCopy['ui']['guide'] }}</a>
            <a href="{{ \App\Support\Landing::url('how-it-works') }}">{{ $fallbackCopy['ui']['how_it_works'] }}</a>
            <a href="{{ \App\Support\Landing::url('features') }}">{{ $fallbackCopy['ui']['features'] }}</a>
            <a href="{{ \App\Support\Landing::url('faq') }}">{{ $fallbackCopy['ui']['faq'] }}</a>
@foreach (\App\Support\Landing::switcher($fallbackKey) as $language)
            <a href="{{ $language['href'] }}" hreflang="{{ $language['code'] }}">{{ $language['label'] }}</a>
@endforeach
        </nav>
    </main>
</noscript>
@endif
