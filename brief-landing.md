---
project:
  name: 'The Mud Room'
  slug: the-mud-room
  url: 'https://themudroom.nl'
  current_site:

modules: [seo]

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
    - 'Header zonder hoofdmenu: alleen logo en de headerknop. De headerknop blijft ook op mobiel zichtbaar (geen hamburger zolang het menu leeg is).'
    - 'Formulier aanmelden: de keuze "Ik zoek een oven / Ik heb een oven" als twee grote keuzeknoppen naast elkaar; het veld "Wat voor oven heb je?" verschijnt alleen bij "Ik heb een oven".'

globals:
  company:
    company_name: 'The Mud Room'
    legal_name: TODO
    organization_type: Organization
    coc_number: TODO
    vat_number: TODO
    email: 'hallo@themudroom.nl'
    country: Nederland
  social:
    social_links:
      - { platform: instagram, url: 'TODO: URL van het Instagram-account van The Mud Room' }
  general:
    logo: 'TODO: woordmerk The Mud Room'
    favicon: 'TODO: profielfoto van Instagram als favicon'
    share_image: 'TODO: deelafbeelding 1200x630'
    footer_text: 'The Mud Room brengt keramisten zonder oven en oven-eigenaren in Zuid-Holland bij elkaar.'
    buttons:
      - { label: 'Meld je aan', link: '#aanmelden', variant: primary }

pages:
  - slug: home
    title: Home
    menus: []
    meta_description: 'Geen keramiekoven? Binnenkort stook je bij iemand in de buurt. The Mud Room brengt keramisten en oven-eigenaren in Zuid-Holland bij elkaar. Meld je aan.'
    blocks:
      - type: hero
        background: none
        heading: 'Geen oven? Binnenkort stook je bij iemand in de buurt.'
        heading_level: h1
        text: 'The Mud Room brengt keramisten zonder oven en oven-eigenaren in Zuid-Holland bij elkaar. We starten binnenkort. Meld je nu aan, dan ben je er als eerste bij.'
        buttons:
          - { label: 'Ik zoek een oven', link: '#aanmelden', variant: primary }
          - { label: 'Ik heb een oven', link: '#aanmelden', variant: secondary }
        image: 'TODO: geglazuurd werk op een ovenplaat, net uit de oven'
      - type: cards
        background: muted
        heading: 'Voor wie is The Mud Room?'
        cards:
          - { title: 'Je zoekt een oven', description: 'Je maakt keramiek, maar hebt geen eigen oven. Straks vind je een oven bij jou in de buurt, met de prijs en de huisregels er meteen bij.', link: '#aanmelden' }
          - { title: 'Je hebt een oven', description: 'Je stookt weleens een halflege oven. Verhuur de lege plekken aan keramisten in de buurt en verdien je oven terug. Jij bepaalt de prijs en de regels.', link: '#aanmelden' }
      - type: steps
        background: none
        heading: 'Zo gaat het werken'
        steps:
          - { title: 'Vind een oven', description: 'Zoek op plaats en zie meteen de prijs en de huisregels.' }
          - { title: 'Vraag een plekje aan', description: 'Vertel wat je wilt stoken. De eigenaar reageert zelf.' }
          - { title: 'Breng, stook, haal op', description: 'Je spreekt samen af wanneer je je werk brengt en weer ophaalt.' }
      - type: features
        background: muted
        heading: 'Duidelijke afspraken'
        items:
          - { icon: currency-euro, title: 'Prijs vooraf zichtbaar', description: 'Per plaat, per stook of per stuk. Geen verrassingen achteraf.' }
          - { icon: clipboard-document-check, title: 'Huisregels per oven', description: 'Welke klei, welke temperatuur, hoe je aanlevert. Je ziet het voordat je aanvraagt.' }
          - { icon: shield-check, title: 'Je werk, jouw verantwoordelijkheid', description: 'Gaat er iets mis door je eigen werk of glazuur, dan betaal je de schade zelf.' }
          - { icon: map-pin, title: 'Je adres blijft privé', description: 'Op de site staat alleen je plaats. Je adres deel je pas na een afspraak.' }
      - type: faq
        background: none
        heading: 'Veelgestelde vragen'
        items:
          - { question: 'Wanneer gaat The Mud Room van start?', answer: 'We starten in Zuid-Holland zodra de eerste ovens erop staan. Wie zich aanmeldt, hoort het als eerste.' }
          - { question: 'Wat kost het?', answer: 'Aanmelden is gratis. Voor een stook betaal je de prijs die de eigenaar vraagt, rechtstreeks aan de eigenaar.' }
          - { question: 'Wat als er iets misgaat in de oven?', answer: 'Wie ruimte huurt, is verantwoordelijk voor eigen werk en glazuur. Ontstaat er schade, bijvoorbeeld door druipend glazuur, dan betaalt de huurder die. Elke eigenaar legt zijn huisregels en schadetarief vooraf vast.' }
          - { question: 'Ik heb een oven, maar weinig ervaring. Kan ik meedoen?', answer: "Ja. Je kunt bijvoorbeeld beginnen met alleen biscuitstook, en we helpen je met uitleg en stookschema's." }
      - type: form
        background: primary
        anchor: aanmelden
        heading: 'Meld je aan'
        text: 'Zoek je een oven of heb je er een? Laat je gegevens achter. We houden je op de hoogte en nemen contact op zodra we in jouw buurt starten.'
        form: aanmelden
        success_message: 'Dank je voor je aanmelding! We laten van ons horen zodra we in jouw buurt starten.'

