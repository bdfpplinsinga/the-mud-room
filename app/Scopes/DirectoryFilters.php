<?php

namespace App\Scopes;

use App\Directory\DirectoryFilters as Filters;
use Statamic\Query\Scopes\Scope;

/**
 * Query scope `directory_filters`: past de URL-filters van het directory-blok toe.
 * Gebruik: {{ collection :from="handle" query_scope="directory_filters" }} (filters uit de URL)
 * of met vaste filters: {{ collection … query_scope="directory_filters" preset="type=open-atelier,verkoop" }}
 */
class DirectoryFilters extends Scope
{
    public function apply($query, $values)
    {
        $handle = $values->get('from') ?? $values->get('collection');

        if (is_array($handle)) {
            $handle = $handle[0] ?? null;
        }

        if (! is_string($handle)) {
            return;
        }

        $preset = $values->get('preset');
        $preset = is_object($preset) && method_exists($preset, 'value') ? $preset->value() : $preset;
        $filters = is_string($preset) && trim($preset) !== ''
            ? Filters::fromQueryString($preset)
            : Filters::fromRequest();

        $query->whereIn('id', $filters->matchingIds($handle));
    }
}
