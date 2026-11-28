<?php

namespace App\Scopes;

use App\Directory\DirectoryFilters as Filters;
use Statamic\Query\Scopes\Scope;

/**
 * Query scope `directory_filters`: past de URL-filters van het directory-blok toe.
 * Gebruik: {{ collection :from="handle" query_scope="directory_filters" }}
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

        $query->whereIn('id', Filters::fromRequest()->matchingIds($handle));
    }
}
