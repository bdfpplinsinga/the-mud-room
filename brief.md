---
project:
  name: 'The Mud Room'
  slug: the-mud-room
  url: 'https://themudroom.nl'
  current_site:

modules: [seo, news]

design:
  tokens:
    primary: 'oklch(0.34 0.03 60)'
    primary-contrast: 'oklch(0.985 0.006 80)'
    secondary: 'oklch(0.82 0.14 78)'
    secondary-contrast: 'oklch(0.28 0.03 60)'
    surface: 'oklch(0.988 0.006 80)'
    surface-muted: 'oklch(0.948 0.014 75)'
    ink: 'oklch(0.25 0.02 60)'
    ink-muted: 'oklch(0.48 0.02 60)'
    accent: primary
  fonts:
    sans: { family: 'Schibsted Grotesk Variable', package: '@fontsource-variable/schibsted-grotesk' }
    heading: sans
  custom_styling:
    - 'Header: logo links, hoofdmenu rechts naast zoekicoon en headerknop (menu met margin-left auto)'
    - 'Footer op primary-achtergrond met primary-contrast tekst, vier kolommen (logo + tekst, Ontdekken, Voor studio''s, The Mud Room)'
    - 'Kaartenblok krijgt een variant "tegels": 4:3 foto vult de tegel, titel als klein volledig rond label (surface, 0.9rem, gewicht 500) linksonder op de foto; 3 kolommen desktop, 2 tablet, 1 mobiel'
    - 'Collectiekaarten (studio, workshop, event) als maatwerk-partials: kaart met ring en surface, foto 4:3 met prijs (rechtsboven) en type of niveau (linksonder) als ronde chips op de foto, daaronder titel en één regel meta; hele kaart klikbaar (stretched link), zachte schaduw en onderstreepte titel bij hover, geen Bekijken-knop'
    - 'Labels (tags) op kaarten: rond, gewicht 400, surface-muted met dunne ring; "gratis" in secondary'
    - 'latest_entries op de home altijd 3 kaarten in 3 kolommen'
    - 'Zoekbalk en nieuwsbriefveld als volledig ronde pil (rounded-full) met de knop erin'
    - 'Bovenkoppen (eyebrow) worden nergens gebruikt; veld leeg laten'
    - 'Headerknop in secondary krijgt een dunne ring (ink op 15%), zodat de okergele knop zich ook op surface aftekent (secondary op surface is 1,7:1)'

globals:
  company:
    company_name: 'The Mud Room'
    legal_name: TODO
    organization_type: Organization
    coc_number: TODO
    email: TODO
  social:
    social_links:
      - { platform: instagram, url: 'TODO: Instagram-handle van The Mud Room' }
  general:
    logo: 'TODO: logo The Mud Room'
    logo_inverse: 'TODO: logo voor donkere achtergrond (footer, hero)'
    footer_text: 'Alles over keramiek in Nederland: studio''s, workshops, open ateliers en markten.'
    buttons:
      - { label: 'Meld je studio aan', link: '/aanmelden', variant: secondary }

