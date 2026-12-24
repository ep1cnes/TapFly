# TapFly design system

Idea: a small shop in the evening (pizzeria first, salons as other versions). Stamp ink, paper, a warm lamp. Tokens live in `assets/css/site.css`; page styles in `assets/css/page-<key>.css`.

## Colour
- Night `#101726` (header, footer, photo sections) and dusk blue `#1B2747` (flat dark bands).
- Page: dim stone `#DCDEDD` and `#CDD1D1`. Paper `#F0EFEB` only where something really is paper: cards, receipts, forms.
- Stamp blue `#1D3A9E`: stamps, links, large prices, the main button on light ground. On dark ground the button is paper.
- Card colour `--pass`, one per version: green `#1F5D4C` (general, restaurants), terracotta `#A8452C` (hair), purple `#64305F` (nails). Other trades' sample cards on the home page have their own colours (barber green, nails purple). Marker yellow `#F0C419`: only facts still missing.

## Photographs
AI-generated (kie.ai), one look: evening, one warm lamp, blue window, hands and objects only, no faces, no lettering. The footer says so. Use `photo('name')`; files are in `assets/img/foto/`. Never use one as a picture of the founder, a client or a finished job.

## Movement
One scene: on the home page the first bit of scrolling moves the stamps from the paper card to the phone (`assets/js/page-home.js`). The headline stays in view, and on wide screens the scene holds for a quarter of a screen. Nothing else is pinned. Without script or with reduced motion the finished picture is shown.

## Type
- Bricolage Grotesque, narrow: headlines and prices. Instrument Sans: everything else. Both self-hosted (OFL).
- Left aligned. Large headlines stop at 5.25rem.

## Objects
Paper card with a stamp carrying the tilted F of the logo, phone with wallet card, counter stand, receipt, signed sheet. Shared drawings are in `app/art/`. All show the invented "Salon Vzorec" ("Sample Salon" in English) and are labelled as samples.

## Rules
- One main action: "Želim kartico" / "Get your card", leading to the contact form. It is red (`--red`, `.btn-get`) everywhere and nothing else is; next to it in the header is an underlined Account link. No headings about a visit from us. Every page opens differently.
- Tables and ruled rows instead of card grids. No gradients, glass, badges or icon tiles.
- Stamps mark something earned or promised, never decoration.
- Texts are written in both languages with `t('sl', 'en')`. Owner facts go through `need()`.

## Versions
`general` is the default; `restaurants`, `hair` and `nails` wait until the owner switches on `/en/admin`. Write shared copy with "lokal" / "business" / "customer"; `words()` in `app/site.php` adapts it. What differs goes in `app/sites/<key>.php`, photos in `assets/img/foto/<key>/` (missing ones fall back to the next folder). A new version needs a row in `sites()`, a texts file, and an icon and a line in `app/pages/admin.php`. The choice is stored in the `settings` table, so switching needs no deploy.
