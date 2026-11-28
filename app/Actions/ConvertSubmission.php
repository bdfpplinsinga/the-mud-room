<?php

namespace App\Actions;

use App\Support\Makers;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Statamic\Actions\Action;
use Statamic\Contracts\Forms\Submission;
use Statamic\Facades\Entry;

/**
 * Actie op inzendingen van "Studio aanmelden" en "Event aanmelden": maakt er een concept-entry van
 * (niet gepubliceerd), met de velden uit het formulier al ingevuld. Bij één inzending opent daarna de entry.
 */
class ConvertSubmission extends Action
{
    protected $icon = 'add';

    public static function title()
    {
        return 'Omzetten naar concept';
    }

    public function visibleTo($item)
    {
        return $item instanceof Submission
            && in_array($item->form()?->handle(), ['studio_aanmelden', 'event_aanmelden'])
            && $item->get('afhandeling') !== 'omgezet';
    }

    public function authorize($user, $item)
    {
        return $user->isSuper();
    }

    protected function fieldItems()
    {
        return [
            'account' => [
                'type' => 'toggle',
                'display' => 'Aanmelder meteen een account geven',
                'instructions' => 'Alleen voor studio\'s die de aanmelder zelf heeft of waar hij werkt (niet bij een tip). De aanmelder krijgt een mail om een wachtwoord in te stellen en kan het concept alvast aanvullen.',
                'default' => true,
            ],
        ];
    }

    public function buttonText()
    {
        return 'Omzetten|:count inzendingen omzetten';
    }

    public function confirmationText()
    {
        return 'Er wordt een concept-entry gemaakt. Die staat pas online als je hem publiceert.|Er worden :count concept-entries gemaakt. Die staan pas online als je ze publiceert.';
    }

    public function run($items, $values)
    {
        $made = [];

        foreach ($items as $submission) {
            $entry = $submission->form()->handle() === 'studio_aanmelden'
                ? $this->makeStudio($submission, (bool) ($values['account'] ?? false))
                : $this->makeEvent($submission);

            $submission->set('afhandeling', 'omgezet')->set('entry', $entry->id())->save();
            $made[] = $entry->get('title');
        }

        return 'Concept gemaakt: '.implode(', ', $made).'.';
    }

    public function redirect($items, $values)
    {
        if ($items->count() !== 1) {
            return false;
        }

        return Entry::find($items->first()->get('entry'))?->editUrl() ?? false;
    }

    protected function makeStudio(Submission $s, bool $account)
    {
        $entry = Entry::make()
            ->collection('studios')
            ->blueprint('studio')
            ->slug($this->uniqueSlug('studios', $s->get('studio_naam')))
            ->date(Carbon::now())
            ->published(false)
            ->data(array_filter([
                'title' => $s->get('studio_naam'),
                'beschrijving' => $s->get('beschrijving'),
                'types' => $s->get('types') ?: null,
                'faciliteiten' => $s->get('faciliteiten') ?: null,
                'image' => $this->asset($s->get('foto')),
                'adres' => $s->get('adres'),
                'postcode' => $s->get('postcode') ? Str::upper($s->get('postcode')) : null,
                'plaats' => $s->get('plaats'),
                'provincie' => $s->get('provincie'),
                'website' => $s->get('website'),
                'instagram' => $s->get('instagram') ? ltrim(trim($s->get('instagram')), '@') : null,
                'bron' => 'aanmelding',
                'claim' => 'ongeclaimd',
            ]));

        $entry->save();

        if ($account && $s->get('relatie') !== 'tip' && $s->get('email')) {
            $user = Makers::account($s->get('email'), $s->get('name'));
            Makers::koppel($entry, $user);
            Makers::stuurWelkom($user, $entry);
        }

        return $entry;
    }

    protected function makeEvent(Submission $s)
    {
        $start = $this->dateTime($s->get('startdatum'), $s->get('tijden'), 0);
        $einde = $s->get('einddatum')
            ? $this->dateTime($s->get('einddatum'), $s->get('tijden'), 1)
            : $this->dateTime($s->get('startdatum'), $s->get('tijden'), 1, onlyWithTime: true);

        $entry = Entry::make()
            ->collection('agenda')
            ->blueprint('event')
            ->slug($this->uniqueSlug('agenda', $s->get('titel').($start ? ' '.substr($start, 0, 4) : '')))
            ->published(false)
            ->data(array_filter([
                'title' => $s->get('titel'),
                'soort' => $s->get('soort'),
                'beschrijving' => $s->get('beschrijving'),
                'image' => $this->asset($s->get('foto')),
                'start' => $start,
                'einde' => $einde,
                'tijden' => $s->get('tijden'),
                'locatie' => $s->get('locatie'),
                'adres' => $s->get('adres'),
                'plaats' => $s->get('plaats'),
                'provincie' => $s->get('provincie'),
                'gratis' => (bool) $s->get('gratis') ?: null,
                'prijs' => $s->get('gratis') ? null : $s->get('prijs'),
                'link' => $s->get('link'),
                'organisator' => $s->get('organisator'),
            ], fn ($value) => $value !== null && $value !== ''));

        $entry->save();

        return $entry;
    }

    /**
     * Datum uit het formulier (Y-m-d) plus, als die in "tijden" staat, de eerste (index 0) of
     * tweede (index 1) tijd, bijvoorbeeld "10.00 tot 17.00 uur". Geeft "Y-m-d H:i" of "Y-m-d".
     */
    protected function dateTime($date, ?string $times, int $index, bool $onlyWithTime = false): ?string
    {
        if (! $date) {
            return null;
        }

        $date = Carbon::parse(is_array($date) ? ($date['date'] ?? reset($date)) : $date)->format('Y-m-d');
        preg_match_all('/\b([01]?\d|2[0-3])[.:]([0-5]\d)\b/', (string) $times, $m, PREG_SET_ORDER);

        if (isset($m[$index])) {
            return sprintf('%s %02d:%s', $date, $m[$index][1], $m[$index][2]);
        }

        return $onlyWithTime ? null : $date;
    }

    /** Pad van de geüploade foto binnen de container assets (formulieren bewaren hem in aanmeldingen/). */
    protected function asset($value): ?string
    {
        $value = is_array($value) ? ($value[0] ?? null) : $value;

        return $value ? Str::after($value, 'assets::') : null;
    }

    protected function uniqueSlug(string $collection, ?string $title): string
    {
        $base = Str::slug($title ?: 'nieuw') ?: 'nieuw';
        $slug = $base;
        $i = 2;

        while (Entry::query()->where('collection', $collection)->where('slug', $slug)->count()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
