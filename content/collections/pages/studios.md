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
    heading: "Ateliers en keramiekstudio's in heel Nederland"
    heading_level: h1
    intro: 'Van het atelier van een keramist waar je mooi handgemaakt werk vindt, tot een studio waar je zelf leert draaien. Filter op type om te vinden wat je zoekt.'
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
        link: /aanmelden/studio
        variant: primary
      -
        id: studios-2-call_to_action-buttons-2
        label: 'Claim je profiel'
        link: '/aanmelden#claimen'
        variant: ghost
meta_description: "Ateliers van keramisten, keramiekstudio's en pottenbakkerijen in heel Nederland. Vind mooi handgemaakt keramiek of een plek om zelf te leren."
seo:
  description: "Ateliers van keramisten, keramiekstudio's en pottenbakkerijen in heel Nederland. Vind mooi handgemaakt keramiek of een plek om zelf te leren."
---
