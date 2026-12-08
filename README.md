# Job Scout

Applications that only say what you can back up.

Job Scout finds jobs that match your real experience, then drafts a CV and cover letter in which every claim traces back to a fact you have confirmed. Live at [job-scout.cv](https://job-scout.cv).

## How it works

1. **Build your ledger.** Write what you have done, or import your CV (PDF, Word or text). It is split into entries (roles, projects, skills) holding single, concrete facts. A fact counts for nothing until you confirm it.
2. **Find or add a job.** Search several job sources, or paste or link any vacancy. Each posting is scored against your ledger, with the reasons and the gaps.
3. **Draft with receipts.** Generate a CV or cover letter for a job, or a general one from the ledger alone. Every sentence cites the facts behind it and is checked against them. A sentence no confirmed fact supports is flagged instead of exported.
4. **Approve and download.** Pick a colour style, font and tone, or provide a writing sample to match your voice (the sample only shapes wording, never facts). Approve the draft, then export a PDF or Markdown file. Nothing is sent anywhere on your behalf.

## Features

- Fact ledger with confirm, edit and delete on every entry and fact
- CV import from PDF, Word (.docx) or text files
- Job search across several sources, scored against your ledger, with pause and resume
- Company job-board suggestions picked for your profile
- Your own vacancies, added by pasting the text or linking to the posting
- CV and cover letter drafts, for a job or in general, with a per-claim verification step
- Tone, font and colour choices, or matching your own writing
- Review and approve gate before PDF or Markdown export
- An [MCP](https://modelcontextprotocol.io) server so AI coding assistants can read and add ledger entries and facts (new facts stay unconfirmed until you confirm them in the app)

### Job sources

Arbeitnow, Careerjet, Himalayas, Jobicy, Jooble, The Muse, RemoteOK, Remotive, generic RSS feeds, and company boards listed in [config/job_boards.php](config/job_boards.php). Jooble and Careerjet need API keys.

## Stack

- PHP 8.3+, [Laravel](https://laravel.com) 13 with Fortify, Sanctum and Laravel MCP
- [Inertia](https://inertiajs.com) 3, Vue 3, TypeScript, Tailwind CSS 4, Vite
- PostgreSQL in production
- [Anthropic API](https://docs.anthropic.com) for matching, posting extraction, board suggestions, ledger import and drafting
- DOMPDF for PDF export, smalot/pdfparser for reading CVs
- [Polar](https://polar.sh) for subscriptions

## Getting started

Requirements: PHP 8.3+, Composer, Node.js and npm, and a database supported by Laravel.

```bash
git clone https://github.com/rvrbk/job-scout.git
cd job-scout
composer setup
```

`composer setup` installs dependencies, creates `.env`, generates the app key, runs migrations and builds the frontend. Before using the AI features, edit `.env`:

| Variable | Purpose |
| --- | --- |
| `ANTHROPIC_API_KEY` | Required for matching, importing and drafting |
| `ANTHROPIC_MODEL`, `ANTHROPIC_EFFORT` | Model and effort used by default |
| `ANTHROPIC_{MATCH,POSTING,BOARDS,LEDGER}_MODEL` | Optional per-task model overrides |
| `JOOBLE_API_KEY`, `CAREERJET_API_KEY`, `CAREERJET_LOCALE` | Optional job sources |
| `POLAR_ACCESS_TOKEN`, `POLAR_WEBHOOK_SECRET`, `POLAR_PRODUCT_ID`, `POLAR_SERVER` | Subscriptions. Actions that call the model require an active subscription |
| `ADMIN_EMAIL` | Email of the administrator user |
| `DB_*`, `MAIL_*` | Database and mail |

Start the dev servers:

```bash
composer dev
```

## Development

```bash
composer test          # lint check, type check and PHPUnit
composer lint          # Laravel Pint
composer types:check   # TypeScript types
composer ci:check      # frontend checks, types and tests (CI)
```

## Project layout

| Path | What lives there |
| --- | --- |
| `app/Services/Cv` | Ledger import, draft generation, claim verification, PDF rendering |
| `app/Services/JobSearch` | Sources, matching, location matching, posting import |
| `app/Services/Llm` | Structured output wrapper around the Anthropic SDK |
| `app/Services/Billing` | Polar integration |
| `app/Mcp` | MCP server and its ledger tools |
| `resources/js/pages` | Inertia pages |
| `config/landing.php` | Copy for the public pages |

## Privacy

Everything you enter belongs to your account. Drafts are only exported when you approve them, and Job Scout never applies to jobs for you.

## License

Released under the [MIT License](LICENSE).

## Connecting claude.ai (OAuth)

The MCP server accepts a token from settings or an OAuth sign-in (Laravel Passport). Each server needs signing keys once: `php artisan passport:keys`. The web server user must be able to read `storage/oauth-private.key` and `storage/oauth-public.key`.
