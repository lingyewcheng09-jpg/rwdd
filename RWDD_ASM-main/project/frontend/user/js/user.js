/*
=================================
* Filename : user.js
* Date : 02/12/2026
* Author : (add your name)
* Description : Shared user-page JS in one file (config, icons, api, common, effects).
*               No sample data: every page gets its data from the PHP backend / database.
=================================
*/

/* =====================================================
   1. CONFIG
   ===================================================== */

// Same address as API_BASE in frontend/auth/index.js
const API_BASE = "http://127.0.0.1:8000/backend/api";

// The PHP file used for each action (inside API_BASE). Change the names to match the backend.
const ENDPOINTS = {
    profile: "user/profile.php",
    challenges: "user/challenges.php",
    submitChallenge: "user/submit_challenge.php",
    history: "user/history.php",
    badges: "user/badges.php",
    rewards: "user/rewards.php",
    redeem: "user/redeem.php",
    leaderboard: "user/leaderboard.php"
};

const LOGIN_PAGE = "../auth/index.html";      // where a user who is not logged in is sent

// Photos: a short path inside the images/ folder. "" = nothing shown, a soft placeholder is used.
const IMAGE_FOLDER = "images/";
const LOGO_PICTURE = "";                      // website logo in the top bar
const DEFAULT_PROFILE_PICTURE = "";           // picture of a user who has no photo

// Opening picture
const OPENING_PICTURE = "";                   // "" = a green screen is shown
const OPENING_HOLD_MS = 150;                  // how long the picture stays (1000 = 1 second)
const OPENING_SLICES = 5;                     // number of strips that wipe left

// Leaderboard
const LEADERBOARD_LIMIT = 20;

// Upload rules (must match the backend rules)
const MAX_PHOTO_BYTES = 5 * 1024 * 1024;      // 5 MB
const PHOTO_TYPES = ["image/jpeg", "image/png", "image/webp"];

/* =====================================================
   2. ICONS
   ===================================================== */
const ICON = {
    leaf: '<svg viewBox="0 0 24 24"><path d="M5 19c0-9 5-14 15-14 0 10-5 15-14 15"/><path d="M5 19c3-4 6-7 10-9"/></svg>',
    star: '<svg viewBox="0 0 24 24"><path d="M12 3l2.7 5.6 6.1.8-4.5 4.3 1.1 6.1L12 16.9 6.6 19.8l1.1-6.1L3.2 9.4l6.1-.8z"/></svg>',
    level: '<svg viewBox="0 0 24 24"><path d="M5 20v-6M12 20V9M19 20V4"/></svg>',
    lock: '<svg viewBox="0 0 24 24"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>',
    gift: '<svg viewBox="0 0 24 24"><rect x="3" y="8" width="18" height="4" rx="1"/><path d="M12 8v13M5 12v9h14v-9M12 8C10 4 6 5 7 8c.5 1.5 3 1 5 0zm0 0c2-4 6-3 5 0-.5 1.5-3 1-5 0z"/></svg>',
    hourglass: '<svg viewBox="0 0 24 24"><path d="M6 3h12M6 21h12M7 3c0 6 5 6 5 9s-5 3-5 9M17 3c0 6-5 6-5 9s5 3 5 9"/></svg>',
    cross: '<svg viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></svg>'
};

/* =====================================================
   3. API (the ONLY part that talks to the backend)
   ===================================================== */
async function request(file, options = {}) {
    const response = await fetch(API_BASE + "/" + file, options);
    const data = await response.json().catch(() => ({}));

    if (response.status === 401) window.location.href = LOGIN_PAGE;     // not logged in
    if (!response.ok) throw new Error(data.error || "Something went wrong");
    return data;
}

function postJson(file, body) {
    return request(file, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(body)
    });
}

// name, picture, points, rank, next rank, all ranks and numbers (used by every page)
async function getProfile() {
    return request(ENDPOINTS.profile);
}

async function getChallenges() {
    return (await request(ENDPOINTS.challenges)).challenges;
}

async function getHistory() {
    return (await request(ENDPOINTS.history)).history;
}

async function getBadges() {
    return (await request(ENDPOINTS.badges)).badges;
}

async function getRewards() {
    return (await request(ENDPOINTS.rewards)).rewards;
}

