# TODO

Open items to finish later. Remove each line once it is done.

## Hero mascot (draft)

The hero mascot is a hand-drawn inline SVG in `index.html` (the `<svg class="mascot">` block): the four logo blocks as one character, with eyes, a smile, arms and feet. It was made in code because the Figma AI credits had run out. Iotanesia.com was the inspiration only; nothing from it is copied.

What the draft lacks, to finish when Figma AI credits (or a 3D tool such as Spline, or an illustrator) are available again:

- [ ] **Real 3D render.** The draft fakes depth with a flat side extrusion and two-stop gradients. The target is a soft clay-style 3D render with real lighting, rounded edges and soft contact shadows.
- [ ] **Character design sign-off.** Shape, proportions, face and limbs were never approved as the final mascot. Settle them before rendering (front pose plus a few poses for later use).
- [ ] **Hands and arms.** In the draft they are a stroke with a circle. The render needs proper hands.
- [ ] **Export and swap.** Export a transparent WebP/PNG at 2x (about 720 x 680 px), put it in `img/mascot/`, and replace the `<svg class="mascot">` with an `<img class="mascot" width height fetchpriority="high" alt="…">` (not lazy, it is the hero image). Keep the `.mascot` class so layout and parallax still apply. The eye-follow and wave motion only work on the SVG; decide whether to keep a small SVG overlay for them or drop the motion.
- [ ] **Brand use.** If the mascot is kept, add it to `DESIGN.md` (colours, do and don't) so it is drawn the same way everywhere.

## Content still missing

- [ ] Real contact details (phone, email, address) and social links in the footer and the "Email us" buttons (`hello@company.example` is a placeholder).
- [ ] Privacy policy and Terms of use: link to real pages or remove them from the footer.
- [ ] Projects 02 and 03 from `CONTENT.md`: add one `<article class="case">` each, with a screenshot taken at the same window size as Rentra and with data filled in.
- [ ] Rentra screenshot: retake without the scrollbar strip on the right edge; lowercase file names without spaces; compress to WebP.
- [ ] Old stock photos in `img/` (`logistics.jpg`, `fintech.jpg`, `retail.jpg`, `health.jpg`) are no longer used: delete them.
