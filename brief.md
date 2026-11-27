---
project:
  name: 'The Mud Room'
  slug: the-mud-room
  url: 'https://themudroom.nl'
  current_site:

modules: [seo, news]

design:
  tokens:
    primary: 'oklch(0.44 0.065 170)'
    primary-contrast: 'oklch(0.99 0.004 160)'
    secondary: 'oklch(0.93 0.035 165)'
    secondary-contrast: 'oklch(0.30 0.05 170)'
    surface: 'oklch(0.99 0.004 160)'
    surface-muted: 'oklch(0.96 0.012 160)'
    ink: 'oklch(0.23 0.015 180)'
    ink-muted: 'oklch(0.46 0.015 180)'
    accent: primary
  fonts:
    sans: { family: 'Hanken Grotesk Variable', package: '@fontsource-variable/hanken-grotesk' }
    heading: sans
  custom_styling:
    - 'Geen eyebrows: laat het veld eyebrow op alle blokken leeg en toon het niet.'
    - 'Ovenkaart (card-partial voor de collectie ovens): titel met prijs rechts op dezelfde regel, daaronder plaats, type en maximale temperatuur in ink-muted, daaronder tags als pills in secondary.'
    - 'Header en kopblok van latest_entries: kop en tekst links, de knop (ghost) rechts op dezelfde hoogte op desktop.'
    - 'Detailpagina oven: aanvraagformulier sticky in de rechterkolom op desktop; op mobiel een vaste balk onderaan met prijs en knop "Vraag een plekje aan".'

globals:
  company:
    company_name: 'The Mud Room'
    legal_name: TODO
    organization_type: Organization
    coc_number: TODO
    vat_number: TODO
    email: 'hallo@themudroom.nl'
    phone:
    street:
    postal_code:
    city:
    country: Nederland
  social:
    social_links:
      - { platform: instagram, url: 'TODO: URL van het Instagram-account van The Mud Room' }
  general:
    logo: 'TODO: woordmerk The Mud Room'
    favicon: 'TODO: favicon'
    share_image: 'TODO: deelafbeelding 1200x630'
    footer_text: 'The Mud Room brengt keramisten zonder oven en oven-eigenaren in Zuid-Holland bij elkaar.'
    buttons:
      - { label: 'Meld je oven aan', link: '/oven-aanbieden', variant: primary }