async function getLeaderboard() {
    const data = await request(ENDPOINTS.leaderboard);
    return { list: data.leaderboard, me: data.me };
}

// The user sends a photo as proof for a challenge (an admin approves it later)
async function submitChallengePhoto(challengeId, file) {
    const form = new FormData();
    form.append("challenge_id", challengeId);
    form.append("photo", file);
    return request(ENDPOINTS.submitChallenge, { method: "POST", body: form });
}

// The user spends points on a reward
async function redeemReward(rewardId) {
    return postJson(ENDPOINTS.redeem, { reward_id: Number(rewardId) });
}

/* =====================================================
   4. COMMON HELPERS
   ===================================================== */
const $ = id => document.getElementById(id);

function escapeHtml(text) {                 // stops text from the database being read as HTML code
    const map = { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" };
    return String(text ?? "").replace(/[&<>"']/g, ch => map[ch]);
}

function formatDate(time) {
    return new Date(String(time).replace(" ", "T")).toLocaleDateString(undefined, { day: "numeric", month: "short", year: "numeric" });
}

// A photo from the images folder. A blank path gives nothing. If the file does not exist
// the <img> removes itself and the placeholder behind it shows instead.
function photo(path, alt) {
    if (!path) return "";
    return `<img src="${IMAGE_FOLDER}${escapeHtml(path)}" alt="${escapeHtml(alt)}" loading="lazy" onerror="this.remove()" />`;
}

// The round picture of a person: their photo, or the first letter of their name
function avatar(person, size = 36) {
    return `<span class="avatar" style="--size: ${size}px"><span>${escapeHtml(person.name.charAt(0).toUpperCase())}</span>${photo(person.picture, person.name)}</span>`;
}

/* ---------- Toast ---------- */
function showToast(message) {
    const toast = $("toast");
    toast.textContent = message;
    toast.classList.add("show");
    clearTimeout(showToast.timer);
    showToast.timer = setTimeout(() => toast.classList.remove("show"), 2800);
}

function showNewBadges(names) {              // names = badges unlocked by the last action
    if (names && names.length) setTimeout(() => showToast("Badge unlocked: " + names.join(", ")), 1400);
}

/* ---------- Search box (hides every ".item" that does not match) ---------- */
function applySearch() {
    const query = $("search").value.trim().toLowerCase();
    document.querySelectorAll(".item").forEach(item => {
        item.hidden = query !== "" && !item.textContent.toLowerCase().includes(query);
    });
}

/* ---------- The user's profile (top bar + banner) ---------- */
let profile = null;                          // filled by loadProfile()

async function loadProfile() {
    profile = await getProfile();
    renderShared();
}

// The banner at the top of every page: points to spend, rank and progress to the next rank
function renderHero() {
    const next = profile.next_rank;
    let percent = 100;
    let progressText = "You reached the highest rank. Amazing!";

    if (next) {
        percent = Math.round((profile.lifetime - profile.rank.min_points) / (next.min_points - profile.rank.min_points) * 100);
        progressText = (next.min_points - profile.lifetime) + " more points to reach " + next.name;
    }

    $("hero").innerHTML = `
        <div>
          <div class="hero__hello">Welcome back, ${escapeHtml(profile.user.name.split(" ")[0])}</div>
          <div class="hero__points">
            ${ICON.star}
            <b data-count="${profile.points}">0</b>
            <span>points to spend</span>
          </div>
        </div>
        <div class="hero__rank">
          <div class="hero__rank-name">
            <span>${ICON.leaf} ${escapeHtml(profile.rank.name)}</span>
            <small>${profile.lifetime.toLocaleString()} earned in total</small>
          </div>
          <div class="bar"><div class="bar__fill" style="width: ${percent}%"></div></div>
          <div class="hero__sub">${progressText}</div>
        </div>`;
}

function renderShared() {
    const points = profile.points.toLocaleString();
    renderHero();

    $("userName").textContent = profile.user.name;
    $("userInitial").textContent = profile.user.name.charAt(0).toUpperCase();

    const picturePath = profile.user.picture || DEFAULT_PROFILE_PICTURE;
    if ($("userPic") && picturePath) $("userPic").src = IMAGE_FOLDER + picturePath;
    if ($("logoPic") && LOGO_PICTURE) $("logoPic").src = IMAGE_FOLDER + LOGO_PICTURE;

    $("menuRank").textContent = profile.rank.name + " member";
    $("menuPts").textContent = points + " points";
    $("ptsText").textContent = points;
}

/* ---------- Start a page ----------
   Each page calls startPage(loadAndRender). It loads the profile, runs the page's own
   function, then counts the numbers up. Call it again to refresh the page after an action. */
let currentPageFunction = null;

async function startPage(pageFunction, quiet = false) {
    currentPageFunction = pageFunction;
    try {
        await loadProfile();
        await pageFunction();
    } catch (error) {
        showToast(error.message);
    }
    runPageEffects(quiet);
}

/* ---------- Events used by every page ---------- */
$("search").addEventListener("input", applySearch);

$("bellBtn").onclick = () => {
    const waiting = profile ? profile.stats.pending : 0;
    showToast(waiting > 0 ? waiting + " photo(s) waiting for admin review" : "No new notifications");
};

$("userBtn").onclick = () => {
    const menu = $("userMenu");
    menu.hidden = !menu.hidden;
    $("userBtn").setAttribute("aria-expanded", !menu.hidden);
};

document.addEventListener("click", event => {          // close the menu when clicking somewhere else
    if (!event.target.closest(".user-wrap")) {
        $("userMenu").hidden = true;
        $("userBtn").setAttribute("aria-expanded", "false");
    }
});

/* =====================================================
   5. EFFECTS
   ===================================================== */
function prefersReducedMotion() {
    return window.matchMedia("(prefers-reduced-motion: reduce)").matches;
}

// Opening picture: stays a moment, then strips wipe left
function playOpeningAnimation() {
    const splash = $("splash");

    for (let i = 0; i < OPENING_SLICES; i++) {
        const strip = document.createElement("div");
        const top = i * 100 / OPENING_SLICES;
        const bottom = 100 - (i + 1) * 100 / OPENING_SLICES;

        strip.className = "slice";
        strip.style.setProperty("--i", i);
        strip.style.clipPath = `inset(calc(${top}% - 0.5px) 0 calc(${bottom}% - 0.5px) 0)`;
        if (OPENING_PICTURE) strip.style.backgroundImage = `url("${IMAGE_FOLDER}${OPENING_PICTURE}")`;
        splash.appendChild(strip);
    }

    if (!OPENING_PICTURE) {
        splash.insertAdjacentHTML("beforeend", '<div class="splash-brand">Fun Collectors</div>');
    }

    function finish() {
        splash.remove();
        document.body.classList.remove("splash-on");
    }

    setTimeout(() => {
        if (prefersReducedMotion()) { finish(); return; }
        splash.classList.add("wipe-left");
        const strips = splash.querySelectorAll(".slice");
        strips[strips.length - 1].addEventListener("transitionend", finish, { once: true });
        setTimeout(finish, 2500);                                   // safety: always remove it
    }, OPENING_HOLD_MS);
}

// Small leaves moving in the background
function spawnFallingLeaves(count = 14) {
    if (prefersReducedMotion()) return;

    const tones = ["#8ed36a", "#5fae1f", "#a6dd7c", "#3f9a5b"];
    for (let i = 0; i < count; i++) {
        const leaf = document.createElement("span");
        leaf.className = "leaf";
        leaf.style.left = Math.random() * 100 + "%";
        leaf.style.setProperty("--size", 12 + Math.random() * 16 + "px");
        leaf.style.setProperty("--time", 14 + Math.random() * 14 + "s");
        leaf.style.setProperty("--delay", -Math.random() * 20 + "s");
        leaf.style.setProperty("--tone", tones[i % tones.length]);
        $("leaves").appendChild(leaf);
    }
}

// Numbers that count up (called by startPage). In the HTML: <b data-count="120">0</b>
function runPageEffects() {
    document.querySelectorAll("[data-count]").forEach(countUp);
}

function countUp(element) {
    const target = Number(element.dataset.count);
    const format = value => Math.round(value).toLocaleString();

    if (prefersReducedMotion()) { element.textContent = format(target); return; }

    const start = performance.now();
    const duration = 900;
    function step(now) {
        const progress = Math.min((now - start) / duration, 1);
        element.textContent = format(target * (1 - Math.pow(1 - progress, 3)));
        if (progress < 1) requestAnimationFrame(step);
    }
    requestAnimationFrame(step);
}

playOpeningAnimation();
spawnFallingLeaves();