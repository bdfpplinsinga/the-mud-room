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
            text: 'Zet ze gratis op The Mud Room. Boeken gaat via je eigen site.'
    buttons:
      -
        id: workshops-2-call_to_action-buttons-1
        label: 'Workshop aanmelden'
        link: '/aanmelden#aanmelden'
        variant: primary
meta_description: 'Keramiekworkshops en -cursussen in heel Nederland, van draaischijf voor beginners tot glazuren mengen.'
seo:
  description: 'Keramiekworkshops en -cursussen in heel Nederland, van draaischijf voor beginners tot glazuren mengen.'
---
