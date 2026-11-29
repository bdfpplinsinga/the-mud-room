<?php

namespace App\Directory;

use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Statamic\Contracts\Entries\Entry;
use Statamic\Facades\Collection as CollectionFacade;
use Statamic\Facades\Entry as EntryFacade;

/**
 * Filters voor het directory-blok (studio's, workshops, agenda).
 *
 * Alle filters staan in de URL (?q=…&type=open-atelier&provincie=utrecht), zodat links en tegels
 * kunnen voorfilteren. Waarden mogen met streepjes of underscores; bekende aliassen worden vertaald.
 * De query scope `directory_filters` gebruikt matchingIds(), de tag `directory_filters` gebruikt
 * definitions() om het filterformulier te tonen.
 */
class DirectoryFilters
{
    /** Kortere of oudere waarden in links die naar een optie in de blueprint wijzen. */
    protected const ALIASES = [
        'stookservice' => 'oven_stookservice',
        'oven' => 'oven_stookservice',
        'workshops' => 'lessen_en_workshops',
        'lessen' => 'lessen_en_workshops',
        'makers' => 'maker',
        'atelier' => 'maker',
        'ateliers' => 'maker',
        'alle' => 'alle_niveaus',
        'markten' => 'markt',
    ];

    /** Datumkeuzes voor workshops en agenda. */
    protected const DATES = [
        'dit_weekend' => 'Dit weekend',
        'deze_week' => 'Deze week',
        'deze_maand' => 'Deze maand',
        'volgende_maand' => 'Volgende maand',
    ];

    /**
     * Filterdefinities per collectie: URL-parameter => [label, veld, soort].
     * soort: multi (checkboxes), select, studio_select (via gekoppelde studio), toggle, date.
     */
    protected const FILTERS = [
        'studios' => [
            'type' => ['Type', 'types', 'multi'],
            'faciliteit' => ['Faciliteit', 'faciliteiten', 'multi'],
            'provincie' => ['Provincie', 'provincie', 'select'],
        ],
        'workshops' => [
            'techniek' => ['Techniek', 'techniek', 'select'],
            'niveau' => ['Niveau', 'niveau', 'select'],
            'datum' => ['Datum', 'sessies', 'date'],
            'provincie' => ['Provincie', 'provincie', 'studio_select'],
        ],
        'agenda' => [
            'soort' => ['Soort', 'soort', 'select'],
            'datum' => ['Datum', 'start', 'date'],
            'provincie' => ['Provincie', 'provincie', 'select'],
            'gratis' => ['Gratis', 'gratis', 'toggle'],
        ],
    ];

    /** Welke blokinstelling (block:filters) bij welke URL-parameter hoort. */
    protected const SETTING_FOR_PARAM = ['faciliteit' => 'type'];

    public function __construct(protected array $input = []) {}

    public static function fromRequest(): self
    {
        return new self(request()->query());
    }

    /** Vaste filters uit een blokinstelling, bijvoorbeeld "type=open-atelier,verkoop". */
    public static function fromQueryString(string $query): self
    {
        parse_str(ltrim(trim($query), '?'), $input);

        return new self($input);
    }

    /** Meerdere waarden, komma-gescheiden ("open-atelier,verkoop"): een entry past als één ervan klopt. */
    public function values(string $param): array
    {
        $value = $this->value($param);

        if ($value === null) {
            return [];
        }

        return collect(explode(',', $value))
            ->map(fn ($v) => trim($v))
            ->filter()
            ->map(fn ($v) => self::ALIASES[$v] ?? $v)
            ->values()
            ->all();
    }

    /** Opgeschoonde waarde van een parameter, of null. */
    public function value(string $param): ?string
    {
        $value = $this->input[$param] ?? null;

        if (! is_string($value) || trim($value) === '') {
            return null;
        }

        if (in_array($param, ['q', 'plaats'])) {
            return trim($value);
        }

        $value = Str::of($value)->lower()->trim()->replace('-', '_')->toString();

        return self::ALIASES[$value] ?? $value;
    }