pages:
  - slug: home
    title: Home
    menus: []
    meta_description: 'Geen keramiekoven? Vind een oven in Zuid-Holland, zie meteen wat het kost en vraag een plekje aan. Of verhuur ruimte in je eigen oven.'
    blocks:
      - type: hero
        background: none
        heading: 'Geen oven? Stook bij iemand in de buurt.'
        heading_level: h1
        text: 'Vind een keramiekoven in Zuid-Holland, zie meteen wat het kost en vraag een plekje aan.'
        buttons:
          - { label: 'Zoek een oven', link: '/ovens', variant: primary }
          - { label: 'Ik heb een oven', link: '/oven-aanbieden', variant: secondary }
        image: 'TODO: geglazuurd werk op een ovenplaat, net uit de oven'
      - type: latest_entries
        background: none
        heading: 'Ovens in Zuid-Holland'
        text: 'De prijs en de huisregels zie je meteen, zonder eerst te mailen.'
        buttons:
          - { label: 'Bekijk alle ovens', link: '/ovens', variant: ghost }
        collection: ovens
        limit: 3
      - type: steps
        background: muted
        anchor: zo-werkt-het
        heading: 'Zo werkt het'
        steps:
          - { title: 'Vind een oven', description: 'Zoek op plaats en zie meteen de prijs en de huisregels.' }
          - { title: 'Vraag een plekje aan', description: 'Vertel wat je wilt stoken. De eigenaar reageert zelf.' }
          - { title: 'Breng, stook, haal op', description: 'Je spreekt samen af wanneer je je werk brengt en weer ophaalt.' }
      - type: media_text
        background: none
        heading: 'Verdien je oven terug'
        text: 'Een halflege oven stoken kost net zoveel stroom als een volle. Verhuur je ruimte over aan andere keramisten, op jouw voorwaarden: jij bepaalt de prijs, de huisregels en wanneer je stookt.'
        buttons:
          - { label: 'Meld je oven aan', link: '/oven-aanbieden', variant: primary }
          - { label: 'Hoe het werkt voor eigenaren', link: '/zo-werkt-het', variant: link }
        image: 'TODO: handen die een ovenplaat inladen'
        image_position: left
      - type: features
        background: muted
        heading: 'Duidelijke afspraken'
        items:
          - { icon: currency-euro, title: 'Prijs vooraf zichtbaar', description: 'Per plaat, per stook of per stuk. Geen verrassingen achteraf.' }
          - { icon: clipboard-document-check, title: 'Huisregels per oven', description: 'Welke klei, welke temperatuur, hoe je aanlevert. Je ziet het voordat je aanvraagt.' }
          - { icon: shield-check, title: 'Je werk, jouw verantwoordelijkheid', description: 'Gaat er iets mis door je eigen werk of glazuur, dan betaal je de schade zelf.' }
          - { icon: book-open, title: 'Hulp bij het stoken', description: "Stookschema's en uitleg in de Library, voor gebruikers en eigenaren." }
      - type: latest_entries
        background: none
        heading: 'Leren stoken'
        text: 'Korte uitleg voor wie net begint, en voor wie net een oven heeft.'
        buttons:
          - { label: 'Naar de Library', link: '/library', variant: ghost }
        collection: news
        limit: 3
      - type: form
        background: primary
        heading: 'Nog geen oven bij jou in de buurt?'
        text: 'Laat je plaats achter. Zodra er een oven in de buurt bij komt, laten we het je weten.'
        form: oven_zoeken
        success_message: 'Dank je! We laten het je weten zodra er een oven bij jou in de buurt bij komt.'

  - slug: ovens
    title: Ovens
    menus: [main]
    meta_description: 'Vind een keramiekoven bij jou in de buurt in Zuid-Holland. Bekijk prijzen, huisregels en vraag een plekje aan.'
    blocks:
      - type: hero
        background: none
        heading: 'Vind een oven'
        heading_level: h1
        text: 'Zoek op plaats of postcode. De prijs en de huisregels zie je meteen.'
      - type: kiln_finder
        background: none
      - type: form
        background: muted
        heading: 'Niets gevonden in jouw buurt?'
        text: 'Laat je plaats achter. Zodra er een oven in de buurt bij komt, laten we het je weten.'
        form: oven_zoeken
        success_message: 'Dank je! We laten het je weten zodra er een oven bij jou in de buurt bij komt.'

  - slug: oven-aanbieden
    title: 'Oven aanbieden'
    menus: [main]
    meta_description: 'Verhuur ruimte in je keramiekoven aan keramisten in Zuid-Holland. Jij bepaalt de prijs en de regels.'
    blocks:
      - type: hero
        background: none
        heading: 'Verdien je oven terug'
        heading_level: h1
        text: 'Verhuur ruimte in je oven aan keramisten in de buurt. Jij bepaalt de prijs en de regels.'
        buttons:
          - { label: 'Meld je oven aan', link: '#aanmelden', variant: primary }
        image: 'TODO: oven-eigenaar bij een open oven'
      - type: features
        background: muted
        heading: 'Waarom meedoen'
        items:
          - { icon: banknotes, title: 'Extra inkomsten', description: 'Een volle oven kost evenveel stroom als een halflege. Laat de lege plekken voor je betalen.' }
          - { icon: adjustments-horizontal, title: 'Jouw regels', description: 'Jij bepaalt de prijs, welke klei en glazuren, en wanneer je stookt.' }
          - { icon: envelope, title: 'Aanvragen in je mail', description: 'Aanvragen komen rechtstreeks bij jou binnen. Je reageert zelf.' }
          - { icon: sparkles, title: 'Gratis tijdens de start', description: 'Aanmelden en aanvragen ontvangen kost tijdens de start niets.' }
      - type: steps
        background: none
        heading: 'Zo meld je je oven aan'
        steps:
          - { title: 'Meld je oven aan', description: 'Vul het formulier hieronder in. Dat duurt een paar minuten.' }
          - { title: 'We maken kennis', description: 'We nemen contact op en zetten samen je oven online, met foto''s, prijs en huisregels.' }
          - { title: 'Je ontvangt aanvragen', description: 'Aanvragen komen in je mail. Je spreekt zelf af en rekent zelf af.' }
      - type: faq
        background: muted
        heading: 'Veelgestelde vragen'
        items:
          - { question: 'Wat als iemand mijn platen of oven beschadigt?', answer: 'Wie ruimte huurt, is verantwoordelijk voor zijn eigen werk en glazuur. Ontstaat er schade, dan betaalt de huurder die. Je legt zelf een schadetarief vast, bijvoorbeeld voor een nieuwe ovenplaat, en de huurder gaat daar bij de aanvraag mee akkoord.' }
          - { question: 'Moet ik ervaren zijn?', answer: "Nee. Je kunt ook beginnen met alleen biscuitstook, dat weinig risico heeft. In de Library vind je stookschema's en uitleg." }
          - { question: 'Wat kost het?', answer: 'Tijdens de start is aanmelden gratis. TODO: definitief verdienmodel.' }
          - { question: 'Wordt mijn adres zichtbaar?', answer: 'Nee. Op de site staan alleen je plaats en een gebied op de kaart. Je adres deel je zelf, pas nadat je een aanvraag hebt geaccepteerd.' }
      - type: form
        background: primary
        anchor: aanmelden
        heading: 'Meld je oven aan'
        text: 'Vertel kort iets over je oven. We nemen contact op om hem samen online te zetten.'
        form: oven_aanmelden
        success_message: 'Dank je! We nemen zo snel mogelijk contact met je op.'

  - slug: zo-werkt-het
    title: 'Zo werkt het'
    menus: [main]
    meta_description: 'Zo werkt The Mud Room: een oven vinden en aanvragen, of je oven aanbieden. Met duidelijke afspraken over verantwoordelijkheid.'
    blocks:
      - type: hero
        background: none
        heading: 'Zo werkt The Mud Room'
        heading_level: h1
        text: 'Voor wie een oven zoekt en voor wie er een heeft.'
      - type: tabs
        background: none
        heading: 'Stap voor stap'
        tabs:
          - tab: 'Ik zoek een oven'
            text: "1. Zoek een oven op plaats of postcode. Je ziet meteen de prijs, wat je kunt laten stoken en de huisregels.\n\n2. Vraag een plekje aan via het formulier op de pagina van de oven. Vertel wat je wilt stoken: soort stook, aantal stukken, kleisoort en of je glazuur gebruikt.\n\n3. De eigenaar reageert zelf per mail. Samen spreek je af wanneer je je werk brengt.\n\n4. Je brengt je werk, de eigenaar stookt, jij haalt het op. Je betaalt rechtstreeks aan de eigenaar."
          - tab: 'Ik heb een oven'
            text: "1. Meld je oven aan via het formulier.\n\n2. We maken kennis en zetten je oven samen online, met foto's, prijs en huisregels.\n\n3. Aanvragen komen in je mail. Jij beslist of je ze accepteert.\n\n4. Je spreekt zelf af, stookt en rekent zelf af."
      - type: text
        background: muted
        width: narrow
        text: "## Verantwoordelijkheid\n\nJe huurt ruimte in een oven. Wat je erin zet, is jouw verantwoordelijkheid. Beschadigt je werk of glazuur de platen of de oven, bijvoorbeeld doordat glazuur druipt, dan betaal je de schade zelf.\n\nElke eigenaar legt zijn eigen huisregels en schadetarief vast. Je gaat daar bij elke aanvraag mee akkoord.\n\nThe Mud Room brengt mensen samen en is zelf geen partij in de afspraak tussen jou en de eigenaar."
      - type: faq
        background: none
        heading: 'Veelgestelde vragen'
        items:
          - { question: 'Hoe betaal ik?', answer: 'Rechtstreeks aan de eigenaar, op de manier die jullie samen afspreken.' }
          - { question: 'Wat als mijn werk mislukt?', answer: 'Stoken blijft ambacht. Een mislukt stuk is jouw risico, net als in je eigen oven. Volg de huisregels en lees de Library om de kans te verkleinen.' }
          - { question: 'Kan ik zelf komen stoken?', answer: 'Bij ovens met de optie "Zelf stoken" wel. Bij "Ik stook voor je" stookt de eigenaar.' }
          - { question: 'Komen er ook ovens buiten Zuid-Holland?', answer: 'We beginnen in Zuid-Holland. Laat je gegevens achter op de pagina Ovens, dan hoor je het als er een oven bij jou in de buurt komt.' }
      - type: call_to_action
        background: primary
        heading: 'Klaar om te stoken?'
        buttons:
          - { label: 'Zoek een oven', link: '/ovens', variant: primary }
          - { label: 'Meld je oven aan', link: '/oven-aanbieden', variant: secondary }

  - slug: over
    title: 'Over The Mud Room'
    menus: [footer]
    meta_description: 'Waarom The Mud Room bestaat: keramisten zonder oven en ovens met ruimte over bij elkaar brengen.'
    blocks:
      - type: media_text
        background: none
        heading: 'Waarom The Mud Room'
        heading_level: h1
        text: "TODO: persoonlijk verhaal van de oprichter. Kern: ik ben keramist (Tukang Payuk) zonder eigen oven, een nieuwe oven is duur, en om me heen staan ovens halfleeg. The Mud Room brengt die twee bij elkaar."
        image: 'TODO: foto van de oprichter aan het werk'
        image_position: right
      - type: call_to_action
        background: muted
        heading: 'Doe mee'
        buttons:
          - { label: 'Zoek een oven', link: '/ovens', variant: primary }
          - { label: 'Meld je oven aan', link: '/oven-aanbieden', variant: secondary }

  - slug: contact
    title: Contact
    menus: [footer]
    meta_description: 'Neem contact op met The Mud Room.'
    blocks:
      - type: form
        background: none
        heading: 'Contact'
        heading_level: h1
        text: 'Vraag of idee? Stuur een bericht, of mail naar hallo@themudroom.nl.'
        form: contact

