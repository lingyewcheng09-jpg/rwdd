/*
=================================
* Filename : challenge.js
* Date : 18/10/2026
* Author : (add your name)
* Description : Script of the Challenge page (index.html): numbers, rank progress, challenges, upload box
=================================
*/

let challenges = [];
let myChallenges = [];

let levelFilter = "all";                // all, beginner, intermediate or advanced
let uploadChallenge = null;             // the challenge the photo is for (upload box)
let chosenFile = null;                  // the photo the user picked (upload box)

const MAX_PHOTO_BYTES = 2 * 1024 * 1024;
const PHOTO_TYPES = ["image/jpeg", "image/png", "image/webp"];

const params = new URLSearchParams(window.location.search);
if (params.get("success") === "joined") showToast("Challenge joined");
if (params.get("error") === "join_failed") showToast("Join failed");

const esc = text => String(text ?? "").replace(/[&<>"']/g, c => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c]));


async function loadChallenges(){
    challenges = await getChallenges();
    console.table(challenges);

    myChallenges = await getMyChallenges() ?? [];
    console.table(myChallenges);
}

/* ---------- 4. CHALLENGES ---------- */
function renderFilters() {
    const levels = ["all", "beginner", "intermediate", "advanced"];
    $("levelFilters").innerHTML = levels.map(level =>
        `<button class="filter" data-level="${level}" aria-pressed="${level === levelFilter}">${level}</button>`).join("");
}

// ===========================
// search
// ===========================
function matchesSearch(c) {             // true if the title or description has the typed text
    const text = $("search").value.trim().toLowerCase();
    return `${c.title} ${c.description}`.toLowerCase().includes(text);
}

// ===========================
// challenge cards
// ===========================
function renderChallenges() {
    const shown = challenges.filter(c =>
        (levelFilter === "all" || c.category === levelFilter) &&
        matchesSearch(c)
    );

    $("challenges").innerHTML = shown.map(c => {
        const mine = myChallenges.find(s => Number(s.challenge_id) === Number(c.challenge_id));

        let action = "";

        if (!mine) {
            action = `
                <form action="../../backend/api/challenge.php" method="POST">
                  <input type="hidden" name="action" value="join">
                  <input type="hidden" name="id" value="${c.challenge_id}">
                  <button class="btn btn--full" type="submit">Join</button>
                </form>`;
        } else if (mine.status === "approved") {
            action = '<span class="tag">Completed</span>';
        } else if (mine.status === "pending" && mine.photo_path) {
            action = '<span class="tag tag--wait">Pending review</span>';
        } else {
            // joined and no photo yet, or rejected
            action = `
                ${mine.status === "rejected" ? `<span class="tag tag--bad">Rejected${mine.rejection_reason ? ": " + mine.rejection_reason : ""}</span>` : ""}
                <button class="btn btn--full" data-submission="${mine.submission_id}">Upload photo</button>`;
        }

        return `
        <article class="card challenge-card item fade lift">
          <div class="photo">${c.image ? `<img src="../${c.image}" alt="" onerror="this.remove()">` : ""}</div>
          <h3 class="card-title">${c.title}</h3>
          <p class="card-text">${c.description}</p>
          <div class="card-meta">
          <span class="chip">Requirement Value ${c.quantity}</span>
            <span class="chip">${esc(c.location)}</span>
            <span class="chip">${c.category}</span>
            <span class="chip chip--amber">${c.points_reward} points · ${c.xp_reward} XP</span>
          </div>
          <div class="card-action">${action}</div>
        </article>`;
    }).join("") || '<p class="muted">No challenges here yet.</p>';
}

// Render challenges that the current user has joined
function renderMyChallenges() {

    const joinedChallenges = challenges.filter(c =>
        matchesSearch(c) &&
        myChallenges.some(m =>
            Number(m.challenge_id) === Number(c.challenge_id)
        )
    );

    $("myChallenges").innerHTML = joinedChallenges.map(c => {

        const mine = myChallenges.find(m =>
            Number(m.challenge_id) === Number(c.challenge_id)
        );

        let status = "";

        if (mine.status === "approved") {
            status = '<span class="tag">Completed</span>';
        } 
        else if (mine.status === "pending") {
            status = '<span class="tag tag--wait">Pending review</span>';
        } 
        else if (mine.status === "rejected") {
            status = '<span class="tag tag--bad">Rejected</span>';
        } 
        else {
            status = '<span class="tag">In progress</span>';
        }

        return `
            <article class="card challenge-card item">
                <div class="photo">
                    ${c.image ? `<img src="../${esc(c.image)}" alt="">` : ""}
                </div>

                <h3 class="card-title">${esc(c.title)}</h3>

                <p class="card-text">${esc(c.description)}</p>

                <div class="card-meta">
                    <span class="chip">${esc(c.category)}</span>
                    <span class="chip chip--amber">
                        ${c.points_reward} points · ${c.xp_reward} XP
                    </span>
                </div>

                <div class="card-action">
                    ${status}
                </div>
            </article>
        `;

    }).join("") || '<p class="muted">You have not joined any challenges yet.</p>';
}

// ===========================
// upload box
// ===========================
//    Opens when the user presses "Upload photo". The user picks (or drops) a photo,
//    sees a preview, then presses Submit. */
function showUploadError(message) {
    $("uploadError").textContent = message;
    $("uploadError").hidden = message === "";
}

function resetUploadBox() {             // empty box: no photo, no error
    chosenFile = null;
    $("proofInput").value = "";
    $("proofPreview").hidden = true;
    $("proofPreview").removeAttribute("src");
    $("dropzone").classList.remove("has-photo");
    $("dropText").innerHTML = "Tap or drag a photo here<br><small>JPG, PNG or WEBP, up to 5 MB</small>";
    $("submitUpload").disabled = true;
    $("submitUpload").textContent = "Submit photo";
    showUploadError("");
}

function openUploadBox(challenge) {
    uploadChallenge = challenge;
    $("uploadTitle").textContent = challenge.title;
    $("uploadInfo").textContent = "Upload a photo as proof. You get +" + challenge.points + " points after an admin approves it.";
    resetUploadBox();
    $("uploadModal").hidden = false;
    $("proofInput").focus();
}

function closeUploadBox() {
    $("uploadModal").hidden = true;
    uploadChallenge = null;
    resetUploadBox();
}

function chooseFile(file) {             // check the photo, then show a preview
    if (!file) return;
    if (!PHOTO_TYPES.includes(file.type)) { showUploadError("Please choose a JPG, PNG or WEBP photo."); return; }
    if (file.size > MAX_PHOTO_BYTES) { showUploadError("The photo is too large (maximum 5 MB)."); return; }

    chosenFile = file;
    showUploadError("");
    $("proofPreview").src = URL.createObjectURL(file);
    $("proofPreview").hidden = false;
    $("dropzone").classList.add("has-photo");
    $("dropText").textContent = "Tap to change the photo";
    $("submitUpload").disabled = false;
}

async function submitProof() {          // send the photo with submitChallengePhoto() in api.js
    if (!chosenFile || !uploadChallenge) return;

    $("submitUpload").disabled = true;
    $("submitUpload").textContent = "Uploading...";
    try {
        const result = await submitChallengePhoto(uploadChallenge.submission_id, chosenFile);
        closeUploadBox();
        showToast("Uploaded Photo");
        loadAndRender();                // refresh so the card shows "Pending review"
    } catch (error) {
        showUploadError(error.message);                  // keep the box open so the user can try again
        $("submitUpload").disabled = false;
        $("submitUpload").textContent = "Submit photo";
    }
}

/* ---------- 6. EVENTS ---------- */

$("search").addEventListener("input", () => {
    renderChallenges();
    renderMyChallenges();
});

$("challenges").addEventListener("click", event => {
    const button = event.target.closest("[data-submission]");
    if (!button || button.disabled) return;

    uploadChallenge = myChallenges.find(
        s => Number(s.submission_id) === Number(button.dataset.submission)
    );

    const challenge = challenges.find(
        c => Number(c.challenge_id) === Number(uploadChallenge?.challenge_id)
    );

    if (uploadChallenge && challenge) {
        openUploadBox({
            ...uploadChallenge,
            title: challenge.title,
            points: challenge.points_reward
        });
    }
});

$("levelFilters").addEventListener("click", event => {       // filter buttons
    const button = event.target.closest("[data-level]");
    if (!button) return;
    levelFilter = button.dataset.level;
    renderFilters();
    renderChallenges();
});

$("proofInput").addEventListener("change", () => chooseFile($("proofInput").files[0]));
$("submitUpload").addEventListener("click", submitProof);
$("cancelUpload").addEventListener("click", closeUploadBox);
$("uploadModal").addEventListener("click", event => { if (event.target === $("uploadModal")) closeUploadBox(); });   // click outside
document.addEventListener("keydown", event => { if (event.key === "Escape" && !$("uploadModal").hidden) closeUploadBox(); });

$("dropzone").addEventListener("dragover", event => event.preventDefault());                       // allow dropping a photo
$("dropzone").addEventListener("drop", event => { event.preventDefault(); chooseFile(event.dataTransfer.files[0]); });

/* ---------- 7. START ---------- */
async function refreshChallenges(){
    await loadChallenges();
    renderChallenges();
    renderMyChallenges();
}

async function initalizeChallengePage(){
    try {
        renderFilters();
        await refreshChallenges();
    } catch (error) {
        console.error(error);
        showToast(error.message);
    }
}

initalizeChallengePage();