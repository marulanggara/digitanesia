# Design System — Digitanesia Landing Page

Source of truth: `preview.html` (markup), `styles.css` (grouped by page section) and `main.js`. The original brief is kept in `DESIGN.v1.md`.

## 1. Direction

White canvas, large type, product mockups and photos carry the page. Dark teal sections break up the light ones. Copy, contacts, quotes and photos are placeholders.

**Logo:** `img/logo/` — full logo and icon, each in color, black and dark-background versions. Navbar and footer use the color full logo; the favicon uses the color icon. The logo greens (`#2E9E7E`, `#0B2A24`) differ slightly from the page tokens below.

## 2. Color

| Token    | Hex       | Usage                                                   |
| :------- | :-------- | :------------------------------------------------------ |
| `bg`     | `#FFFFFF` | Page background, cards on soft or dark surfaces         |
| `soft`   | `#F2F3F3` | Alternate sections, bento cards                         |
| `ink`    | `#0F2A2A` | Text, dark sections (How we work, CTA), featured card   |
| `muted`  | `#4C5F5F` | Body copy on light surfaces                             |
| `accent` | `#00BFA6` | Buttons, active states, highlight card, glows           |
| `on-accent` | `#0F2A2A` | Text on accent. Never white on accent                |

On `ink`: headings `#FFFFFF`, body `#CFE3E0`. Body text must reach 4.5:1 contrast.

## 3. Typography

- **Display:** Jost 500 / 700, line height 1.1, tracking -0.02em.
- **Body:** Figtree 400 / 600, 16px, line height 1.6, max 60 characters wide.

| Style  | Size                  |
| :----- | :-------------------- |
| Hero wordmark | 56–184px (13vw) |
| H2     | 32–48px               |
| H3     | 22px                  |
| Quote  | 24–36px, Jost 500     |
| Footer | 13–14px               |

## 4. Layout

- Content max width 1200px, minimum side padding 24px.
- Section padding 96px (64px in the mobile frame).
- Radius: cards 20px, buttons and chips fully rounded.
- Breakpoints: 1000px (footer 3 columns), 800px (single column), 640px (nav links hidden), 560px (footer 2 columns).

## 5. Background

- **Hero:** white to `soft` gradient, two accent glows (about 22% opacity), 24px dot grid fading downward.
- **How we work:** solid `ink`.
- **Client quotes and call to action:** both on `soft`. Three white quote cards (logo, quote, name, role) in a looping horizontal ticker with faded edges, a pause button, pause on hover and a dimming veil around the cursor; a static grid with reduced motion; the call to action follows on the same surface with the heading left and the button right.
- **Glass:** floating hero cards and the scrolled navbar use white at 75% with 14px blur.
- No looping background animation.

## 6. Page order

1. Navbar: sticky, becomes a floating pill after 40px of scroll.
2. Hero: wordmark behind a product dashboard, one tagline, one button.
3. About: two text columns.
4. What we do: bento grid, each card with a small UI mockup.
5. Projects: image accordion; hover or focus widens a panel. Title top left, short description bottom right. Stacked below 800px.
6. How we work: alternating timeline with a scroll progress line.
7. Client quotes (three cards).
8. Call to action.
9. Footer: brand with social links, four link columns, legal row.
10. Back-to-top button after 600px.

## 7. Motion

Scroll parallax and 3D tilt on the hero, bento and timeline. Bento cards enter one at a time as the page scrolls (and leave in reverse); each mockup plays once when its card has arrived. All motion is off with reduced motion.