inspiration:
  - url: 'https://www.instagram.com/meoto.studio/'
    likes: [sfeer, fotografie]
    note: 'Japans geïnspireerd: rustig, ingetogen, het werk staat centraal'
  - url: 'https://www.instagram.com/ikkai.ceramics/'
    likes: [sfeer, kleur]
    note: 'Gedempte, aardse kleuren en veel rust'
  - url: 'https://www.instagram.com/floriangadsby/'
    likes: [fotografie, sfeer]
    note: 'Ambacht en proces, natuurlijk licht'
  - url: 'https://www.instagram.com/seladon_keramiek/'
    likes: [kleur]
    note: 'Seladonglazuur: bron van de gekozen stijlrichting'

new_blocks:
  - handle: kiln_finder
    name: 'Ovenzoeker'
    purpose: 'Overzicht van de collectie ovens: filters (plaats of postcode, soort stook, aanbod), een kaart met een marker per oven en een lijst met ovenkaarten inclusief prijs. Op mobiel eerst de lijst, met een knop om de kaart te tonen. De kaart (Leaflet + OpenStreetMap) laadt pas na cookietoestemming; tot dan blijft de lijst bruikbaar. Markers staan op een afgeronde of licht verschoven positie, nooit op het exacte adres. Lege staat: tekst met een verwijzing naar het wachtlijstformulier.'
    fields: [heading, text]
    used_on: [ovens]

