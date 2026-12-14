const header = document.querySelector("header");
const toTop = document.querySelector(".top");
const hero = document.querySelector(".hero");

// Runs on every scroll.
function update() {
  header.classList.toggle("float", scrollY > 40);
  toTop.classList.toggle("show", scrollY > 600);
  hero.style.setProperty("--y", Math.min(scrollY, 900));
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

if (matchMedia("(pointer:fine)").matches) {
  hero.addEventListener("pointermove", e => {
    hero.style.setProperty("--mx", e.clientX / innerWidth - .5);
    hero.style.setProperty("--my", e.clientY / innerHeight - .5);
  });
}
for (const item of document.querySelectorAll(".case")) trackPointer(item, "--tx", "--ty");
