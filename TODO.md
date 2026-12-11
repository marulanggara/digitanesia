# TODO

Open items to finish later. Remove each line once it is done.

## Digimasc (hero mascot)

Digimasc is a chibi developer in a teal hoodie, made with Figma AI (file "Untitled", Page 1, variant B "building"). The hero uses `img/mascot/digimasc.png` (417 x 760, transparent: the white background was cut out locally, the soft grey shadow under the feet was kept).

- [ ] **Chest emblem.** The model drew four equal squares, not the Digitanesia logo (two squares, a tall bar and a D shape). Four equal squares can read as another company's logo. Fix it in an image editor or regenerate before wider use.
- [ ] **Clean cut-out and smaller file.** The local cut-out leaves a light shadow patch under the feet, which only suits light backgrounds, and the PNG is 449 KB. For dark sections, social posts or print, redo it with a proper background remover; convert the hero copy to WebP (about 100 KB).
- [ ] **Character animation.** The hero animates the whole image (pop-in, lean toward the pointer, hop on hover). Moving limbs or blinking needs a rigged version (Rive or Lottie) or a short frame sequence from the same render.
- [ ] **Brand sheet.** Add Digimasc to `DESIGN.md`: colours (`#2E9E7E` hoodie, `#0B2A24` trousers), proportions, and do/don't, so later poses stay consistent. Variants A (waving) and C (sitting with a laptop) in the Figma file can serve other sections.
- [ ] **Hero scene.** The hero now uses 3D render v1 (`img/mascot/digimasc-scene.png`, 1100x890, 986 KB PNG: convert to WebP). Open points: the chest emblem is four squares, devices float, and the face differs from variant B (`digimasc.png`). Render v2 (Figma node 16:2, devices grounded) is unused. The layered SVG draft (`img/scene/*.svg`, with per-object entrance and depth motion) is kept but not linked; see `docs/superpowers/plans/2026-12-11-scene-c-revision.md`.

## Content still missing

- [ ] Real contact details (phone, email, address) and social links in the footer and the "Email us" buttons (`hello@company.example` is a placeholder).
- [ ] Privacy policy and Terms of use: link to real pages or remove them from the footer.
- [ ] Projects 02 and 03 from `CONTENT.md`: add one `<article class="case">` each, with a screenshot taken at the same window size as Rentra and with data filled in.
- [ ] Rentra screenshot: retake without the scrollbar strip on the right edge; lowercase file names without spaces; compress to WebP.
- [ ] Old stock photos in `img/` (`logistics.jpg`, `fintech.jpg`, `retail.jpg`, `health.jpg`) are no longer used: delete them.