open_points:
  - 'Collectie ovens, detailtemplate, card-partial en formulieren bouwen (zie sectie Maatwerk).'
  - 'Module news hernoemen naar Library: route /library, labels in het CP en de categorieën Beginnen, Biscuit, Glazuur, Ovens, Aanleveren.'
  - 'Eerste 3 tot 5 Library-artikelen schrijven (o.a. biscuit of glazuur, druipend glazuur voorkomen, werk aanleveren, standaard stookschema''s).'
  - 'Eerste ovens in Zuid-Holland: gegevens, prijzen, huisregels en foto''s per eigenaar.'
  - 'Richtprijzen en standaard schadetarief (bijv. nieuwe ovenplaat) bepalen.'
  - 'Tekst algemene voorwaarden: bemiddeling, verantwoordelijkheid van de huurder, geen partij in de afspraak. Laten nakijken.'
  - 'Privacyverklaring aanvullen: gegevens van eigenaren, aanvragers en de wachtlijst; adres nooit openbaar.'
  - 'Mailbox of doorstuuradres hallo@themudroom.nl instellen.'
  - 'Transactionele mail instellen voor formuliermails (bijv. Postmark, Resend of Mailgun).'
  - 'Logo/woordmerk, favicon en deelafbeelding.'
  - 'Instagram-URL voor de global Social media.'
  - "Foto's voor hero, media & tekst en de Over-pagina."
  - 'KvK-nummer, btw-nummer en juridische naam (of de site onder Tukang Payuk of een eigen inschrijving valt).'
  - 'Verdienmodel na de start (fee per boeking of abonnement voor eigenaren): nog niet in V1.'