    /**
     * Filters om te tonen, met opties en huidige keuze.
     *
     * @param  array  $enabled  block:filters (bijvoorbeeld type, provincie, afstand)
     */
    public function definitions(string $handle, array $enabled = []): array
    {
        $blueprintFields = $this->blueprintFields($handle);
        $filters = [];

        foreach (self::FILTERS[$handle] ?? [] as $param => [$label, $field, $kind]) {
            $setting = self::SETTING_FOR_PARAM[$param] ?? $param;

            // Een filter dat in de URL staat, tonen we altijd, anders kun je het niet wissen.
            if ($enabled && ! in_array($setting, $enabled) && ! $this->value($param)) {
                continue;
            }

            $options = match ($kind) {
                'date' => self::DATES,
                'toggle' => ['ja' => 'Alleen gratis'],
                'studio_select' => $this->blueprintFields('studios')[$field] ?? [],
                default => $blueprintFields[$field] ?? [],
            };

            $current = $this->value($param);
            if ($kind === 'toggle' && $current !== null) {
                $current = 'ja';
            }

            $filters[] = [
                'param' => $param,
                'label' => $label,
                'kind' => $kind,
                'current' => $current,
                'current_label' => $current ? ($options[$current] ?? null) : null,
                'options' => collect($options)->map(fn ($optionLabel, $value) => [
                    'value' => Str::replace('_', '-', $value),
                    'label' => $optionLabel,
                    'selected' => $current === $value,
                ])->values()->all(),
            ];
        }

        return $filters;
    }

    /** IDs van entries die aan alle filters voldoen. */
    public function matchingIds(string $handle): array
    {
        $today = CarbonImmutable::now()->startOfDay();
        $studios = null;

        return EntryFacade::query()
            ->where('collection', $handle)
            ->where('published', true)
            ->get()
            ->filter(function (Entry $entry) use ($handle, $today, &$studios) {
                // De voorbeeldstudio (en wat eraan gekoppeld is) staat nooit in lijsten of blokken.
                if (self::isDemo($entry)) {
                    return false;
                }

                // Verlopen events nooit tonen.
                if ($handle === 'agenda' && ! $this->eventIsCurrent($entry, $today)) {
                    return false;
                }

                if (($q = $this->value('q')) && ! $this->matchesText($entry, $q, $handle)) {
                    return false;
                }

                if (($plaats = $this->value('plaats')) && ! $this->matchesPlace($entry, $plaats, $handle)) {
                    return false;
                }

                foreach (self::FILTERS[$handle] ?? [] as $param => [, $field, $kind]) {
                    if (! $value = $this->value($param)) {
                        continue;
                    }

                    $values = $this->values($param);

                    $matches = match ($kind) {
                        'multi' => (bool) array_intersect($values, (array) $entry->value($field)),
                        'select' => in_array($entry->value($field), $values, true),
                        'toggle' => (bool) $entry->value($field),
                        'studio_select' => ($studio = $this->studioOf($entry)) && in_array($studio->value($field), $values, true),
                        'date' => $this->matchesDate($entry, $value, $handle, $today),
                        default => true,
                    };

                    if (! $matches) {
                        return false;
                    }
                }

                return true;
            })
            ->map->id()
            ->values()
            ->all();
    }

    /**
     * Hoort deze entry bij de voorbeeldstudio? Geldt voor de studio zelf (veld `demo`) en voor
     * workshops en events die eraan gekoppeld zijn. Ook gebruikt door de zoekindex en het claimen.
     */
    public static function isDemo(Entry $entry): bool
    {
        if ($entry->value('demo')) {
            return true;
        }

        $studio = (new self)->studioOf($entry);

        return (bool) $studio?->value('demo');
    }

    /** Of er een filter of zoekopdracht actief is. */
    public function isFiltered(string $handle): bool
    {
        $params = array_merge(['q', 'plaats'], array_keys(self::FILTERS[$handle] ?? []));

        return collect($params)->contains(fn ($param) => $this->value($param) !== null);
    }

    protected function eventIsCurrent(Entry $entry, CarbonImmutable $today): bool
    {
        $end = $this->date($entry->value('einde')) ?? $this->date($entry->value('start'));

        return $end === null || $end->greaterThanOrEqualTo($today);
    }

