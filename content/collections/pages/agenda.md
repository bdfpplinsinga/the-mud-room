---
id: agenda
blueprint: page
title: Agenda
page_builder:
  -
    id: agenda-1-directory
    type: directory
    enabled: true
    background: none
    heading: Keramiekagenda
    heading_level: h1
    collection: agenda
    filters:
      - soort
      - datum
      - provincie
      - gratis
    views:
      - lijst
      - kaart
  -
    id: agenda-2-call_to_action
    type: call_to_action
    enabled: true
    background: muted
    heading: 'Organiseer je iets met keramiek?'
    text:
      -
        type: paragraph
        content:
          -
            type: text
            text: 'Markt, open atelier, expositie of stookdag: zet het gratis in de agenda, zodat makers en liefhebbers elkaar vinden.'
    buttons:
      -
        id: agenda-2-call_to_action-buttons-1
        label: 'Event aanmelden'
        link: /aanmelden/event
        variant: primary
meta_description: 'Keramiekmarkten, open ateliers, exposities en stookdagen in heel Nederland.'
seo:
  description: 'Keramiekmarkten, open ateliers, exposities en stookdagen in heel Nederland.'
---