pages:
  - slug: home
    title: Home
    menus: []
    meta_description: 'Vind keramiekstudio''s, workshops, open ateliers en keramiekmarkten in heel Nederland.'
    blocks:
      - type: search
        background: primary
        heading: 'Waar wil jij met klei aan de slag?'
        heading_level: h1
        text: 'Studio''s, workshops, open ateliers en keramiekmarkten in heel Nederland.'
        quick_links:
          - { label: 'Draaischijf voor beginners', link: '/workshops?niveau=beginner&techniek=draaischijf' }
          - { label: 'Open atelier dit weekend', link: '/studios?type=open-atelier' }
          - { label: 'Stookservice', link: '/studios?faciliteit=stookservice' }
      - type: cards
        background: none
        heading: 'Waar heb je zin in?'
        cards:
          - { image: 'TODO: handen aan de draaischijf', title: 'Lessen en workshops', link: '/workshops' }
          - { image: 'TODO: atelier met open deur', title: 'Open ateliers', link: '/studios?type=open-atelier' }
          - { image: 'TODO: plank met kommen', title: 'Keramiek kopen', link: '/studios?type=verkoop' }
          - { image: 'TODO: geopende ovendeur', title: 'Stookservice', link: '/studios?faciliteit=stookservice' }
          - { image: 'TODO: kraampjes op een keramiekmarkt', title: 'Agenda', link: '/agenda' }
          - { image: 'TODO: eerste kommetje van een beginner', title: 'Voor beginners', link: '/workshops?niveau=beginner' }
      - type: latest_entries
        background: muted
        heading: 'Binnenkort'
        collection: agenda
        limit: 3
        buttons:
          - { label: 'Bekijk de hele agenda', link: '/agenda', variant: ghost }
      - type: latest_entries
        background: none
        heading: 'Workshops om te boeken'
        collection: workshops
        limit: 3
        buttons:
          - { label: 'Bekijk alle workshops', link: '/workshops', variant: ghost }
      - type: latest_entries
        background: muted
        heading: 'Ateliers om te bezoeken'
        text: 'Loop binnen, kijk mee en neem iets moois mee naar huis.'
        collection: studios
        limit: 3
        buttons:
          - { label: 'Bekijk alle open ateliers', link: '/studios?type=open-atelier', variant: ghost }
      - type: latest_entries
        background: none
        heading: 'Nieuw op The Mud Room'
        collection: studios
        limit: 3
        buttons:
          - { label: 'Bekijk alle studio''s', link: '/studios', variant: ghost }
      - type: call_to_action
        background: primary
        heading: 'Heb je een studio?'
        text: 'Grote kans dat je er al op staat. Claim je profiel, vul het aan en zet je workshops en open dagen erbij. Gratis.'
        buttons:
          - { label: 'Zoek je studio', link: '/studios', variant: secondary }
          - { label: 'Meld een nieuwe studio aan', link: '/aanmelden', variant: ghost }
      - type: latest_entries
        background: none
        heading: 'Verhalen uit de klei'
        collection: news
        limit: 3
        buttons:
          - { label: 'Alle verhalen', link: '/nieuws', variant: ghost }
      - type: newsletter
        background: muted
        heading: 'Elke maand de keramiekagenda in je mail'
        text: 'Markten, open ateliers en nieuwe workshops bij jou in de buurt.'
        image: 'TODO: tafel met vers geglazuurd werk, net uit de oven'

  - slug: studios
    title: "Studio's"
    menus: [main]
    meta_description: 'Alle keramiekstudio''s, open ateliers en pottenbakkerijen van Nederland. Zoek op plaats, aanbod en faciliteiten.'
    blocks:
      - type: directory
        background: none
        heading: "Alle keramiekstudio's van Nederland"
        heading_level: h1
        collection: studios
        filters: [type, provincie, afstand, nu_open]
        views: [lijst, kaart]
      - type: call_to_action
        background: muted
        heading: 'Staat jouw studio er nog niet tussen?'
        text: 'Meld je gratis aan. Staat je studio er al wel op, dan kun je het profiel claimen en aanvullen.'
        buttons:
          - { label: 'Meld je studio aan', link: '/aanmelden', variant: primary }
          - { label: 'Claim je profiel', link: '/aanmelden#aanmelden', variant: ghost }

  - slug: workshops
    title: Workshops
    menus: [main]
    meta_description: 'Keramiekworkshops en -cursussen in heel Nederland, van draaischijf voor beginners tot glazuren mengen.'
    blocks:
      - type: directory
        background: none
        heading: 'Keramiekworkshops in heel Nederland'
        heading_level: h1
        collection: workshops
        filters: [techniek, niveau, datum, provincie, afstand]
        views: [lijst]
      - type: call_to_action
        background: muted
        heading: 'Geef je zelf workshops?'
        text: 'Zet ze gratis op The Mud Room. Boeken gaat via je eigen site.'
        buttons:
          - { label: 'Workshop aanmelden', link: '/aanmelden#aanmelden', variant: primary }

  - slug: agenda
    title: Agenda
    menus: [main]
    meta_description: 'Keramiekmarkten, open ateliers, exposities en stookdagen in heel Nederland.'
    blocks:
      - type: directory
        background: none
        heading: 'Keramiekagenda'
        heading_level: h1
        collection: agenda
        filters: [soort, datum, provincie, gratis]
        views: [lijst, kaart]
      - type: call_to_action
        background: muted
        heading: 'Organiseer je iets met keramiek?'
        text: 'Markt, open atelier, expositie of stookdag: zet het gratis in de agenda.'
        buttons:
          - { label: 'Event aanmelden', link: '/aanmelden#aanmelden', variant: primary }

  - slug: aanmelden
    title: 'Studio aanmelden of claimen'
    menus: [footer]
    meta_description: 'Zet je keramiekstudio gratis op The Mud Room, of claim je bestaande profiel.'
    blocks:
      - type: hero
        background: none
        heading: 'Zet je studio op de kaart'
        heading_level: h1
        text: 'Gratis, landelijk en gemaakt voor keramisten. Staat je studio er al op? Claim dan je profiel.'
        buttons:
          - { label: 'Zoek je studio', link: '/studios', variant: primary }
        image: 'TODO: keramist in eigen atelier'
      - type: steps
        background: muted
        heading: 'Zo werkt het'
        steps:
          - { title: 'Zoek je studio of meld een nieuwe aan', description: 'Staat je studio er al, dan claim je het profiel. Anders meld je hem hieronder aan.' }
          - { title: 'Vul je profiel aan', description: 'Foto''s, aanbod, faciliteiten, openingstijden en links naar je site en webshop.' }
          - { title: 'Zet je workshops en events erbij', description: 'Ze verschijnen in de landelijke overzichten en in de agenda.' }
      - type: features
        background: none
        heading: 'Wat je krijgt'
        items:
          - { icon: gift, title: 'Gratis profiel', description: 'Een eigen pagina met je werk, aanbod en openingstijden.' }
          - { icon: map-pin, title: 'Gevonden worden', description: 'Bezoekers zoeken op plaats en aanbod, in heel Nederland.' }
          - { icon: calendar-days, title: 'Workshops en events', description: 'Je workshops in de overzichten en je open dagen in de agenda.' }
          - { icon: arrow-top-right-on-square, title: 'Bezoekers naar je eigen site', description: 'Boeken en kopen gaat via jouw site of webshop, zonder commissie.' }
      - type: form
        background: primary
        anchor: aanmelden
        heading: 'Aanmelden of claimen'
        text: 'Kies wat je wilt aanmelden: een studio (nieuw of claimen), een workshop of een event.'
        form: aanmelden
        success_message: 'Bedankt! We bekijken je aanmelding en laten zo snel mogelijk van ons horen.'
      - type: faq
        background: none
        heading: 'Veelgestelde vragen'
        items:
          - { question: 'Wat kost het?', answer: 'Niets. Een profiel en het plaatsen van workshops en events zijn gratis.' }
          - { question: 'Mijn studio staat er al op. Hoe kan dat?', answer: 'We hebben studio''s toegevoegd op basis van openbare gegevens, zodat bezoekers ze kunnen vinden. Claim je profiel om het zelf te beheren, of laat het ons weten als je liever niet vermeld wordt.' }
          - { question: 'Wie ziet mijn gegevens?', answer: 'TODO: afstemmen met de privacyverklaring (alleen plaats zichtbaar, geen adres zonder toestemming).' }
          - { question: 'Hoe pas ik mijn profiel aan?', answer: 'TODO: afhankelijk van hoe het beheer voor studio''s wordt ingericht.' }

  - slug: over
    title: 'Over The Mud Room'
    menus: [footer]
    meta_description: 'The Mud Room brengt alles rond keramiek in Nederland samen.'
    blocks:
      - type: text
        background: none
        text: 'TODO: verhaal achter The Mud Room, van en voor makers.'

