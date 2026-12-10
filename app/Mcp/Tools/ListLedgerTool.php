<?php

namespace App\Mcp\Tools;

use App\Models\LedgerEntry;
use App\Models\LedgerFact;
use App\Services\Cv\CareerGapFinder;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\Title;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Title('List the ledger')]
#[Description('List the ledger entries of the user, with their facts and ids, plus any gaps in their timeline that no job, sabbatical or study explains. Call this before adding anything, to reuse an existing entry and avoid duplicates.')]
#[IsReadOnly]
class ListLedgerTool extends Tool
{
    public function handle(Request $request, CareerGapFinder $gapFinder): Response
    {
        $all = $request->user()->ledgerEntries()
            ->with(['facts' => fn ($query) => $query->orderBy('id')])
            ->orderByDesc('id')
            ->get();

        $entries = $all
            ->map(fn (LedgerEntry $entry) => [
                'id' => $entry->id,
                'type' => $entry->type->value,
                'title' => $entry->title,
                'organization' => $entry->organization,
                'period' => $entry->period(),
                'skills' => $entry->skills ?? [],
                'personal' => $entry->type->isPersonal(),
                'confirmed' => $entry->confirmed_at !== null,
                'facts' => $entry->facts->map(fn (LedgerFact $fact) => [
                    'id' => $fact->id,
                    'statement' => $fact->statement,
                    'confirmed' => $fact->confirmed_at !== null,
                ])->all(),
            ])
            ->all();

        return Response::json(['entries' => $entries, 'gaps' => $gapFinder->find($all)]);
    }
}