    protected function matchesText(Entry $entry, string $q, string $handle): bool
    {
        $parts = [$entry->value('title'), $entry->value('plaats')];

        foreach (self::FILTERS[$handle] ?? [] as [, $field, $kind]) {
            if (in_array($kind, ['multi', 'select'])) {
                $options = $this->blueprintFields($handle)[$field] ?? [];
                foreach ((array) $entry->value($field) as $value) {
                    $parts[] = $value;
                    $parts[] = $options[$value] ?? null;
                }
            }
        }

        if ($studio = $this->studioOf($entry)) {
            $parts[] = $studio->value('title');
        }

        $haystack = Str::lower(Str::ascii(implode(' ', array_filter($parts, 'is_string'))));

        // Elk woord moet ergens voorkomen ("draaischijf utrecht").
        return collect(preg_split('/\s+/', Str::lower(Str::ascii($q))))
            ->filter()
            ->every(fn ($word) => str_contains($haystack, $word));
    }

    protected function matchesPlace(Entry $entry, string $plaats, string $handle): bool
    {
        $needle = Str::lower(Str::ascii($plaats));
        $source = $handle === 'workshops' && ! $entry->value('provincie') ? $this->studioOf($entry) : $entry;

        $provincie = $source?->value('provincie');
        $provincieLabel = $provincie ? ($this->blueprintFields('studios')['provincie'][$provincie] ?? $provincie) : '';

        $haystack = Str::lower(Str::ascii(implode(' ', array_filter([
            $entry->value('plaats'),
            $source?->value('plaats'),
            $provincieLabel,
        ], 'is_string'))));

        return str_contains($haystack, $needle);
    }

    protected function matchesDate(Entry $entry, string $value, string $handle, CarbonImmutable $today): bool
    {
        [$from, $to] = match ($value) {
            'dit_weekend' => $today->isWeekend()
                ? [$today, $today->endOfWeek()]
                : [$today->next(CarbonImmutable::SATURDAY), $today->next(CarbonImmutable::SUNDAY)->endOfDay()],
            'deze_week' => [$today, $today->endOfWeek()],
            'deze_maand' => [$today, $today->endOfMonth()],
            'volgende_maand' => [$today->addMonthNoOverflow()->startOfMonth(), $today->addMonthNoOverflow()->endOfMonth()],
            default => [null, null],
        };

        if (! $from) {
            return true;
        }

        if ($handle === 'workshops') {
            // Doorlopende workshops passen altijd.
            if ($entry->value('doorlopend')) {
                return true;
            }

            return collect($entry->value('sessies') ?? [])
                ->map(fn ($sessie) => $this->date($sessie['datum'] ?? null))
                ->filter()
                ->contains(fn ($date) => $date->between($from, $to));
        }

        $start = $this->date($entry->value('start'));
        $end = $this->date($entry->value('einde')) ?? $start;

        // Overlap van het event met de gekozen periode.
        return $start && $start->lessThanOrEqualTo($to) && $end->greaterThanOrEqualTo($from);
    }

    protected function studioOf(Entry $entry): ?Entry
    {
        $studio = $entry->value('studio');

        if (is_array($studio)) {
            $studio = $studio[0] ?? null;
        }

        if ($studio instanceof Entry) {
            return $studio;
        }

        return is_string($studio) ? EntryFacade::find($studio) : null;
    }

    protected function date(mixed $value): ?CarbonImmutable
    {
        if (! $value) {
            return null;
        }

        try {
            return CarbonImmutable::parse($value instanceof \DateTimeInterface ? $value->format('Y-m-d H:i') : $value);
        } catch (\Throwable) {
            return null;
        }
    }

    /** Opties van select- en checkboxvelden in de blueprint van een collectie: veld => [waarde => label]. */
    protected function blueprintFields(string $handle): array
    {
        static $cache = [];

        if (isset($cache[$handle])) {
            return $cache[$handle];
        }

        $blueprint = CollectionFacade::find($handle)?->entryBlueprint();

        return $cache[$handle] = $blueprint
            ? $blueprint->fields()->all()
                ->filter(fn ($field) => is_array($field->get('options')))
                ->map(fn ($field) => $this->normalizeOptions($field->get('options')))
                ->all()
            : [];
    }

    protected function normalizeOptions(array $options): array
    {
        // Opties kunnen als 'key: label' of als lijst [{key, value}] staan.
        return collect($options)->mapWithKeys(function ($label, $key) {
            if (is_array($label)) {
                return [$label['key'] => $label['value'] ?? $label['key']];
            }

            return [$key => $label];
        })->all();
    }
}