inspiration:
  - url: 'https://www.uitagendarotterdam.nl/'
    likes: [opbouw, sfeer]
    note: 'Belangrijkste voorbeeld voor UI en UX: hero met een vraag, categorietegels met beeld, eventkaarten met datum, plaats en labels, overzichtelijk bij veel content'
  - url: 'https://www.ah.nl/'
    likes: [opbouw, tekst]
    note: 'Zoekbalk centraal, heldere kaarten met labels, vriendelijke korte teksten met je'
  - url: 'https://www.hema.nl/'
    likes: [opbouw, tekst]
    note: 'Luchtige toon, kaarten met labels, steeds terugkerend "bekijk alle"'

new_blocks:
  - handle: search
    name: 'Zoek-hero'
    purpose: 'Openingsblok met grote vraag, korte tekst en een volledig ronde zoekbalk met twee velden (wat, waar) en zoekknop in secondary; daaronder snelle zoekopdrachten als ronde links. Zoekt in studio''s en workshops en stuurt door naar /studios of /workshops met filters.'
    fields: [heading, heading_level, text, quick_links]
    used_on: [home]
  - handle: directory
    name: 'Overzicht met filters'
    purpose: 'Kop met aantal resultaten, zoekbalk, filterchips en keuzelijsten, lijst/kaart-schakelaar, resultaten als collectiekaarten in 3 kolommen met "Meer laden". Kaartweergave: korte lijst naast OpenStreetMap met pins, laadt pas na cookietoestemming. Filters staan in de URL zodat links en tegels kunnen voorfilteren.'
    fields: [heading, heading_level, collection, filters, views]
    used_on: [studios, workshops, agenda]
  - handle: newsletter
    name: 'Nieuwsbrief'
    purpose: 'Kop en tekst met een volledig rond e-mailveld met de knop erin, foto rechts (twee kolommen desktop, gestapeld mobiel).'
    fields: [heading, text, image]
    used_on: [home]

