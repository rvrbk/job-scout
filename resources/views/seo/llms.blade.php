# {!! $name !!}

> {!! $copy['llms']['summary'] !!}

{!! $name !!} is a web application by verbeek.ug. It is a private, login-only tool: the public pages are the landing page and the guides listed below, and signed-in areas (ledger, jobs, documents, settings) are not intended for crawling or indexing.

## How it works

- **Ledger**: users build a ledger of what they have actually done (roles, projects, education), broken down into facts. Only facts the user confirms can be used in an application. An existing CV can be imported as unconfirmed entries.
- **Job search**: postings are gathered from several sources and scored against the ledger, with the reason for the score and the gaps.
- **Your own vacancies**: a user can paste the text of a vacancy or link to it. The title, company and description are read from the text or page, and the vacancy can be saved, searched and sorted by date.
- **Drafting**: CVs and cover letters can be drafted for a specific vacancy, or as a general document from the ledger alone. The user picks a colour style, a font and a tone, and can supply a sample of their own writing so the wording matches their voice. Each sentence is checked against the facts it cites before the document can be approved and downloaded as PDF or Markdown.
- **Languages**: each CV or cover letter can be written in a language of the user's choice, including English, French, Spanish, Portuguese, Dutch and German. The app interface is in English.
- **Truthfulness**: the writing sample only influences wording. It is never a source of facts, and a sentence no confirmed fact supports is flagged for the user instead of being exported.

## AI assistants (MCP)

Users can connect Claude and other assistants to their own ledger: the assistant can read it and add entries and facts, which stay unconfirmed until the user confirms them. It cannot change or delete anything.

- MCP server (remote, Streamable HTTP; sign in with OAuth, or a token from settings): {!! url('/mcp/ledger') !!}
- Tools: list-ledger-tool, add-ledger-entry-tool, add-ledger-fact-tool
- Setup and troubleshooting: {!! \App\Support\Landing::url('connect-claude', 'en') !!}
- Privacy policy: {!! \App\Support\Landing::url('privacy', 'en') !!}

## Frequently asked questions

@foreach ($copy['faqs'] as $faq)
- **{!! $faq['question'] !!}** {!! $faq['answer'] !!}
@endforeach

## Typical workflow

@foreach ($copy['steps'] as $i => $step)
{!! $i + 1 !!}. **{!! $step['title'] !!}**: {!! $step['description'] !!}
@endforeach

## Pages

The public site is available in English, French (/fr), Spanish (/es) and Portuguese (/pt).
@foreach (\App\Support\Landing::locales() as $locale)

### {!! config("landing.locales.{$locale}.label") !!}

- [{!! trans('landing.ui.home', [], $locale) !!}]({!! \App\Support\Landing::url('', $locale) !!}): {!! trans('landing.llms.summary', [], $locale) !!}
@foreach (array_keys(config('landing.pages')) as $slug)
- [{!! trans("landing.pages.{$slug}.title", [], $locale) !!}]({!! \App\Support\Landing::url($slug, $locale) !!}): {!! trans("landing.pages.{$slug}.description", [], $locale) !!}
@endforeach
@endforeach

## Contact

- Operator: [verbeek.ug](https://verbeek.ug/)
