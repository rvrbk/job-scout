<?php

namespace App\Http\Middleware;

use App\Services\Billing\Polar;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'name' => config('app.name'),
            'locale' => fn () => app()->getLocale(),
            'auth' => [
                'user' => $request->user(),
                'canInvite' => $request->user()?->canInvite() ?? false,
                'canSearch' => $request->user()?->canSearchManually() ?? false,
            ],
            'newJobs' => fn () => $request->user()
                ? $request->user()->jobPostings()->newMatches($request->user()->jobSearchPreference?->min_score ?? 60)->count()
                : 0,
            'billing' => fn () => [
                'enforced' => Polar::enforced(),
                'subscribed' => $request->user()?->hasAccess() ?? false,
            ],
            'sidebarOpen' => ! $request->hasCookie('sidebar_state') || $request->cookie('sidebar_state') === 'true',
        ];
    }
}
