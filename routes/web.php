<?php

use App\Http\Controllers\Auth\InvitationRegistrationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentClaimController;
use App\Http\Controllers\GeneratedDocumentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JobPostingController;
use App\Http\Controllers\JobSearchController;
use App\Http\Controllers\LedgerEntryController;
use App\Http\Controllers\LedgerFactController;
use App\Http\Controllers\LedgerImportController;
use App\Http\Controllers\LoreNewMatchesController;
use App\Http\Controllers\OnboardingController;
use App\Http\Controllers\PolarWebhookController;
use App\Http\Controllers\PublicPageController;
use App\Http\Controllers\SeoController;
use App\Http\Middleware\LoadAsFullPage;
use App\Http\Middleware\SetLandingLocale;
use App\Support\Landing;
use Illuminate\Support\Facades\Route;
use Laravel\Passport\Http\Controllers\AccessTokenController;
use Laravel\Passport\Http\Controllers\ApproveAuthorizationController;
use Laravel\Passport\Http\Controllers\AuthorizationController;
use Laravel\Passport\Http\Controllers\DenyAuthorizationController;

// The public site, once per language: English without a prefix, the others under /fr, /es and /pt.
foreach (Landing::locales() as $locale) {
    $prefix = $locale === Landing::DEFAULT_LOCALE ? '' : $locale;

    Route::prefix($prefix)->middleware(SetLandingLocale::class)->group(function () use ($locale) {
        Route::get('/', HomeController::class)
            ->defaults('landingKey', '')->defaults('locale', $locale)
            ->name(Landing::routeName('', $locale));

        foreach (Landing::slugs() as $slug) {
            Route::get($slug, PublicPageController::class)
                ->defaults('landingKey', $slug)->defaults('locale', $locale)
                ->name(Landing::routeName($slug, $locale));
        }
    });
}

