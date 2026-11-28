<?php

namespace App\Tags;

use App\Directory\DirectoryFilters as Filters;
use Statamic\Tags\Tags;

/**
 * {{ directory_filters :collection="handle" :enabled="block:filters" }} … {{ /directory_filters }}
 *
 * Geeft filters (param, label, kind, current, current_label, options[value, label, selected]),
 * is_filtered en per actieve filter een remove_url voor de filterchips.
 */
class DirectoryFilters extends Tags
{
    public function index()
    {
        $handle = $this->params->get('collection');
        $handle = is_array($handle) ? ($handle[0] ?? null) : $handle;
        $handle = is_object($handle) && method_exists($handle, 'handle') ? $handle->handle() : $handle;

        $enabled = $this->params->get('enabled') ?? [];
        $enabled = is_array($enabled) ? $enabled : (method_exists($enabled, 'value') ? (array) $enabled->value() : []);

        $filters = Filters::fromRequest();
        $definitions = $filters->definitions((string) $handle, $enabled);
        $path = '/'.ltrim(request()->path(), '/');

        $active = collect($definitions)
            ->filter(fn ($filter) => $filter['current'])
            ->map(fn ($filter) => [
                'label' => $filter['current_label'] ?? $filter['current'],
                'remove_url' => $this->urlWithout($path, [$filter['param']]),
            ]);

        foreach (['q' => 'Zoekterm', 'plaats' => 'Plaats'] as $param => $label) {
            if ($value = $filters->value($param)) {
                $active->prepend([
                    'label' => "{$label}: {$value}",
                    'remove_url' => $this->urlWithout($path, [$param]),
                ]);
            }
        }

        return [
            'filters' => $definitions,
            'active' => $active->values()->all(),
            'is_filtered' => $filters->isFiltered((string) $handle),
            'clear_url' => $path,
            'q' => $filters->value('q'),
            'plaats' => $filters->value('plaats'),
        ];
    }

    protected function urlWithout(string $path, array $params): string
    {
        $query = collect(request()->query())->except([...$params, 'page'])->filter(fn ($v) => $v !== '' && $v !== null);

        return $query->isEmpty() ? $path : $path.'?'.http_build_query($query->all());
    }
}
