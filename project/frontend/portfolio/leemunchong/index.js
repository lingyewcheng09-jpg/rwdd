const navToggle = document.getElementById("nav-toggle");
const navMenu = document.getElementById("nav-menu");

function setMenu(open){
    navMenu.classList.toggle("open", open);
    navToggle.setAttribute("aria-expanded", open);
}

navToggle.addEventListener("click" , () => {
    setMenu(!navMenu.classList.contains("open"));
});

navMenu.querySelectorAll("a").forEach((link) => {
    link.addEventListener("click", () => setMenu(false));
});

document.addEventListener("click", (e) => {
  if (e.key === "Escape") setMenu(false);
});

const profile = document.getElementById("profile");

window.addEventListener("scroll", () => {
  const progress = Math.min(window.scrollY / window.innerHeight, 1); // 0 to 1
  profile.style.opacity = 1 - progress * 0.6;
  profile.style.transform = `scale(${1 - progress * 0.05})`;
});

const clock = document.getElementById('clock');

setInterval(() => {
    clock.textContent = "UTC+8" + new Date().toLocaleTimeString();
}, 1000);

const backgroundText = document.getElementById(".background-text");

window.addEventListener("scroll", () => {
  const progress = Math.min(window.scrollY / window.innerHeight, 1); // 0 to 1
  backgroundText.style.opacity = 1 - progress * 0.6;
  backgroundText.style.transform = `scale(${1 - progress * 0.05})`;
});