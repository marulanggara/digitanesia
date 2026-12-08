# Design System — Software Development Company Landing Page

## 1. Brand & Aesthetic Direction

- **Positioning:** Modern, reliable, high-precision software engineering partner.
- **Visual Character:** Clean geometric clarity inspired by Xmind—generous whitespace, structured modular cards, crisp borders, and clear visual hierarchy without visual clutter.
- **Color Ratio Rule:** Strict **60% Primary / 30% Secondary / 10% Accent** distribution.

---

## 2. Color Tokens (60-30-10 System)

| Role                 | Token Name        | Hex                      | Proportion | Usage                                                                                  |
| :------------------- | :---------------- | :----------------------- | :--------- | :------------------------------------------------------------------------------------- |
| **Primary**          | `Aqua Silk`       | `#D9FAF4`                | **60%**    | Main page canvas, hero background, alternating light sections, airy containers         |
| **Secondary**        | `Deep Lagoon`     | `#0F2A2A`                | **30%**    | Display headings, primary body text, dark contrast sections (stats/footer), outlines   |
| **Accent**           | `Teal Wave`       | `#00BFA6`                | **10%**    | Primary CTA buttons, active states, metric highlights, icon accents, interactive links |
| **Surface Elevated** | `Pure White`      | `#FFFFFF`                | Support    | Elevated service cards and form containers on top of Aqua Silk                         |
| **Accent Hover**     | `Teal Wave Dark`  | `#009E89`                | Support    | Hover & pressed state for primary CTA buttons                                          |
| **Muted Text**       | `Lagoon Slate`    | `#3A5757`                | Support    | Secondary descriptions, captions, metadata labels                                      |
| **Subtle Border**    | `Lagoon Hairline` | `rgba(15, 42, 42, 0.10)` | Support    | Card strokes, section dividers, input borders                                          |

### Contrast & Legibility Rules

- **Text on Aqua Silk (`#D9FAF4`):** Always use `Deep Lagoon` (`#0F2A2A`) for headings and `Lagoon Slate` (`#3A5757`) for body copy.
- **Text on Deep Lagoon (`#0F2A2A`):** Use `Aqua Silk` (`#D9FAF4`) or `#FFFFFF` for headings/body, and `Teal Wave` (`#00BFA6`) for highlighted stats/badges.
- **Text on Teal Wave (`#00BFA6`):** Always use `Deep Lagoon` (`#0F2A2A`) bold text (`#0F2A2A` on `#00BFA6` achieves >7.5:1 WCAG AAA contrast; never put white/light text on `#00BFA6`).

---

## 3. Typography (Xmind-Inspired Geometric Style)

Xmind uses clean geometric/humanist sans-serif typography with tight display tracking, open counters, and structured spacing.

- **Primary Sans (Headings & UI):** `Plus Jakarta Sans` (Fallback: `Inter`, `DM Sans`, sans-serif)
- **Monospace (Code, Tags & Metrics):** `JetBrains Mono` (Fallback: `Fira Code`, monospace)

| Style             | Size   | Line Height     | Weight           | Letter Spacing | Usage                                     |
| :---------------- | :----- | :-------------- | :--------------- | :------------- | :---------------------------------------- |
| **Display H1**    | `56px` | `1.12` (`63px`) | `700` (Bold)     | `-0.03em`      | Hero main headline                        |
| **Section H2**    | `36px` | `1.20` (`43px`) | `700` (Bold)     | `-0.02em`      | Section headers                           |
| **Card H3**       | `20px` | `1.35` (`27px`) | `600` (SemiBold) | `-0.01em`      | Service & feature card titles             |
| **Body Lead**     | `18px` | `1.60` (`29px`) | `400` (Regular)  | `0em`          | Hero & section subtitles                  |
| **Body Base**     | `15px` | `1.60` (`24px`) | `400` (Regular)  | `0em`          | Card descriptions & standard copy         |
| **Button / UI**   | `14px` | `1.00` (`14px`) | `600` (SemiBold) | `0.01em`       | Buttons, navbar links                     |
| **Eyebrow / Tag** | `12px` | `1.40` (`17px`) | `600` (SemiBold) | `0.08em`       | Uppercase section tags (`JetBrains Mono`) |

