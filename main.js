const root = document.documentElement;
const header = document.querySelector("header");
const toTop = document.querySelector(".top");
const hero = document.querySelector(".hero");
const bento = document.querySelector(".bento");
const timeline = document.querySelector(".timeline");
const steps = timeline.querySelectorAll("li");
const clamp = v => Math.max(0, Math.min(1, v));
const still = matchMedia("(prefers-reduced-motion:reduce)").matches;

// Runs on every scroll: read all positions first, then write.
function update() {
  const height = innerHeight;
  const stepTops = [...steps].map(li => li.getBoundingClientRect().top);
  const gridTop = bento.getBoundingClientRect().top;
  const rows = {};
  const cards = [...bento.children].map(card => {
    // Cards enter one by one: by their row, with the right-hand card of a row lagging behind.
    const row = card.offsetTop;
    const lag = rows[row] = (rows[row] ?? -1) + 1;
    return [card, clamp((height * (.92 - lag * .12) - gridTop - row) / (height * .18))];
  });
  const line = timeline.getBoundingClientRect();

  header.classList.toggle("float", scrollY > 40);
  toTop.classList.toggle("show", scrollY > 600);
  hero.style.setProperty("--y", Math.min(scrollY, 900));
  steps.forEach((li, i) => {
    li.style.setProperty("--p", clamp((height - stepTops[i]) / (height * .35)));
    li.classList.toggle("on", stepTops[i] < height * .65);
  });
  for (const [card, progress] of cards) {
    card.style.setProperty("--p", progress);
    if (progress > .6) card.classList.add("play");
  }
  timeline.style.setProperty("--line", clamp((height * .65 - line.top) / line.height));
}

// Stores the pointer position inside an element as two values from -0.5 to 0.5.
function trackPointer(element, x, y) {
  element.addEventListener("pointermove", e => {
    const box = element.getBoundingClientRect();
    element.style.setProperty(x, (e.clientX - box.left) / box.width - .5);
    element.style.setProperty(y, (e.clientY - box.top) / box.height - .5);
  });
}

// Each mockup part plays in turn once its card gets the "play" class.
function prepareMockups() {
  bento.classList.add("anim");
  for (const card of bento.children) {
    card.querySelectorAll(".tiles>div,.bars i,.pipe>*,.log,.phone i,.flow>*,.chips>*").forEach((part, i) => {
      part.classList.add("step");
      part.style.setProperty("--i", i);
    });
  }
}

function startTicker() {
  const quotes = document.querySelector(".quotes");
  const wall = quotes.querySelector(".wall");
  const pause = quotes.querySelector(".pause");
  const track = document.createElement("div");
  const cards = [...wall.children];
  track.className = "track";
  track.append(...cards);
  // Each half must be wider than the screen for a seamless loop: 3 cards, 4 times in all.
  for (let n = 0; n < 3; n++) {
    for (const card of cards) {
      const copy = card.cloneNode(true);
      copy.setAttribute("aria-hidden", "true");
      track.append(copy);
    }
  }
  wall.append(track);
  quotes.classList.add("ticker");

  pause.addEventListener("click", () => {
    pause.textContent = quotes.classList.toggle("paused") ? "Play quotes" : "Pause quotes";
  });
  wall.addEventListener("pointermove", e => {
    const box = wall.getBoundingClientRect();
    wall.style.setProperty("--sx", e.clientX - box.left + "px");
    wall.style.setProperty("--sy", e.clientY - box.top + "px");
  });
  // No animation work while the strip is off screen.
  new IntersectionObserver(([entry]) => quotes.classList.toggle("offscreen", !entry.isIntersecting)).observe(wall);
}

addEventListener("scroll", update, { passive: true });
addEventListener("resize", update);
update();

if (matchMedia("(pointer:fine)").matches) {
  hero.addEventListener("pointermove", e => {
    hero.style.setProperty("--mx", e.clientX / innerWidth - .5);
    hero.style.setProperty("--my", e.clientY / innerHeight - .5);
  });
}
for (const card of bento.children) trackPointer(card, "--tx", "--ty");

if (!still) {
  prepareMockups();
  startTicker();
}
