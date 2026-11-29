<?php

namespace Tests\Feature;

use App\Directory\DirectoryFilters;
use App\Search\HasUrl;
use Statamic\Facades\Entry;
use Tests\TestCase;

/**
 * De voorbeeldstudio (veld `demo`) is alleen via de eigen URL te zien, met een melding,
 * en doet niet mee in lijsten, filters, blokken, zoeken of claimen. Dat geldt ook voor
 * de workshops en events die eraan gekoppeld zijn.
 */
class DemoStudioTest extends TestCase
{
    public function test_voorbeeldstudio_heeft_een_eigen_pagina_met_alles_erop(): void
    {
        $this->get('/studios/voorbeeldstudio')
            ->assertOk()
            ->assertSee('Dit is een voorbeeldpagina')
            ->assertSee('Geverifieerd')
            ->assertSee('Openingstijden')
            ->assertSee('Draaien voor beginners (voorbeeld)')
            ->assertSee('Open atelierdag Oker & Klei (voorbeeld)', false)
            ->assertSee("Foto's", false)
            ->assertDontSee('/studios/voorbeeldstudio/claimen', false);

        $this->get('/workshops/voorbeeldstudio-draaien-voor-beginners')->assertOk()->assertSee('Dit is een voorbeeldpagina');
        $this->get('/agenda/voorbeeldstudio-open-atelierdag')->assertOk()->assertSee('Dit is een voorbeeldpagina');
    }

    public function test_voorbeeldstudio_staat_niet_in_lijsten_en_filters(): void
    {
        foreach (['studios', 'workshops', 'agenda'] as $handle) {
            $ids = (new DirectoryFilters)->matchingIds($handle);
            $this->assertNotContains('demo-voorbeeldstudio', $ids);
            $this->assertNotContains('demo-workshop-draaien', $ids);
            $this->assertNotContains('demo-event-open-atelier', $ids);
        }

        $this->get('/studios')->assertOk()->assertDontSee('Oker & Klei', false);
        $this->get('/studios?q=oker')->assertOk()->assertDontSee('Oker & Klei', false);
        $this->get('/studios?type=werkplaats&provincie=utrecht')->assertOk()->assertDontSee('Oker & Klei', false);
        $this->get('/workshops?q=voorbeeld')->assertOk()->assertDontSee('(voorbeeld)');
        $this->get('/agenda')->assertOk()->assertDontSee('(voorbeeld)');
        $this->get('/')->assertOk()->assertDontSee('Oker & Klei', false);
    }

    public function test_voorbeeldstudio_niet_in_zoeken_en_niet_te_claimen(): void
    {
        $this->assertFalse((new HasUrl)->handle(Entry::find('demo-voorbeeldstudio')));
        $this->assertFalse((new HasUrl)->handle(Entry::find('demo-workshop-draaien')));
        $this->get('/studios/voorbeeldstudio/claimen')->assertNotFound();
    }
}
