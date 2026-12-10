<?php

namespace App\Models;

use App\Enums\DocumentFont;
use App\Enums\DocumentLanguage;
use App\Enums\DocumentStyle;
use App\Enums\DocumentTone;
use App\Enums\PersonalTouch;
use App\Services\Billing\Polar;
use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Laravel\Fortify\Contracts\PasskeyUser;
use Laravel\Fortify\PasskeyAuthenticatable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Passport\Passport;
use Laravel\Sanctum\HasApiTokens;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string|null $phone
 * @property string|null $location
 * @property string|null $github_url
 * @property string|null $linkedin_url
 * @property string|null $writing_sample
 * @property DocumentStyle|null $preferred_document_style
 * @property DocumentFont|null $preferred_document_font
 * @property DocumentTone|null $preferred_document_tone
 * @property DocumentLanguage|null $preferred_document_language
 * @property PersonalTouch|null $preferred_personal_touch
 * @property string|null $polar_subscription_id
 * @property string|null $subscription_status
 * @property Carbon|null $subscription_ends_at
 * @property bool $subscription_cancels
 * @property bool $billing_exempt
 * @property Carbon|null $email_verified_at
 * @property Carbon|null $onboarded_at
 * @property string $password
 * @property string|null $two_factor_secret
 * @property string|null $two_factor_recovery_codes
 * @property Carbon|null $two_factor_confirmed_at
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['name', 'email', 'phone', 'location', 'github_url', 'linkedin_url', 'writing_sample', 'password'])]
#[Hidden(['password', 'two_factor_secret', 'two_factor_recovery_codes', 'remember_token'])]
class User extends Authenticatable implements MustVerifyEmail, PasskeyUser
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable, PasskeyAuthenticatable, TwoFactorAuthenticatable;

    /** Tokens have no foreign key to their user, so they are removed here when an account is deleted. */
    protected static function booted(): void
    {
        static::deleting(function (User $user): void {
            $user->tokens()->delete();
            $user->removeAppAccess();
        });
    }

    /**
     * Take away what apps that signed in through OAuth hold for this user: one app, or all of them.
     * Returns how many access tokens were removed.
     */
    public function removeAppAccess(?string $clientId = null): int
    {
        $mine = fn ($query) => $query
            ->where('user_id', $this->getKey())
            ->when($clientId !== null, fn ($query) => $query->where('client_id', $clientId));

        $tokenIds = $mine(Passport::token()->newQuery())->pluck('id');
        Passport::refreshToken()->newQuery()->whereIn('access_token_id', $tokenIds)->delete();
        Passport::token()->newQuery()->whereKey($tokenIds)->delete();
        $mine(Passport::authCode()->newQuery())->delete();

        return $tokenIds->count();
    }

    /**
     * @return HasMany<LedgerEntry, $this>
     */
    public function ledgerEntries(): HasMany
    {
        return $this->hasMany(LedgerEntry::class);
    }

    /**
     * @return HasMany<Invitation, $this>
     */
    public function invitations(): HasMany
    {
        return $this->hasMany(Invitation::class);
    }

    /**
     * @return HasMany<JobSearchRun, $this>
     */
    public function jobSearchRuns(): HasMany
    {
        return $this->hasMany(JobSearchRun::class);
    }

    /**
     * @return HasMany<JobPosting, $this>
     */
    public function jobPostings(): HasMany
    {
        return $this->hasMany(JobPosting::class);
    }

    /**
     * @return HasOne<JobSearchPreference, $this>
     */
    public function jobSearchPreference(): HasOne
    {
        return $this->hasOne(JobSearchPreference::class);
    }

    /**
     * @return HasMany<GeneratedDocument, $this>
     */
    public function generatedDocuments(): HasMany
    {
        return $this->hasMany(GeneratedDocument::class);
    }

    /**
     * Whether the user may use the paid features. Always true while billing is not configured.
     */
    public function hasAccess(): bool
    {
        return ! Polar::enforced() || $this->billing_exempt || $this->hasActiveSubscription();
    }

    /**
     * Whether the user may create invitation links: only the verified admin account.
     */
    public function canInvite(): bool
    {
        $admin = config('app.admin_email');

        return filled($admin)
            && $this->hasVerifiedEmail()
            && strcasecmp($this->email, $admin) === 0;
    }

    /**
     * Whether the user may start a job search by hand. Searches cost model calls, so only the admin can;
     * everyone else gets the scheduled ones.
     */
    public function canSearchManually(): bool
    {
        return $this->canInvite();
    }

    public function hasActiveSubscription(): bool
    {
        return in_array($this->subscription_status, ['active', 'trialing'], true);
    }

    /**
     * The colours and type a new document starts with: what the user last chose, else one assigned per user.
     */
    public function documentStyle(): DocumentStyle
    {
        return $this->preferred_document_style ?? DocumentStyle::defaultFor($this->id);
    }

    /**
     * The font a new document starts with: what the user last chose, else one assigned per user.
     */
    public function documentFont(): DocumentFont
    {
        return $this->preferred_document_font ?? DocumentFont::defaultFor($this->id);
    }

    /**
     * How personal a new document is: what the user last chose, else light.
     */
    public function personalTouch(): PersonalTouch
    {
        return $this->preferred_personal_touch ?? PersonalTouch::Light;
    }

    /**
     * The language a new document is written in: what the user last chose, else the language of the country in their location.
     */
    public function documentLanguage(): DocumentLanguage
    {
        return $this->preferred_document_language ?? DocumentLanguage::forLocation($this->location);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'preferred_document_style' => DocumentStyle::class,
            'preferred_document_font' => DocumentFont::class,
            'preferred_document_tone' => DocumentTone::class,
            'preferred_document_language' => DocumentLanguage::class,
            'preferred_personal_touch' => PersonalTouch::class,
            'two_factor_confirmed_at' => 'datetime',
            'subscription_ends_at' => 'datetime',
            'subscription_cancels' => 'boolean',
            'billing_exempt' => 'boolean',
            'onboarded_at' => 'datetime',
        ];
    }
}
