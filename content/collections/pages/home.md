---
id: home
blueprint: page
title: Home
page_builder:
  -
    id: home-1-search
    type: search
    enabled: true
    background: primary
    heading: 'Waar wil jij met klei aan de slag?'
    heading_level: h1
    background_image: home/home-hero-atelier.jpg
    overlay: '80'
    text:
      -
        type: paragraph
        content:
          -
            type: text
            text: "Een keramiek-community van makers, voor makers en natuurlijk voor liefhebbers. Vind ateliers, studio's, workshops en markten in heel Nederland."
    quick_links:
      -
        id: home-1-search-quick_links-1
        label: 'Draaischijf voor beginners'
        link: '/workshops?niveau=beginner&techniek=draaischijf'
      -
        id: home-1-search-quick_links-2
        label: 'Ateliers van makers'
        link: '/studios?type=maker'
      -
        id: home-1-search-quick_links-3
        label: Stookservice
        link: '/studios?faciliteit=stookservice'
  -
    id: home-2-cards
    type: cards
    enabled: true
    background: none
    heading: 'Waar heb je zin in?'
    variant: tegels
    cards:
      -
        id: home-2-cards-cards-1
        image: home/tegel-lessen-en-workshops.jpg
        title: 'Lessen en workshops'
        link: /workshops
      -
        id: home-2-cards-cards-2
        image: home/tegel-open-ateliers.jpg
        title: 'Open ateliers'
        link: '/studios?type=open-atelier'
      -
        id: home-2-cards-cards-3
        image: home/tegel-ateliers-van-makers.jpg
        title: 'Ateliers van makers'
        link: '/studios?type=maker,verkoop'
      -
        id: home-2-cards-cards-4
        image: home/tegel-stookservice.jpg
        title: Stookservice
        link: '/studios?faciliteit=stookservice'
      -
        id: home-2-cards-cards-5
        image: home/tegel-agenda.jpg
        title: Agenda
        link: /agenda
      -
        id: home-2-cards-cards-6
        image: home/tegel-voor-beginners-v2.jpg
        title: 'Voor beginners'
        link: '/workshops?niveau=beginner'
  -
    id: home-3-latest_entries
    type: latest_entries
    enabled: true
    background: muted
    heading: Binnenkort
    collection: agenda
    buttons:
      -
        id: home-3-latest_entries-buttons-1
        label: 'Bekijk de hele agenda'
        link: /agenda
        variant: ghost
  -
    id: home-4-latest_entries
    type: latest_entries
    enabled: true
    background: none
    heading: 'Workshops om te boeken'
    collection: workshops
    buttons:
      -
        id: home-4-latest_entries-buttons-1
        label: 'Bekijk alle workshops'
        link: /workshops
        variant: ghost
  -
    id: home-5-latest_entries
    type: latest_entries
    enabled: true
    background: muted
    heading: 'Bij makers op bezoek'
    text:
      -
        type: paragraph
        content:
          -
            type: text
            text: 'Keramisten die hun eigen werk maken. Loop binnen, kijk mee en neem iets moois mee naar huis.'
    collection: studios
    filter: 'type=maker,verkoop'
    buttons:
      -
        id: home-5-latest_entries-buttons-1
        label: 'Bekijk alle ateliers van makers'
        link: '/studios?type=maker'
        variant: ghost
  -
    id: home-6-latest_entries
    type: latest_entries
    enabled: true
    background: none
    heading: 'Nieuw in de community'
    collection: studios
    sort: nieuwste
    buttons:
      -
        id: home-6-latest_entries-buttons-1
        label: "Bekijk alle studio's"
        link: /studios
        variant: ghost
  -
    id: home-7-call_to_action
    type: call_to_action
    enabled: true
    background: primary
    heading: 'Maak je zelf keramiek?'
    text:
      -
        type: paragraph
        content:
          -
            type: text
            text: 'Dan hoor je erbij. Grote kans dat je atelier of studio er al op staat: claim je profiel, vul het aan en zet je workshops en open dagen erbij. Gratis.'
    buttons:
      -
        id: home-7-call_to_action-buttons-1
        label: 'Zoek je atelier of studio'
        link: /studios
        variant: secondary
      -
        id: home-7-call_to_action-buttons-2
        label: 'Meld je atelier of studio aan'
        link: /aanmelden/studio
        variant: ghost
  -
    id: home-8-latest_entries
    type: latest_entries
    enabled: true
    background: none
    heading: 'Verhalen uit de klei'
    collection: news
    buttons:
      -
        id: home-8-latest_entries-buttons-1
        label: 'Alle verhalen'
        link: /nieuws
        variant: ghost
  -
    id: home-9-newsletter
    type: newsletter
    enabled: true
    background: muted
    heading: 'Elke maand de keramiekagenda in je mail'
    text:
      -
        type: paragraph
        content:
          -
            type: text
            text: 'Markten, open ateliers, nieuwe workshops en verhalen van makers, bij jou in de buurt.'
meta_description: "Keramiek-community van makers, voor makers en liefhebbers. Vind ateliers, studio's, workshops en markten in heel Nederland."
seo:
  description: "Keramiek-community van makers, voor makers en liefhebbers. Vind ateliers, studio's, workshops en markten in heel Nederland."
---
