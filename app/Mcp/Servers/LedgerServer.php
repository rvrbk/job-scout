<?php

namespace App\Mcp\Servers;

use App\Mcp\Tools\AddLedgerEntryTool;
use App\Mcp\Tools\AddLedgerFactTool;
use App\Mcp\Tools\ListLedgerTool;
use Laravel\Mcp\Server;
use Laravel\Mcp\Server\Attributes\Instructions;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Attributes\Version;

#[Name('Job Scout Ledger')]
#[Version('1.0.0')]
#[Instructions(<<<'TEXT'
Records facts about the user's work in their Job Scout facts ledger, which later drives the CVs and cover letters Job Scout writes for them.

A ledger is a list of entries (a project, a job, a certification...), each holding facts: single, concrete, verifiable statements.

Workflow: call list-ledger-tool first to find an existing entry for the project and avoid duplicates. Use add-ledger-entry-tool only when none exists, then add-ledger-fact-tool for each fact.

Besides work, the ledger has a personal side: an "interest" entry for a hobby, club or volunteering, and a "sabbatical" entry (with start and end month) for a career break, travel year or similar time away from work, whose facts say what the user did in it. These can add an "about me" line and explain a gap on a CV, when the user chooses a personal touch for a document. list-ledger-tool also returns gaps: stretches of the timeline that no job, sabbatical or study explains. Never fill a gap yourself; ask the user what they did in it. Record personal entries only from what the user told you in this conversation, never from the codebase or by guessing.

Only record what is true and demonstrable from the codebase or from what the user told you. Never invent metrics, scale, team size or outcomes. Everything you add is unconfirmed until the user confirms it in Job Scout, so tell the user to review it there.
TEXT)]
class LedgerServer extends Server
{
    protected array $tools = [
        ListLedgerTool::class,
        AddLedgerEntryTool::class,
        AddLedgerFactTool::class,
    ];
}