Route::get('robots.txt', [SeoController::class, 'robots'])->name('robots');
Route::get('sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('llms.txt', [SeoController::class, 'llms'])->name('llms');

Route::middleware(['guest', 'throttle:10,1'])->group(function () {
    Route::get('invitations/{token}', [InvitationRegistrationController::class, 'show'])->name('invitations.show');
    Route::post('invitations/{token}', [InvitationRegistrationController::class, 'store'])->name('invitations.register');
});

Route::get('integrations/lore/new-matches', LoreNewMatchesController::class)->middleware('throttle:30,1')->name('integrations.lore.new-matches');
Route::post('webhooks/polar', PolarWebhookController::class)->name('webhooks.polar');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');
    Route::post('onboarding/complete', OnboardingController::class)->name('onboarding.complete');

    Route::get('ledger', [LedgerEntryController::class, 'index'])->name('ledger.index');
    Route::post('ledger/import', [LedgerImportController::class, 'store'])->name('ledger.import');
    Route::post('ledger/note', [LedgerImportController::class, 'note'])->name('ledger.note');
    Route::post('ledger', [LedgerEntryController::class, 'store'])->name('ledger.store');
    Route::post('ledger/{ledgerEntry}/confirm', [LedgerEntryController::class, 'confirm'])->name('ledger.confirm');
    Route::put('ledger/{ledgerEntry}', [LedgerEntryController::class, 'update'])->name('ledger.update');
    Route::delete('ledger/{ledgerEntry}', [LedgerEntryController::class, 'destroy'])->name('ledger.destroy');

    Route::post('ledger/{ledgerEntry}/facts', [LedgerFactController::class, 'store'])->name('facts.store');
    Route::post('facts/{ledgerFact}/confirm', [LedgerFactController::class, 'confirm'])->name('facts.confirm');
    Route::put('facts/{ledgerFact}', [LedgerFactController::class, 'update'])->name('facts.update');
    Route::delete('facts/{ledgerFact}', [LedgerFactController::class, 'destroy'])->name('facts.destroy');

    Route::get('jobs', [JobPostingController::class, 'index'])->name('jobs.index');
    Route::get('jobs/saved', [JobPostingController::class, 'saved'])->name('jobs.saved');
    Route::get('jobs/add', [JobPostingController::class, 'create'])->name('jobs.create');
    Route::get('jobs/documents', [JobPostingController::class, 'documents'])->name('jobs.documents');
    Route::put('jobs/preferences', [JobSearchController::class, 'update'])->name('jobs.preferences.update');
    Route::post('jobs/boards/suggest', [JobSearchController::class, 'suggestBoards'])->middleware(['subscribed', 'throttle:6,1'])->name('jobs.boards.suggest');
    Route::post('jobs/search', [JobSearchController::class, 'search'])->middleware('subscribed')->name('jobs.search');
    Route::post('jobs/search/pause', [JobSearchController::class, 'pause'])->name('jobs.search.pause');
    Route::delete('jobs/search/pause', [JobSearchController::class, 'resume'])->name('jobs.search.resume');
    Route::post('jobs/{jobPosting}/save', [JobSearchController::class, 'save'])->name('jobs.save');
    Route::post('jobs/{jobPosting}/dismiss', [JobSearchController::class, 'dismiss'])->name('jobs.dismiss');
    Route::post('jobs', [JobPostingController::class, 'store'])->name('jobs.store');
    Route::get('jobs/{jobPosting}', [JobPostingController::class, 'show'])->name('jobs.show');
    Route::delete('jobs/{jobPosting}', [JobPostingController::class, 'destroy'])->name('jobs.destroy');

    Route::post('jobs/{jobPosting}/documents', [GeneratedDocumentController::class, 'store'])->middleware('subscribed')->name('documents.store');
    Route::post('documents', [GeneratedDocumentController::class, 'storeGeneral'])->middleware('subscribed')->name('documents.store-general');
    Route::get('documents/{generatedDocument}', [GeneratedDocumentController::class, 'show'])->name('documents.show');
    Route::patch('documents/{generatedDocument}/look', [GeneratedDocumentController::class, 'updateLook'])->name('documents.update-look');
    Route::post('documents/{generatedDocument}/retry', [GeneratedDocumentController::class, 'retry'])->middleware('subscribed')->name('documents.retry');
    Route::post('documents/{generatedDocument}/approve', [GeneratedDocumentController::class, 'approve'])->name('documents.approve');
    Route::get('documents/{generatedDocument}/export', [GeneratedDocumentController::class, 'export'])->name('documents.export');
    Route::get('documents/{generatedDocument}/pdf', [GeneratedDocumentController::class, 'exportPdf'])->name('documents.export-pdf');
    Route::delete('documents/{generatedDocument}', [GeneratedDocumentController::class, 'destroy'])->name('documents.destroy');

    Route::put('claims/{documentClaim}', [DocumentClaimController::class, 'update'])->name('claims.update');
    Route::post('claims/{documentClaim}/regenerate', [DocumentClaimController::class, 'regenerate'])->middleware('subscribed')->name('claims.regenerate');
    Route::delete('claims/{documentClaim}', [DocumentClaimController::class, 'destroy'])->name('claims.destroy');
});

// OAuth, so an assistant can be connected by signing in instead of pasting a token.
Route::post('oauth/token', [AccessTokenController::class, 'issueToken'])
    ->withoutMiddleware('web')
    ->middleware('throttle:60,1,oauth-token')
    ->name('passport.token');

Route::middleware(['auth', 'verified', LoadAsFullPage::class, 'password.confirm'])->group(function () {
    Route::get('oauth/authorize', [AuthorizationController::class, 'authorize'])->name('passport.authorizations.authorize');
    Route::post('oauth/authorize', [ApproveAuthorizationController::class, 'approve'])->name('passport.authorizations.approve');
    Route::delete('oauth/authorize', [DenyAuthorizationController::class, 'deny'])->name('passport.authorizations.deny');
});

require __DIR__.'/settings.php';
