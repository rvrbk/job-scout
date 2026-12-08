<?php

use App\Mcp\Servers\LedgerServer;
use Illuminate\Support\Facades\Route;
use Laravel\Mcp\Facades\Mcp;

Route::middleware('throttle:60,1,oauth-discovery')->group(fn () => Mcp::oauthRoutes());

// A token made in settings, or an app that signed in through OAuth.
// Sanctum goes first: Passport's guard blanks the Authorization header when it does not recognise a token.
Mcp::web('/mcp/ledger', LedgerServer::class)
    ->middleware(['auth:sanctum,api', 'throttle:60,1'])
    ->name('mcp.ledger');
