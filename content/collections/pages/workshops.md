---
id: workshops
blueprint: page
title: Workshops
page_builder:
  -
    id: workshops-1-directory
    type: directory
    enabled: true
    background: none
    heading: 'Keramiekworkshops in heel Nederland'
    heading_level: h1
    collection: workshops
    filters:
      - techniek
      - niveau
      - datum
      - provincie
      - afstand
    views:
      - lijst
  -
    id: workshops-2-call_to_action
    type: call_to_action
    enabled: true
    background: muted
    heading: 'Geef je zelf workshops?'
    text:
      -
        type: paragraph
        content:
          -
            type: text
            text: 'Deel wat je weet met andere kleiliefhebbers. Zet je workshops gratis op The Mud Room, boeken gaat via je eigen site.'
    buttons:
      -
        id: workshops-2-call_to_action-buttons-1
        label: 'Je studio aanmelden'
        link: /aanmelden
        variant: primary
meta_description: 'Keramiekworkshops en -cursussen in heel Nederland, van draaischijf voor beginners tot glazuren mengen.'
seo:
  description: 'Keramiekworkshops en -cursussen in heel Nederland, van draaischijf voor beginners tot glazuren mengen.'
---