---

# Projectbrief: The Mud Room

## Samenvatting
The Mud Room (themudroom.nl) brengt keramisten zonder oven en oven-eigenaren met ruimte over bij elkaar, te beginnen in Zuid-Holland. V1 is een Statamic-site waarop je ovens vindt met prijs en huisregels, en een plekje aanvraagt per mail naar de eigenaar. Er zijn nog geen accounts en geen betalingen. Het doel van V1 is aantonen dat beide kanten meedoen: 10 ovens, 25 zoekers en 5 gelukte stoken in ongeveer twee maanden.

## Analyse
- Er is geen huidige site.
- **Kiln Share** (VK) is een gratis gids met een kaart waarop potters een oven zoeken. Afspraken en prijzen regelen ze buiten het platform. Er is meer vraag dan aanbod, er staan geen prijzen op en de UI is verouderd.
- **KilnSpace** (Bullseye Glass) is een gids voor glasovens. De eigenaren bepalen zelf wie hun oven mag gebruiken.
- In Nederland is geen vergelijkbaar platform gevonden. Mensen zoeken nu via Facebook-groepen, gilden, scholen en losse studio's.

**Conclusies**
1. Er is een gat in de Nederlandse markt, en in het buitenland werkt het concept al.
2. Het aanbod aan ovens is de bottleneck. Eigenaren krijgen daarom een even sterke ingang als zoekers.
3. Vertrouwen en duidelijkheid onderscheiden ons: gestandaardiseerde huisregels, een helder verantwoordelijkheidsmodel en kennis in de Library.
4. De kaart is het hart van het product. Een lege regio vangen we op met de wachtlijst.
5. Twee doelgroepen, elk met één hoofdactie, in zo min mogelijk stappen.
6. De prijs is altijd zichtbaar, en de UI is modern en rustig.

## Doelen en doelgroepen
| Doelgroep | Belangrijkste taken | Hoofdactie |
|---|---|---|
| Keramist zonder oven | Oven in de buurt vinden, prijs en regels zien, aanvragen | Zoek een oven |
| Oven-eigenaar | Snappen wat het oplevert en wat er verwacht wordt, aanmelden | Meld je oven aan |
| Beginnende stoker of eigenaar | Leren hoe stoken werkt | Naar de Library |