open_points:
  - 'Maatwerk-collecties Studio''s, Workshops en Agenda bouwen (zie sectie Maatwerk)'
  - 'latest_entries uitbreiden met een filter, zodat "Ateliers om te bezoeken" alleen studio''s met open atelier of verkoop toont'
  - 'latest_entries voor de agenda ("Binnenkort"): sorteren op begindatum oplopend en verlopen events verbergen, zodat de eerstvolgende events verschijnen in plaats van de nieuwst toegevoegde'
  - 'Claimflow uitwerken: hoe een keramist aantoont dat de studio van hem is, en hoe hij daarna zijn profiel beheert'
  - 'Welke gegevens in een profiel komen dat de maker nog niet zelf heeft geclaimd (Daniel beslist later)'
  - 'Startvulling: eerste lijst van studio''s verzamelen (doel: zoveel mogelijk, landelijk)'
  - 'Logo en logo voor donkere achtergrond'
  - 'Instagram-handle'
  - 'Nieuwsbriefdienst kiezen en koppelen'
  - 'Juridische naam, KvK-nummer en e-mailadres voor de bedrijfsgegevens'
  - 'Privacyverklaring: grondslag voor ongeclaimde profielen en een makkelijke manier om vermelding te laten verwijderen'
  - 'Fotografie voor tegels, hero''s en nieuwsbrief; geen foto''s van studio''s zonder hun toestemming'
  - 'Tekst voor de pagina Over The Mud Room'
  - 'Forum: fase 2, pas openen bij een actieve kern van leden'
---

# Projectbrief: The Mud Room

## Samenvatting
The Mud Room (themudroom.nl) wordt een onafhankelijk, landelijk platform voor iedereen die met keramiek bezig is: studio's vinden, workshops boeken, open ateliers bezoeken, keramiek kopen en de agenda volgen. Het onderscheidt zich door volume en gemeenschap: bij de lancering staan er al zoveel mogelijk studio's op, die makers daarna zelf claimen en aanvullen. Het is een eigen project van Daniel (Buro Toast), los van het eerdere plan voor het delen van ovens.

## Analyse
- Er is geen huidige site.
- **Keramiek Gids** komt het dichtst in de buurt, maar is minimaal: drie uitgelichte studio's op de home, geen zichtbare filters, workshops en events alleen als labels op een studio, en studio's moeten zelf contact opnemen om vermeld te worden.
- **Keramikos** en **Kleispot** hebben verouderde adreslijsten; **KLEI** heeft vooral een cursusoverzicht; boekingssites behandelen keramiek als uitje.
- Conclusies die de site sturen:
  1. Volume is het verschil: lanceren met een landelijk gevulde index.
  2. Zoeken staat centraal, op plaats en op aanbod.
  3. Workshops en events zijn eigen vermeldingen met datum, plaats en prijs.
  4. Aanmelden en claimen is drempelloos en gratis.
  5. Ook ateliers zonder workshops tellen mee: open ateliers en verkoop krijgen een eigen plek.

## Doelen en doelgroepen
Succes na een half jaar: studio's melden zich zelf aan of claimen hun profiel.

| Doelgroep | Komt om te | Belangrijkste actie |
|---|---|---|
| Hobbyist of cursist | een studio, les of workshop in de buurt vinden | Zoeken op plaats en aanbod |
| Beginner | uitzoeken hoe je begint | Workshops voor beginners bekijken |
| Bezoeker en koper | een atelier bezoeken of keramiek kopen | Open ateliers en verkoop bekijken |
| Keramist of studio | gevonden worden, workshops vullen | Profiel claimen of studio aanmelden |
| Organisator | een event onder de aandacht brengen | Event aanmelden |

## Tone of voice
Warm, toegankelijk, nuchter, een tikje speels. Je-vorm, korte zinnen, koppen en zinnen beginnen met een hoofdletter, geen bovenkoppen.

Voorbeeld: "Zin om met klei aan de slag te gaan? Vind een studio bij jou in de buurt."

## Structuur

