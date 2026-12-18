const header = document.querySelector("header");
const toTop = document.querySelector(".top");
const hero = document.querySelector(".hero");

// Mobile menu: closes on link, Escape and outside tap.
const menu = header.querySelector(".menu");
function setMenu(open) {
  header.classList.toggle("open", open);
  menu.setAttribute("aria-expanded", open);
}
menu.addEventListener("click", () => setMenu(!header.classList.contains("open")));
header.querySelectorAll("#menu a").forEach(a => a.addEventListener("click", () => setMenu(false)));
addEventListener("keydown", e => { if (e.key === "Escape" && header.classList.contains("open")) { setMenu(false); menu.focus(); } });
addEventListener("pointerdown", e => { if (!header.contains(e.target)) setMenu(false); });

// Section reveal, once. Skipped for reduced motion and for anything already on screen at load.
if (!matchMedia("(prefers-reduced-motion: reduce)").matches && "IntersectionObserver" in window) {
  const io = new IntersectionObserver(entries => entries.forEach(e => {
    if (e.isIntersecting) { e.target.classList.add("in"); io.unobserve(e.target); }
  }), { rootMargin: "0px 0px -10% 0px" });
  const targets = "section:not(.hero) > h2, .svc-head, .about-head, .about-copy > p, .case > :first-child, .all, .stack > li, .people > *, .reach > *";
  document.querySelectorAll(targets).forEach(el => {
    if (el.getBoundingClientRect().top < innerHeight) return;
    el.classList.add("rv");
    el.style.setProperty("--d", Math.min([...el.parentElement.children].indexOf(el), 4));
    io.observe(el);
  });
}

// Cookie notice: shown until dismissed, remembered for a year.
const notice = document.querySelector(".notice");
if (notice && !document.cookie.includes("cookie_notice=1")) {
  notice.hidden = false;
  document.documentElement.style.setProperty("--notice", notice.offsetHeight + 12 + "px");
  notice.querySelector("button").addEventListener("click", () => {
    document.cookie = "cookie_notice=1; max-age=31536000; path=/; SameSite=Lax";
    notice.hidden = true;
    document.documentElement.style.removeProperty("--notice");
  });
}

// Runs on every scroll.
function update() {
  header.classList.toggle("float", scrollY > 40);
  toTop.classList.toggle("show", scrollY > 600);
  hero?.style.setProperty("--y", Math.min(scrollY, 900));
}

// Stores the pointer position inside an element as two values from -0.5 to 0.5.
function trackPointer(element, x, y) {
  element.addEventListener("pointermove", e => {
    const box = element.getBoundingClientRect();
    element.style.setProperty(x, (e.clientX - box.left) / box.width - .5);
    element.style.setProperty(y, (e.clientY - box.top) / box.height - .5);
  });
}

addEventListener("scroll", update, { passive: true });
addEventListener("resize", update);
update();

if (hero && matchMedia("(pointer:fine)").matches) {
  hero.addEventListener("pointermove", e => {
    hero.style.setProperty("--mx", e.clientX / innerWidth - .5);
    hero.style.setProperty("--my", e.clientY / innerHeight - .5);
  });
}
for (const item of document.querySelectorAll(".case")) trackPointer(item, "--tx", "--ty");

// Laravel only: after a submit the page reloads at the top, so go back to the form to show the result.
if (document.querySelector(".contact-form .err, .contact-form .alert")) document.getElementById("contact").scrollIntoView();

// Project index: the row under the pointer or keyboard focus shows its preview; tag filters only when the list is long.
const all = document.querySelector("[data-index]");
if (all) {
  const rows = [...all.querySelectorAll(".all-list a")];
  const show = a => {
    rows.forEach(r => r.classList.toggle("on", r === a));
    all.querySelectorAll(".peek").forEach(p => p.hidden = p.id !== a.dataset.preview);
  };
  for (const a of rows) for (const ev of ["pointerenter", "focus"]) a.addEventListener(ev, () => show(a));
  const items = [...all.querySelectorAll(".all-list li")];
  if (items.length > 6) {
    const tags = [...new Set(items.flatMap(li => li.dataset.tags.split("|").filter(Boolean)))];
    const bar = document.createElement("div");
    bar.className = "filters";
    bar.setAttribute("role", "group");
    bar.setAttribute("aria-label", "Filter by tag");
    for (const tag of ["All", ...tags]) {
      const b = document.createElement("button");
      b.type = "button";
      b.textContent = tag;
      b.setAttribute("aria-pressed", tag === "All");
      b.onclick = () => {
        bar.querySelectorAll("button").forEach(x => x.setAttribute("aria-pressed", x === b));
        items.forEach(li => li.hidden = tag !== "All" && !li.dataset.tags.split("|").includes(tag));
        const first = rows.find(r => !r.parentElement.hidden);
        if (first) show(first);
      };
      bar.append(b);
    }
    all.querySelector(".all-head").after(bar);
  }
}

// Project page: thumbnails are real links to the image; with JS they swap the big screenshot instead.
const shots = document.querySelector("[data-shots]");
if (shots) {
  const big = shots.querySelector(".frame img");
  const caption = shots.querySelector("figcaption");
  const links = [...shots.querySelectorAll(".thumbs a")];
  for (const a of links) a.addEventListener("click", e => {
    e.preventDefault();
    big.src = a.href;
    big.alt = caption.textContent = a.dataset.caption;
    links.forEach(x => x.toggleAttribute("aria-current", x === a));
  });
}
