<?php

namespace App\Search;

/**
 * Filter voor de zoekindex: alleen gepubliceerde entries met een eigen pagina.
 * Collecties zonder route (zoals Team) en de voorbeeldstudio komen zo niet in de resultaten.
 */
class HasUrl
{
    public function handle($item): bool
    {
        if ($item instanceof \Statamic\Contracts\Entries\Entry && \App\Directory\DirectoryFilters::isDemo($item)) {
            return false;
        }

        return $item->status() === 'published' && filled($item->url());
    }
}
