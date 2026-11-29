<?php

namespace Tests\Feature;

use App\Actions\ApproveClaim;
use App\Actions\ConvertSubmission;
use App\Mail\BevestigClaim;
use App\Mail\ClaimBevestigd;
use App\Mail\WelkomMaker;
use App\Support\StudioClaims;
use Illuminate\Support\Facades\Mail;
use Statamic\Facades\Entry;
use Statamic\Facades\Form;
use Statamic\Facades\User;
use Tests\TestCase;

/**
 * De claimflow van begin tot eind: claimformulier, bevestigingslink, goedkeuren, maker mag alleen
 * zijn eigen studio bewerken. Plus het omzetten van een eventaanmelding naar een concept.
 * Alles wat de test aanmaakt of wijzigt, zet hij aan het eind terug.
 */
class ClaimFlowTest extends TestCase
{
    public function test_domein_van_e_mail_en_website(): void
    {
        $this->assertTrue(StudioClaims::domainMatches('info@studio.nl', 'https://www.studio.nl/'));
        $this->assertTrue(StudioClaims::domainMatches('anna@mail.studio.nl', 'studio.nl'));
        $this->assertTrue(StudioClaims::domainMatches('info@studio.nl', 'http://shop.studio.nl'));
        $this->assertFalse(StudioClaims::domainMatches('studio@gmail.com', 'https://studio.nl'));
        $this->assertFalse(StudioClaims::domainMatches('info@studio.nl', null));
    }

    public function test_aanmeldpaginas_tonen_hun_formulier(): void
    {
        $this->get('/aanmelden')->assertOk()->assertSee('Markt of event aanmelden');
        // Zonder Statamic's helpers.js blijven alle velden (x-if met show_field) onzichtbaar.
        $this->get('/aanmelden/studio')->assertOk()->assertSee('name="studio_naam"', false)
            ->assertSee('/vendor/statamic/frontend/js/helpers.js', false);
        $this->get('/aanmelden/event')->assertOk()->assertSee('name="startdatum"', false)->assertDontSee('name="afhandeling"', false);
    }

    public function test_claim_van_formulier_tot_goedkeuring(): void
    {
        Mail::fake();

        $studio = Entry::query()->where('collection', 'studios')->where('published', true)
            ->get()->first(fn ($entry) => $entry->get('website') && $entry->get('claim') !== 'geclaimd');
        $other = Entry::query()->where('collection', 'studios')->where('id', '!=', $studio->id())->first();
        $file = $studio->path();
        $original = file_get_contents($file);
        $email = 'claimtest-'.uniqid().'@'.preg_replace('/^www\./', '', parse_url($studio->get('website'), PHP_URL_HOST));
        $submission = null;
        $user = null;

        try {
            $this->get($studio->url().'/claimen')->assertOk()->assertSee('jouw studio?')->assertSee('value="'.$studio->id().'"', false);

            $this->post('/!/forms/studio_claimen', [
                'studio' => $studio->id(),
                'name' => 'Test Maker',
                'email' => $email,
                'rol' => 'Eigenaar',
                'privacy' => '1',
                // Probeert interne velden te zetten: moet genegeerd worden.
                'email_bevestigd' => 'ja',
            ])->assertSessionHasNoErrors()->assertRedirect();

            $submission = Form::find('studio_claimen')->submissions()->first(fn ($s) => $s->get('email') === $email);
            $this->assertNotNull($submission);
            $this->assertSame('ja', $submission->get('domein_klopt'));
            $this->assertSame('nee', $submission->get('email_bevestigd'));
            $this->assertSame($studio->get('title'), $submission->get('studio_naam'));

            $url = null;
            Mail::assertSent(BevestigClaim::class, function ($mail) use ($email, &$url) {
                $url = $mail->url;

                return $mail->hasTo($email);
            });

            $this->get($url)->assertOk()->assertSee('bevestigd');
            $this->get(preg_replace('/signature=\w+/', 'signature=fout', $url))->assertForbidden();
            $submission = Form::find('studio_claimen')->submission($submission->id());
            $this->assertSame('ja', $submission->get('email_bevestigd'));
            Mail::assertSent(ClaimBevestigd::class);

            (new ApproveClaim)->run(collect([$submission]), []);

            $user = User::findByEmail($email);
            $studio = Entry::find($studio->id());
            $this->assertTrue($user->hasRole('maker'));
            $this->assertSame('geclaimd', $studio->get('claim'));
            $this->assertSame([$user->id()], $studio->authors()->all());
            Mail::assertSent(WelkomMaker::class, fn ($mail) => $mail->hasTo($email) && str_contains($mail->url, 'activate'));

            $this->assertTrue($user->can('edit', $studio));
            $this->assertFalse($user->can('edit', $other));

            // Een tweede claim op dezelfde studio wordt geweigerd.
            $this->post('/!/forms/studio_claimen', [
                'studio' => $studio->id(), 'name' => 'Ander', 'email' => 'ander@example.com', 'rol' => 'x', 'privacy' => '1',
            ])->assertSessionHasErrors('studio', null, 'form.studio_claimen');
        } finally {
            file_put_contents($file, $original);
            $submission?->delete();
            $user?->delete();
        }
    }

    public function test_eventaanmelding_wordt_concept_in_de_agenda(): void
    {
        $submission = Form::find('event_aanmelden')->makeSubmission()->data([
            'soort' => 'markt',
            'titel' => 'Testmarkt '.uniqid(),
            'beschrijving' => 'Dertig keramisten.',
            'startdatum' => '2027-05-08',
            'tijden' => '10.00 tot 17.00 uur',
            'plaats' => 'Utrecht',
            'provincie' => 'utrecht',
            'organisator' => 'Stichting Klei',
            'name' => 'Test',
            'email' => 'test@example.com',
        ]);
        $submission->save();
        $entry = null;

        try {
            (new ConvertSubmission)->run(collect([$submission]), []);

            $entry = Entry::find($submission->get('entry'));
            $this->assertNotNull($entry);
            $this->assertSame('agenda', $entry->collectionHandle());
            $this->assertFalse($entry->published());
            $this->assertSame('2027-05-08 10:00', $entry->get('start'));
            $this->assertSame('2027-05-08 17:00', $entry->get('einde'));
            $this->assertSame('Stichting Klei', $entry->get('organisator'));
            $this->assertSame('omgezet', $submission->get('afhandeling'));
        } finally {
            $entry?->delete();
            $submission->delete();
        }
    }
}
