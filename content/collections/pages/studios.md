---
id: studios
blueprint: page
title: "Studio's"
page_builder:
  -
    id: studios-1-directory
    type: directory
    enabled: true
    background: none
    heading: "Alle keramiekstudio's van Nederland"
    heading_level: h1
    collection: studios
    filters:
      - type
      - provincie
      - afstand
      - nu_open
    views:
      - lijst
      - kaart
  -
    id: studios-2-call_to_action
    type: call_to_action
    enabled: true
    background: muted
    heading: 'Staat jouw studio er nog niet tussen?'
    text:
      -
        type: paragraph
        content:
          -
            type: text
            text: 'Meld je gratis aan. Staat je studio er al wel op, dan kun je het profiel claimen en aanvullen.'
    buttons:
      -
        id: studios-2-call_to_action-buttons-1
        label: 'Meld je studio aan'
        link: /aanmelden
        variant: primary
      -
        id: studios-2-call_to_action-buttons-2
        label: 'Claim je profiel'
        link: '/aanmelden#aanmelden'
        variant: ghost
meta_description: "Alle keramiekstudio's, open ateliers en pottenbakkerijen van Nederland. Zoek op plaats, aanbod en faciliteiten."
seo:
  description: "Alle keramiekstudio's, open ateliers en pottenbakkerijen van Nederland. Zoek op plaats, aanbod en faciliteiten."
---
