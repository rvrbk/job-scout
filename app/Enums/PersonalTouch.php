<?php

namespace App\Enums;

/**
 * How much of the person behind the CV a document shows: interests and what they did during a career break.
 * It only decides which ledger entries the model may draw from, every sentence is still checked against the ledger.
 */
enum PersonalTouch: string
{
    case Off = 'off';
    case Light = 'light';
    case Full = 'full';

    public function label(): string
    {
        return match ($this) {
            self::Off => __('Off'),
            self::Light => __('Light'),
            self::Full => __('Full'),
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::Off => __('Work history only. Nothing personal is added.'),
            self::Light => __('A short "about me" line and any career break, kept brief.'),
            self::Full => __('A fuller "about me" and a personal line in cover letters.'),
        };
    }

    public function includesPersonalEntries(): bool
    {
        return $this !== self::Off;
    }

    /**
     * The instruction given to the model.
     */
    public function instruction(): string
    {
        return match ($this) {
            self::Off => 'Use only work and education entries. Interest and sabbatical entries are not part of this document.',
            self::Light => 'Personal touch: light. Add an about section of one sentence drawn from the interest entries, and keep every sabbatical entry in the experience list so no gap is left unexplained. In a cover letter, use at most one personal sentence.',
            self::Full => 'Personal touch: full. Add an about section of up to three sentences drawn from the interest entries, and keep every sabbatical entry in the experience list so no gap is left unexplained. In a cover letter, use up to two personal sentences, and link them to the job where the cited facts really connect.',
        };
    }
}