---

## 4. Layout, Grid & Spacing (8px System)

- **Desktop Artboard Width:** `1440px` (Content max-width: `1200px`, horizontal margin: `120px` / min padding `80px`).
- **Mobile Artboard Width:** `390px` (Horizontal padding: `20px`).
- **Vertical Section Padding:** `96px` top & bottom on desktop (`64px` on mobile).
- **Grid System:** 12-column desktop grid with `24px` gutter.
- **Border Radius:**
  - Cards & Mockup Containers: `12px`
  - Buttons & Form Inputs: `8px`
  - Pills, Status Badges & Tags: `9999px`

---

## 5. Component Specifications

### Primary Button (`Button / Primary-CTA`)

- **Background:** `#00BFA6` (`Teal Wave`) — Hover: `#009E89`
- **Text:** `#0F2A2A` (`Deep Lagoon`), `14px` SemiBold
- **Padding:** `14px 24px`
- **Radius:** `8px`

### Secondary Button (`Button / Secondary-Outline`)

- **Background:** `Transparent` — Hover: `rgba(15, 42, 42, 0.06)`
- **Border:** `1.5px solid #0F2A2A`
- **Text:** `#0F2A2A` (`Deep Lagoon`), `14px` SemiBold
- **Padding:** `14px 24px`
- **Radius:** `8px`

### Service Card (`Card / Service`)

- **Background:** `#FFFFFF`
- **Border:** `1px solid rgba(15, 42, 42, 0.10)`
- **Padding:** `32px`
- **Radius:** `12px`
- **Icon Container:** `48px x 48px`, background `#D9FAF4`, icon stroke `#0F2A2A` with `#00BFA6` accent dot/highlight.

---

## 6. Landing Page Wireframe Blueprint

1. **Navbar (`72px` height)**
   - Background `#D9FAF4`, bottom border `1px solid rgba(15, 42, 42, 0.08)`.
   - Left: Company Logo (`Deep Lagoon` mark + wordmark).
   - Center: `Services`, `Process`, `Case Studies`, `Tech Stack`.
   - Right: Primary CTA (`Book Consultation` in `#00BFA6`).
2. **Hero Section (60% Aqua Silk Canvas)**
   - Left Column (55%): Eyebrow badge (`CUSTOM SOFTWARE ENGINEERING`), H1 value proposition in `#0F2A2A`, lead paragraph in `#3A5757`, Dual CTA (`Start Your Project` + `View Case Studies`).
   - Right Column (45%): Clean Xmind-style modular architecture diagram / interactive system dashboard card in `#0F2A2A` & `#FFFFFF` with `#00BFA6` connection nodes.
3. **Impact Metrics & Tech Stack Strip (30% Deep Lagoon Anchor)**
   - Full-width `#0F2A2A` band (`padding: 56px 0`).
   - 4 key metrics (`99.9% Uptime`, `50+ Enterprise Systems`, `3x Faster Delivery`, `24/7 Support`) with `#00BFA6` numbers and `#D9FAF4` labels.
4. **Core Services Section (Aqua Silk `#D9FAF4`)**
   - 3-column grid of `#FFFFFF` cards:
     1. _Custom Web & Enterprise Applications_
     2. _Cloud Infrastructure & DevOps Automation_
     3. _AI Integration & Workflow Systems_
5. **How We Build — Xmind-Style Process Flow**
   - Horizontal 4-node connected workflow: `01. Discovery` → `02. System Architecture` → `03. Agile Sprints` → `04. Launch & Scale`.
   - Clean connector lines in `#0F2A2A` with active step badges in `#00BFA6`.
6. **Featured Case Studies (2-Column Showcase)**
   - Side-by-side cards showing client challenge, stack badges (`JetBrains Mono`), and measurable ROI highlight in `#00BFA6`.
7. **Final CTA Banner & Footer (Deep Lagoon `#0F2A2A`)**
   - High-contrast `#0F2A2A` conversion card with bold `#D9FAF4` headline and `#00BFA6` CTA button, followed by a clean 4-column company footer.
