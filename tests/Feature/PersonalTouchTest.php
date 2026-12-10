<?php

namespace Tests\Feature;

use App\Enums\ClaimStatus;
use App\Enums\DocumentStatus;
use App\Enums\LedgerEntryType;
use App\Enums\PersonalTouch;
use App\Jobs\GenerateDocument;
use App\Models\DocumentClaim;
use App\Models\GeneratedDocument;
use App\Models\JobPosting;
use App\Models\LedgerEntry;
use App\Models\LedgerFact;
use App\Models\User;
use App\Services\Cv\CareerGapFinder;
use App\Services\Cv\DocumentRenderer;
use App\Services\Cv\LedgerSnapshot;
use App\Services\Llm\StructuredLlm;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia;
use Tests\Support\FakeStructuredLlm;
use Tests\TestCase;

class PersonalTouchTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private LedgerEntry $job;

    private LedgerFact $jobFact;

    private LedgerEntry $interest;

    private LedgerFact $interestFact;

    private LedgerEntry $sabbatical;

    private LedgerFact $sabbaticalFact;

    private JobPosting $posting;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create(['name' => 'Sam Doe']);
        $this->job = LedgerEntry::factory()->for($this->user)->create(['title' => 'Backend Developer', 'organization' => 'Acme', 'started_on' => '2023-09-01']);
        $this->jobFact = LedgerFact::factory()->for($this->job, 'entry')->create(['statement' => 'Built the checkout API.']);
        $this->interest = LedgerEntry::factory()->for($this->user)->ofType(LedgerEntryType::Interest)->create(['title' => 'Crochet', 'organization' => null, 'started_on' => null, 'skills' => []]);
        $this->interestFact = LedgerFact::factory()->for($this->interest, 'entry')->create(['statement' => 'Crochets and runs a small pattern blog.']);
        $this->sabbatical = LedgerEntry::factory()->for($this->user)->ofType(LedgerEntryType::Sabbatical)->create(['title' => 'Sabbatical', 'organization' => null, 'started_on' => '2022-01-01', 'ended_on' => '2023-06-01', 'skills' => []]);
        $this->sabbaticalFact = LedgerFact::factory()->for($this->sabbatical, 'entry')->create(['statement' => 'Travelled through Southeast Asia and learned Rust.']);
        $this->posting = JobPosting::factory()->for($this->user)->create();
    }

    public function test_personal_entries_are_hidden_from_the_model_when_the_personal_touch_is_off()
    {
        $llm = $this->fakeLlm([$this->cvOutput(), $this->allSupported()]);

        $this->generate(PersonalTouch::Off);

        $ledger = FakeStructuredLlm::payload($llm->calls[0]['prompt'], 'ledger');

        $this->assertSame([LedgerEntryType::Experience->value], array_unique(array_column($ledger['entries'], 'type')));
        $this->assertStringNotContainsString('Crochets', $llm->calls[0]['prompt']);
        $this->assertStringNotContainsString('about:', $llm->calls[0]['prompt']);
    }

    public function test_personal_entries_and_the_instruction_reach_the_model_when_the_touch_is_light()
    {
        $llm = $this->fakeLlm([$this->cvOutput(), $this->allSupported()]);

        $this->generate(PersonalTouch::Light);

        $types = array_column(FakeStructuredLlm::payload($llm->calls[0]['prompt'], 'ledger')['entries'], 'type');

        $this->assertContains('interest', $types);
        $this->assertContains('sabbatical', $types);
        $this->assertStringContainsString('Personal touch: light', $llm->calls[0]['prompt']);
    }

    public function test_an_about_section_is_stored_verified_and_rendered_in_both_exports()
    {
        $this->fakeLlm([
            $this->cvOutput(about: [['text' => 'Crochets and writes about it on a blog.', 'fact_ids' => [$this->interestFact->id]]]),
            $this->allSupported(),
        ]);

        $document = $this->generate(PersonalTouch::Full);

        $this->assertSame(DocumentStatus::Verified, $document->status);
        $this->assertSame(1, $document->claims()->where('section', DocumentClaim::SECTION_ABOUT)->count());

        $markdown = app(DocumentRenderer::class)->toMarkdown($document);

        $this->assertStringContainsString("## About me\n\nCrochets and writes about it on a blog.", $markdown);
        $this->assertStringContainsString('%PDF-', substr(app(DocumentRenderer::class)->toPdf($document), 0, 8));
    }

    public function test_the_sabbatical_is_listed_in_the_experience_timeline()
    {
        $this->fakeLlm([
            $this->cvOutput(experience: [
                ['entry_id' => $this->job->id, 'bullets' => [['text' => 'Built the checkout API.', 'fact_ids' => [$this->jobFact->id]]]],
                ['entry_id' => $this->sabbatical->id, 'bullets' => [['text' => 'Travelled through Southeast Asia and learned Rust.', 'fact_ids' => [$this->sabbaticalFact->id]]]],
            ]),
            $this->allSupported(),
        ]);

        $markdown = app(DocumentRenderer::class)->toMarkdown($this->generate(PersonalTouch::Light));

        $this->assertStringContainsString('### Sabbatical (Jan 2022 - Jun 2023)', $markdown);
        $this->assertLessThan(strpos($markdown, '### Sabbatical'), strpos($markdown, '### Backend Developer'));
    }

    public function test_an_about_sentence_that_cites_work_history_is_flagged_without_asking_the_model()
    {
        $this->fakeLlm([
            $this->cvOutput(about: [['text' => 'Built the checkout API.', 'fact_ids' => [$this->jobFact->id]]]),
            $this->allSupported(),
        ]);

        $document = $this->generate(PersonalTouch::Light);

        $claim = $document->claims()->where('section', DocumentClaim::SECTION_ABOUT)->sole();

        $this->assertSame(ClaimStatus::Unsupported, $claim->status);
        $this->assertStringContainsString('only cite your interests', $claim->verifier_note);
        $this->assertSame(DocumentStatus::NeedsReview, $document->status);
    }

    public function test_an_interest_fact_cannot_back_a_skill_that_is_not_in_the_ledger()
    {
        $this->fakeLlm([$this->cvOutput(skills: ['Crochet']), $this->allSupported()]);

        $document = $this->generate(PersonalTouch::Light);

        $this->assertSame(ClaimStatus::Unsupported, $document->claims()->where('section', DocumentClaim::SECTION_SKILLS)->sole()->status);
    }

    public function test_unconfirmed_personal_entries_are_never_used()
    {
        $this->interest->update(['confirmed_at' => null]);
        $llm = $this->fakeLlm([$this->cvOutput(), $this->allSupported()]);

        $this->generate(PersonalTouch::Full);

        $this->assertStringNotContainsString('Crochets', $llm->calls[0]['prompt']);
    }

    public function test_the_choice_is_stored_on_the_document_and_remembered_for_the_next_one()
    {
        $this->fakeLlm([$this->cvOutput(), $this->allSupported()]);

        $this->actingAs($this->user)->post(route('documents.store', $this->posting), ['type' => 'cv', 'personal_touch' => 'full']);

        $this->assertSame(PersonalTouch::Full, GeneratedDocument::sole()->personal_touch);
        $this->assertSame(PersonalTouch::Full, $this->user->fresh()->personalTouch());

        $this->actingAs($this->user)
            ->post(route('documents.store', $this->posting), ['type' => 'cv', 'personal_touch' => 'nonsense'])
            ->assertSessionHasErrors('personal_touch');
    }

    public function test_the_personal_touch_defaults_to_light()
    {
        $this->assertSame(PersonalTouch::Light, User::factory()->create()->personalTouch());
    }

    public function test_job_matching_does_not_see_personal_entries()
    {
        $this->assertCount(1, LedgerSnapshot::forUser($this->user, includePersonal: false)->entries);
        $this->assertCount(3, LedgerSnapshot::forUser($this->user)->entries);
    }

    public function test_a_gap_between_jobs_is_found_and_a_sabbatical_closes_it()
    {
        $this->sabbatical->delete();
        $this->job->update(['started_on' => '2023-09-01', 'ended_on' => null]);
        LedgerEntry::factory()->for($this->user)->create(['started_on' => '2019-01-01', 'ended_on' => '2021-12-01']);

        $today = CarbonImmutable::parse('2024-02-15');
        $finder = new CareerGapFinder;
        $entries = fn () => $this->user->ledgerEntries()->get();

        $this->assertSame([['from' => '2022-01', 'to' => '2023-08', 'months' => 20]], $finder->find($entries(), $today));

        LedgerEntry::factory()->for($this->user)->ofType(LedgerEntryType::Sabbatical)->create(['started_on' => '2022-01-01', 'ended_on' => '2023-08-01']);

        $this->assertSame([], $finder->find($entries(), $today));
    }

    public function test_short_breaks_overlaps_and_a_missing_career_are_not_gaps()
    {
        $finder = new CareerGapFinder;
        $today = CarbonImmutable::parse('2024-02-15');
        $user = User::factory()->create();

        $this->assertSame([], $finder->find(collect(), $today));

        LedgerEntry::factory()->for($user)->create(['started_on' => '2020-01-01', 'ended_on' => '2022-06-01']);
        LedgerEntry::factory()->for($user)->create(['started_on' => '2021-01-01', 'ended_on' => '2022-12-01']);
        LedgerEntry::factory()->for($user)->create(['started_on' => '2023-03-01', 'ended_on' => null]);

        $this->assertSame([], $finder->find($user->ledgerEntries()->get(), $today));
    }

    public function test_a_career_that_ended_months_ago_shows_the_open_gap_up_to_now()
    {
        $user = User::factory()->create();
        LedgerEntry::factory()->for($user)->create(['started_on' => '2020-01-01', 'ended_on' => '2023-06-01']);

        $gaps = (new CareerGapFinder)->find($user->ledgerEntries()->get(), CarbonImmutable::parse('2024-02-15'));

        $this->assertSame([['from' => '2023-07', 'to' => '2024-02', 'months' => 8]], $gaps);
    }

    public function test_the_ledger_page_lists_gaps_and_offers_the_personal_types()
    {
        $user = User::factory()->create();
        LedgerEntry::factory()->for($user)->create(['started_on' => '2010-01-01', 'ended_on' => '2012-01-01']);
        LedgerEntry::factory()->for($user)->create(['started_on' => '2014-01-01', 'ended_on' => '2016-01-01']);

        $this->actingAs($user)->get(route('ledger.index'))->assertOk()->assertInertia(fn (AssertableInertia $page) => $page
            ->where('gaps.0.from', '2012-02')
            ->where('gaps.0.to', '2013-12')
            ->where('types', fn ($types) => collect($types)->where('personal', true)->pluck('value')->sort()->values()->all() === ['interest', 'sabbatical']));
    }

    public function test_a_sabbatical_entry_can_be_added()
    {
        $this->actingAs($this->user)->post(route('ledger.store'), [
            'type' => 'sabbatical',
            'title' => 'Year abroad',
            'started_on' => '2020-02',
            'ended_on' => '2021-01',
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('ledger_entries', ['title' => 'Year abroad', 'type' => 'sabbatical']);
    }

    private function generate(PersonalTouch $touch): GeneratedDocument
    {
        $document = GeneratedDocument::factory()->for($this->posting)->withPersonalTouch($touch)->create();

        GenerateDocument::dispatchSync($document);

        return $document->fresh();
    }

    /**
     * @param  array<string, mixed>  $responses
     */
    private function fakeLlm(array $responses): FakeStructuredLlm
    {
        $llm = new FakeStructuredLlm($responses);
        $this->app->instance(StructuredLlm::class, $llm);

        return $llm;
    }

    /**
     * @param  list<array<string, mixed>>  $about
     * @param  list<array<string, mixed>>|null  $experience
     * @param  list<string>  $skills
     * @return array<string, mixed>
     */
    private function cvOutput(array $about = [], ?array $experience = null, array $skills = ['PHP']): array
    {
        return [
            'summary' => [['text' => 'Backend developer.', 'fact_ids' => [$this->jobFact->id]]],
            'about' => $about,
            'experience' => $experience ?? [[
                'entry_id' => $this->job->id,
                'bullets' => [['text' => 'Built the checkout API.', 'fact_ids' => [$this->jobFact->id]]],
            ]],
            'skills' => $skills,
            'gaps' => [],
        ];
    }

    private function allSupported(): \Closure
    {
        return fn (string $prompt) => ['results' => array_map(
            fn (array $sentence) => ['claim_id' => $sentence['claim_id'], 'supported' => true, 'reason' => 'Supported by the cited facts.'],
            FakeStructuredLlm::payload($prompt, 'sentences'),
        )];
    }
}
