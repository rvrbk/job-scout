<!DOCTYPE html>
<html lang="en" @class(['dark' => ($appearance ?? 'system') == 'dark'])>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="robots" content="noindex, nofollow">
        <title>Allow access - Job Scout</title>
        <script>
            if (@js($appearance ?? 'system') === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches) {
                document.documentElement.classList.add('dark');
            }
        </script>
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        @vite('resources/css/app.css')
    </head>
    <body class="flex min-h-screen items-center justify-center bg-background p-4 font-sans text-foreground antialiased">
        <main class="w-full max-w-md space-y-4 rounded-xl border bg-card p-6">
            <h1 class="text-lg font-bold">Allow {{ $client->name }} into your Job Scout ledger?</h1>
            <p class="text-sm text-muted-foreground">It will be able to read your ledger and add entries and facts to it, as <span class="text-foreground">{{ $user->email }}</span>. What it adds stays unconfirmed until you confirm it.</p>
            <p class="text-sm text-muted-foreground">It cannot change or delete anything, or see your jobs, documents or billing.</p>
            <p class="text-sm text-muted-foreground">You will be sent back to <span class="text-foreground">{{ parse_url($request->query('redirect_uri') ?? $client->redirect_uris[0], PHP_URL_HOST) }}</span>. Only allow this if you just started connecting it yourself.</p>
            <div class="flex gap-2 pt-2">
                <form method="POST" action="{{ route('passport.authorizations.approve') }}" class="flex-1">
                    @csrf
                    <input type="hidden" name="auth_token" value="{{ $authToken }}">
                    <button class="w-full cursor-pointer rounded-md bg-primary px-4 py-2 text-sm font-medium text-primary-foreground">Allow</button>
                </form>
                <form method="POST" action="{{ route('passport.authorizations.deny') }}" class="flex-1">
                    @csrf
                    @method('DELETE')
                    <input type="hidden" name="auth_token" value="{{ $authToken }}">
                    <button class="w-full cursor-pointer rounded-md border px-4 py-2 text-sm">Cancel</button>
                </form>
            </div>
        </main>
    </body>
</html>
