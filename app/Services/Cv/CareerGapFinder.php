<?php

namespace App\Services\Cv;

use App\Enums\LedgerEntryType;
use App\Models\LedgerEntry;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

/**
 * Finds stretches of a ledger's timeline that no job, sabbatical or study explains, so the user can be
 * nudged to say what they did in them instead of leaving a silent hole in their CV.
 */
class CareerGapFinder
{
    /** Gaps shorter than this many whole months are normal job changes, not worth a nudge. */
    public const int MINIMUM_MONTHS = 3;

    /**
     * @param  Collection<int, LedgerEntry>  $entries
     * @return list<array{from: string, to: string, months: int}> months as YYYY-MM, oldest first
     */
    public function find(Collection $entries, ?CarbonImmutable $today = null): array
    {
        $current = ($today ?? CarbonImmutable::now())->startOfMonth();

        $periods = $entries
            ->filter(fn (LedgerEntry $entry) => in_array($entry->type, [LedgerEntryType::Experience, LedgerEntryType::Sabbatical, LedgerEntryType::Education], true))
            ->filter(fn (LedgerEntry $entry) => $entry->started_on !== null)
            ->map(fn (LedgerEntry $entry) => [
                CarbonImmutable::instance($entry->started_on)->startOfMonth(),
                $entry->ended_on === null ? $current : CarbonImmutable::instance($entry->ended_on)->startOfMonth(),
            ])
            ->sortBy(fn (array $period) => $period[0]->getTimestamp())
            ->values();

        // Without any work entry there is no career to have a gap in.
        if ($periods->isEmpty() || $entries->doesntContain(fn (LedgerEntry $entry) => $entry->type === LedgerEntryType::Experience)) {
            return [];
        }

        $gaps = [];
        $coveredUntil = $periods->first()[1];

        foreach ($periods->slice(1) as [$start, $end]) {
            $emptyMonths = (int) $coveredUntil->diffInMonths($start) - 1;

            if ($emptyMonths >= self::MINIMUM_MONTHS) {
                $gaps[] = $this->gap($coveredUntil->addMonth(), $start->subMonth(), $emptyMonths);
            }

            if ($end > $coveredUntil) {
                $coveredUntil = $end;
            }
        }

        $trailing = (int) $coveredUntil->diffInMonths($current);

        if ($trailing >= self::MINIMUM_MONTHS) {
            $gaps[] = $this->gap($coveredUntil->addMonth(), $current, $trailing);
        }

        return $gaps;
    }

    /**
     * @return array{from: string, to: string, months: int}
     */
    private function gap(CarbonImmutable $from, CarbonImmutable $to, int $months): array
    {
        return ['from' => $from->format('Y-m'), 'to' => $to->format('Y-m'), 'months' => $months];
    }
}
