# Design System — Digitanesia Landing Page

Source of truth: `index.html` (markup), `styles.css` (grouped by page section) and `main.js`. The original brief is kept in `DESIGN.v1.md`.

## 1. Direction

White canvas, large type, product mockups and real project screenshots carry the page. Dark teal sections break up the light ones. Copy follows `CONTENT.md`; contacts and social links are still placeholders.

**Logo:** `img/logo/` — full logo and icon, each in color, black and dark-background versions. Navbar and footer use the color full logo; the favicon uses the color icon. The logo greens (`#2E9E7E`, `#0B2A24`) differ slightly from the page tokens below.

## 2. Color

| Token    | Hex       | Usage                                                   |
| :------- | :-------- | :------------------------------------------------------ |
| `bg`     | `#FFFFFF` | Page background, cards on soft or dark surfaces         |
| `soft`   | `#F2F3F3` | Alternate sections, project chips, browser frame bar     |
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
| Hero headline | 44–88px (6vw), 12vw when stacked |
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

- **Hero:** white to `soft` gradient, two accent glows (about 22% opacity). No dot grid: the Digimasc scene is the texture.
- **How we work:** solid `ink`.
- **Call to action:** on `soft`, heading left and button right.
- **Glass:** only the scrolled navbar uses white at 75% with 14px blur.
- No looping background animation.

## 6. Page order

1. Navbar: sticky, becomes a floating pill after 40px of scroll.
2. Hero: two columns. Left: headline "Make digital work better." (second line in deep teal), tagline, two buttons: "See our projects" (to Projects) and "Start a project" (to Contact, outlined). Right: the Digimasc scene (`img/mascot/digimasc-scene.png`). Under both, a dark "What we build" band with three capabilities. Stacked on small screens, text first.
3. About: two text columns.
4. Our services: a numbered list of the five services (two-digit number, large Jost 500 name, one line), separated by thin rules. Static: no cards, mockups or motion.
5. Our projects: one row per project (`<article class="case">`): number, name, type · field · year, one sentence, feature chips, and one screenshot in a browser frame that tilts on hover. Rows alternate sides; stacked below 800px. Screenshots go in `img/projects/<name>/`, all taken at the same window size with real-looking data.
6. Our process: dark section. Left: heading, one line of lead, a roadmap diagram and a four-phase flow. Right: the seven steps as a numbered list (first and last number highlighted).
7. Call to action.
8. Footer: brand with social links, four link columns, legal row.
9. Back-to-top button after 600px.

## 7. Motion

Scroll parallax on the Digimasc scene only; the hero text stays still. The scene pops up once on load and shifts a little with the pointer; no tilt or hop because it is one image. Nothing loops. A small tilt on project screenshots, and the roadmap line drawing itself once on scroll. All motion is off with reduced motion.
