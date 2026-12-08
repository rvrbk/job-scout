<?php

namespace App\Providers;

use Anthropic\Beta\Messages\BetaOutputConfig\Effort;
use Anthropic\Client;
use App\Services\Llm\AnthropicStructuredLlm;
use App\Services\Llm\StructuredLlm;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterval;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
use Laravel\Passport\Passport;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(StructuredLlm::class, fn (): StructuredLlm => new AnthropicStructuredLlm(
            client: new Client(apiKey: config('services.anthropic.key')),
            model: config('services.anthropic.model'),
            effort: Effort::from(config('services.anthropic.effort')),
            tasks: config('services.anthropic.tasks', []),
        ));

        // routes/web.php declares the few OAuth routes Job Scout uses.
        Passport::ignoreRoutes();
        Passport::$deviceCodeGrantEnabled = false;
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureDefaults();
        $this->configureOAuth();
    }

    /**
     * How an assistant that signs in through the browser, such as claude.ai, is let into the ledger.
     */
    protected function configureOAuth(): void
    {
        Passport::authorizationView('auth.authorize');
        // Short access tokens; the refresh token keeps an app that is in use connected.
        Passport::tokensExpireIn(CarbonInterval::day());
        Passport::refreshTokensExpireIn(CarbonInterval::days(90));
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}