## Tone of voice
Helder, warm, nuchter en uitnodigend. Je spreekt mensen aan met "je", houdt zinnen kort en gebruikt alleen jargon dat wordt uitgelegd. Geen eyebrows.
> Je werk is klaar, alleen de oven nog. Vind er een bij jou in de buurt.

## Structuur
| Pagina | URL | Menu | Waarom |
|---|---|---|---|
| Home | `/` | — | Beide ingangen, voorbeeldovens, uitleg en wachtlijst |
| Ovens | `/ovens` | main | De ovenzoeker: het hart van het product |
| Oven (detail) | `/ovens/{slug}` | — | Alles om een beslissing te nemen, plus de aanvraag |
| Oven aanbieden | `/oven-aanbieden` | main | De aanbodkant werven, want daar zit de bottleneck |
| Zo werkt het | `/zo-werkt-het` | main | De werkwijze en de verantwoordelijkheid in gewone taal |
| Library | `/library` | main | Kennis (module news, hernoemd) |
| Over The Mud Room | `/over` | footer | Het verhaal van de oprichter, voor vertrouwen |
| Contact | `/contact` | footer | Standaard |
| Privacyverklaring, Algemene voorwaarden | standaard | legal | Standaard, met eigen teksten |

De headerknop is **Meld je oven aan**. "Zoek een oven" staat in de hero en in het menu (Ovens).

## Maatwerk
Dit valt buiten de standaardblokken en moet Claude Code apart bouwen.

### Collectie `ovens` (route `/ovens/{slug}`)
| Veld | Type | Opmerking |
|---|---|---|
| `title` | text | Naam van de oven of het atelier |
| `owner_name` | text | Voornaam van de eigenaar, wordt getoond |
| `owner_email` | text | **Niet openbaar**; ontvanger van aanvragen |
| `owner_instagram` | text | Optioneel |
| `city` | text | Wordt getoond |
| `area` | text | Wijk of gebied, wordt getoond |
| `postal_code` | text | **Niet openbaar**; voor de kaart |
| `latitude`, `longitude` | float | Automatisch uit de postcode via PDOK Locatieserver, afgerond of licht verschoven |
| `kiln_type` | select | Elektrisch toplader, elektrisch voorlader, gas, raku |
| `max_temperature` | integer | °C |
| `volume_liters` | integer | Optioneel |
| `shelf_size` | text | Bijvoorbeeld Ø 40 cm |
| `shelves` | integer | Aantal platen |
| `frequency` | text | Bijvoorbeeld "elke 2 weken" |
| `service` | checkboxes | `stook_voor_je` (Ik stook voor je), `zelf_stoken` (Zelf stoken) |
| `clay_types` | checkboxes | Aardewerk, steengoed, porselein |
| `offers` | grid | Per regel: `firing` (Biscuitstook, Glazuurstook, ...), `price` (decimal), `unit` (per plaat / per stook / per stuk), `note` |
| `experience` | select | `beginner`, `ervaren`; bij `ervaren` een badge "Ervaren stoker" |
| `about` | textarea | Tekst van de eigenaar |
| `house_rules` | list | Huisregels |
| `damage_fee` | text | Bijvoorbeeld "nieuwe ovenplaat € …" |
| `photos` | assets | Eerste foto is de hoofdfoto |

Taxonomieën: `regio` (startwaarde: Zuid-Holland) en `stooktype`.

### Card-partial ovens
Gebruikt door `latest_entries` (collectie ovens) en `kiln_finder`. Toont de hoofdfoto (16:10), de titel met de laagste prijs en eenheid rechts, dan plaats · type · maximale temperatuur, dan tags voor de soorten stook en het aanbod, en een link "Bekijk deze oven".

