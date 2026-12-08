<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Laravel\Passport\Passport;
use Laravel\Passport\Token;
use Laravel\Sanctum\PersonalAccessToken;

class ApiTokenController extends Controller
{
    /**
     * List the user's access tokens, the apps that signed in and the address of the MCP server. A freshly created token is shown once.
     */
    public function index(Request $request): Response
    {
        return Inertia::render('settings/ApiTokens', [
            'tokens' => $request->user()->tokens()->latest()->get()->map(fn (PersonalAccessToken $token) => [
                'id' => $token->id,
                'name' => $token->name,
                'last_used_at' => $token->last_used_at?->toIso8601String(),
                'created_at' => $token->created_at->toIso8601String(),
            ]),
            'apps' => $this->connectedApps($request->user()),
            'mcpUrl' => url('/mcp/ledger'),
            'newToken' => $request->session()->get('newToken'),
        ]);
    }

    /**
     * Create a token for a coding assistant.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate(['name' => ['required', 'string', 'max:100']]);

        $token = $request->user()->createToken($validated['name'], ['ledger']);

        return to_route('api-tokens.index')->with('newToken', $token->plainTextToken);
    }

    /**
     * Revoke a token.
     */
    public function destroy(Request $request, int $token): RedirectResponse
    {
        $request->user()->tokens()->whereKey($token)->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Token revoked.')]);

        return to_route('api-tokens.index');
    }

    /**
     * Disconnect an app that signed in, so it has to ask to be let in again.
     */
    public function disconnect(Request $request, string $client): RedirectResponse
    {
        abort_if($request->user()->removeAppAccess($client) === 0, 404);

        Inertia::flash('toast', ['type' => 'success', 'message' => __('App disconnected.')]);

        return to_route('api-tokens.index');
    }

    /**
     * The apps that can still get in: they hold a live access token, or a refresh token to get a new one.
     *
     * @return list<array{id: string, name: string, connected_at: string|null}>
     */
    private function connectedApps(User $user): array
    {
        return Passport::token()->newQuery()
            ->with('client')
            ->where('user_id', $user->getKey())
            ->where('revoked', false)
            ->where(fn (Builder $query) => $query
                ->where('expires_at', '>', now())
                ->orWhereHas('refreshToken', fn (Builder $query) => $query->where('revoked', false)->where('expires_at', '>', now())))
            ->latest('created_at')
            ->get()
            ->unique('client_id')
            ->map(fn (Token $token): array => [
                'id' => (string) $token->client_id,
                'name' => (string) $token->client?->name,
                'connected_at' => $token->created_at?->toIso8601String(),
            ])
            ->values()
            ->all();
    }
}