| Pagina | URL | Menu | Waarom |
|---|---|---|---|
| Home | `/` | – | Zoeken, categorieën, agenda, workshops, ateliers, nieuw, claimen, verhalen, nieuwsbrief |
| Studio's | `/studios`, `/studios/{studio}` | main | Kern van de site: landelijke index met filters en kaart |
| Workshops | `/workshops`, `/workshops/{workshop}` | main | Eigen vermeldingen met datum, plaats, prijs en niveau |
| Agenda | `/agenda`, `/agenda/{event}` | main | Markten, open ateliers, exposities en stookdagen |
| Verhalen | `/nieuws` | main | Module news: makers in beeld, tips en techniek; goed voor vindbaarheid |
| Aanmelden of claimen | `/aanmelden` | footer + headerknop | Belangrijkste conversie voor keramisten |
| Over The Mud Room | `/over` | footer | Wie erachter zit en waarom |
| Contact, Privacyverklaring, Algemene voorwaarden | standaard | footer, legal | Altijd aanwezig in de kit |
| Forum | `/forum` | – | Fase 2 |

## Maatwerk

### Collecties
**Studio's** (`studios`, route `/studios/{slug}`)
- Naam, plaats, provincie, coördinaten (alleen plaats tonen; geen adres zonder toestemming)
- Type (meerdere): Lessen en workshops, Open atelier, Verkoop, Werkplaats
- Faciliteiten (meerdere): draaischijf, oven of stookservice, glazuurruimte, werkplek huren
- Openingstijden of "op afspraak" (voor het filter "Nu open")
- Verkoop in het atelier ja/nee, link naar webshop, website, Instagram
- Foto's (alleen door de studio zelf aangeleverd)
- Status: ongeclaimd / geclaimd, plus gekoppelde beheerder
- Profielpagina: vaste template met aanbod, faciliteiten, openingstijden, links, de workshops en events van die studio, en de knop "Is dit jouw studio?"

**Workshops** (`workshops`, route `/workshops/{slug}`)
- Titel, gekoppelde studio, plaats, datum(s) of "doorlopend", prijs en prijs-eenheid, niveau (beginner, alle niveaus, gevorderd), techniek, link naar boeken op de site van de maker, foto

**Agenda** (`agenda`, route `/agenda/{slug}`)
- Titel, soort (markt, open atelier, expositie, beurs, stookdag), begin- en einddatum en tijden, plaats, gratis ja/nee, organisator of gekoppelde studio, link, foto

### Formulieren
- `aanmelden`: één formulier op `/aanmelden#aanmelden` met als eerste veld de keuze *Studio aanmelden*, *Studio claimen*, *Workshop* of *Event*. Per keuze verschijnen de bijbehorende velden (conditionele velden in Statamic Forms). Alle aanmeld-CTA's op de site linken naar `/aanmelden#aanmelden`.
- Inzendingen worden handmatig gemodereerd voordat ze live gaan.

## Ontwerp
Gekozen richting: **B2 · Oker**. Aardebruin en warm kleigrijs als basis, met een okergeel accent, als een ijzerrijke engobe. De opbouw volgt Uitagenda Rotterdam (donkere hero met een vraag, beeldtegels, eventkaarten met datum en labels), met de zoekbalk centraal zoals bij AH en de luchtige toon van HEMA. Mockups: home en studio-overzicht.

| Tokenpaar | Contrast |
|---|---|
| primary-contrast op primary | 11,3:1 |
| secondary-contrast op secondary | 8,3:1 |
| secondary op primary (zoekknop in de hero) | 6,7:1 |
| ink op surface / surface-muted | 15,5:1 / 13,8:1 |
| ink-muted op surface / surface-muted | 6,3:1 / 5,6:1 |
| primary (links) op surface / surface-muted | 11,4:1 / 10,2:1 |

Lettertype: **Schibsted Grotesk** (variabel, via Fontsource) voor koppen en tekst. Gekozen na Familjen Grotesk, omdat die tekst in knoppen en labels niet netjes centreerde.

## Open punten

| Wat | Wie |
|---|---|
| Maatwerk-collecties, claimflow, filter en datumsortering op latest_entries, aanmeldformulier met keuze | Buro Toast |
| Welke gegevens in ongeclaimde profielen | Daniel |
| Startvulling studio's | Daniel, met hulp van Claude |
| Logo, Instagram-handle, bedrijfsgegevens | Daniel |
| Nieuwsbriefdienst | Daniel |
| Privacyverklaring met grondslag en verwijderoptie | Daniel |
| Fotografie | Daniel |
| Tekst Over The Mud Room | Daniel |
| Forum | Fase 2 |