inspiration:
  - url: 'https://www.instagram.com/meoto.studio/'
    likes: [sfeer, fotografie]
    note: 'Japans geïnspireerd: rustig, ingetogen, het werk staat centraal'
  - url: 'https://www.instagram.com/seladon_keramiek/'
    likes: [kleur]
    note: 'Seladonglazuur: bron van de gekozen stijlrichting'

new_blocks: []

open_points:
  - 'Formulier aanmelden aanmaken (velden in de sectie Formulier hieronder) met een mailnotificatie naar de beheerder.'
  - 'Mailbox of doorstuuradres hallo@themudroom.nl, en transactionele mail voor de formuliermails.'
  - 'Privacyverklaring: welke gegevens (naam, e-mail, plaats, oven, Instagram), waarvoor en hoe lang; afmelden op verzoek.'
  - 'Algemene voorwaarden pas nodig bij de volledige site; voor de landing uit het legal-menu laten.'
  - 'Hero-foto, logo/woordmerk, favicon en deelafbeelding.'
  - 'Instagram-URL voor de global Social media.'
  - 'KvK-nummer, btw-nummer en juridische naam.'
  - 'Na de landing: de volledige site bouwen volgens brief.md (ovens, detailpagina, Library).'
---

# Projectbrief: The Mud Room, landingspagina (fase 0)

## Samenvatting
Een landingspagina op themudroom.nl om aanmeldingen te verzamelen van keramisten die een oven zoeken en van oven-eigenaren, in Zuid-Holland. Het is één pagina, met een privacyverklaring. De volledige site volgt later volgens `brief.md`; deze landing wordt dan de basis van de homepage.

## Waarom een aparte landing
De homepage uit `brief.md` toont ovens, en die zijn er nog niet. Deze landing belooft niets wat er nog niet is: hij legt uit wat er komt en vraagt mensen om zich aan te melden. Zo heb je meteen een link voor Instagram en voor je DM's.

## Doel
Aanmeldingen van beide kanten. Het doel voor de start blijft: 10 ovens en 25 zoekers in Zuid-Holland.

## Structuur
Eén pagina, zonder hoofdmenu. De headerknop "Meld je aan" en beide hero-knoppen springen naar het formulier (`#aanmelden`).

1. **Hero:** wat het is, met "binnenkort" erin
2. **Voor wie** (`cards`, 2 kaarten zonder afbeelding): zoekers en eigenaren
3. **Zo gaat het werken** (`steps`)
4. **Duidelijke afspraken** (`features`), waaronder de verantwoordelijkheidsregel en het privé houden van het adres
5. **FAQ:** start, kosten, schade, weinig ervaring
6. **Formulier** op `primary`

## Formulier `aanmelden`
| Veld | Type | Verplicht | Opmerking |
|---|---|---|---|
| `rol` | radio: `zoek` (zoek een oven), `heb` (heb een oven) | ja | Standaard `zoek` |
| `naam` | text | ja | |
| `email` | email | ja | |
| `plaats` | text | ja | |
| `oven` | text | nee | Alleen zichtbaar bij `rol = heb`; placeholder "bijv. elektrische toplader, tot 1280 °C" |
| `instagram` | text | nee | Placeholder "@" |

De mailnotificatie gaat naar hallo@themudroom.nl met de rol in het onderwerp, bijvoorbeeld "Nieuwe aanmelding: heb een oven, Delft". Exporteer de inzendingen via het CP naar CSV om de outreach bij te houden.

## Ontwerp
Stijlrichting **B · Seladon** (zie `brief.md`). Alle contrastparen halen WCAG AA, de laagste is 6,3:1. Hanken Grotesk.

## Open punten
Zie `open_points`. Wat je minimaal nodig hebt om live te gaan:
- het formulier
- de privacyverklaring
- een hero-foto (eventueel tijdelijk een foto van je eigen werk)
- een werkend e-mailadres