### Detailtemplate oven
Volgorde, zoals in de mockup:
1. **Kop:** kruimelpad (Ovens / plaats / titel), H1, plaats en gebied, de ervaringsbadge, en "vanaf € … per …"
2. **Foto's:** één grote en twee kleine. Op mobiel alleen de grote.
3. **Twee kolommen.** De rechterkolom is 24rem breed en sticky.
   - **Links:**
     - Over deze oven
     - Kenmerken (dl-raster)
     - Wat je kunt boeken (een kaart per `offers`-regel, plus tags)
     - Huisregels (checklist)
     - Blok "Jouw verantwoordelijkheid" op `surface-muted`, met `damage_fee` en een link naar het Library-artikel over druipend glazuur
     - Locatie: een kaart met alleen een cirkel rond het gebied, die laadt na cookietoestemming, met de tekst dat je het adres na acceptatie krijgt
   - **Rechts:** het formulier `aanvraag`, met de prijs in de kop
4. **Mobiel:** het formulier staat onder de inhoud, met een vaste balk onderaan (prijs en knop naar `#aanvraag`).
5. **Onderaan:** `latest_entries` met de collectie ovens, kop "Meer ovens in de buurt", bij voorkeur gefilterd op dezelfde regio en zonder de huidige oven.

### Formulieren
| Handle | Velden | Mail naar |
|---|---|---|
| `oven_zoeken` | naam, email, plaats of postcode, soort stook (weet ik nog niet / biscuit / glazuur / allebei) | Beheerder |
| `oven_aanmelden` | naam, email, plaats, type oven, ruwe inhoud, aanbod (ik stook voor je / zelf stoken), Instagram (optioneel), opmerkingen | Beheerder |
| `aanvraag` | naam, email, soort stook, aantal stukken, grootste stuk (cm), kleisoort, glazuur ja/nee, gewenste periode, opmerkingen, **akkoord met huisregels en verantwoordelijkheid (verplicht)**; verborgen veld `oven` | `owner_email` van de oven, met de beheerder in BCC; bevestiging naar de aanvrager |

De aanvraagmail bevat de huisregels en het schadetarief zoals ze op het moment van aanvragen golden, zodat het akkoord achteraf te herleiden is.

## Ontwerp
Gekozen richting: **B · Seladon.** Koel en kalm, groengrijs zoals een seladonglazuur. De richting sluit aan bij de rustige, Japans geïnspireerde keramiekaccounts die als inspiratie zijn genoemd (Meoto, IKKAI, Florian Gadsby, SELADON keramiek). De sfeer komt uit de kleur en de fotografie, de helderheid uit een strakke, functionele UI zonder eyebrows.

Lettertype: **Hanken Grotesk** (variabel) voor koppen en tekst.

| Contrastpaar | Ratio |
|---|---|
| primary-contrast op primary | 7,3:1 |
| secondary-contrast op secondary | 11,0:1 |
| ink op surface | 16,4:1 |
| ink op surface-muted | 15,0:1 |
| ink-muted op surface | 6,9:1 |
| ink-muted op surface-muted | 6,3:1 |
| primary (links) op surface | 7,3:1 |
| primary (links) op surface-muted | 6,7:1 |

Alle paren halen WCAG AA.

## Open punten
| Punt | Wie |
|---|---|
| Collectie, templates, partial, formulieren en `kiln_finder` bouwen | Claude Code / ontwikkelaar |
| Library inrichten en de eerste 3 tot 5 artikelen | Oprichter |
| Eerste ovens met gegevens, prijzen, regels en foto's | Oprichter, via Instagram-outreach |
| Richtprijzen en standaard schadetarief | Oprichter |
| Algemene voorwaarden en privacyverklaring, laten nakijken | Oprichter |
| hallo@themudroom.nl en transactionele mail | Oprichter |
| Logo, favicon, deelafbeelding en foto's | Oprichter |
| Instagram-URL, KvK- en btw-gegevens | Oprichter |
| Verdienmodel na de start | Later |
