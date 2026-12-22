/*
=================================
* Filename : user.js
* Date : 02/12/2026
* Author : (add your name)
* Description : Shared user-page JS in one file (config, icons, api, common, effects).
*               No sample data: every page gets its data from the PHP backend / database.
=================================
*/

let achievements = [];
let myAchievement = [];
const hue = name => (String(name).charCodeAt(0) * 37) % 360;

function renderAchievement() {
    const unlockedIds = myAchievement.map(item => Number(item.achievement_id));

    // all achievements minus the ones already unlocked
    const available = achievements.filter(item =>
        !unlockedIds.includes(Number(item.achievement_id)) &&
        matches(item.achievement_name, item.achievement_description));

    // unlocked
    $("collectionText").innerHTML = `<b>${myAchievement.length}</b> of ${achievements.length} badges collected`;
    $("collectionFill").style.width =
        (achievements.length ? Math.round(myAchievement.length / achievements.length * 100) : 0) + "%";

    $("badgeGrid").innerHTML = myAchievement.length
        ? myAchievement.map(item => `
            <article class="card badge-card item fade">
              <div class="photo">
                ${item.achievement_image
                    ? `<img src="../${item.achievement_image}" alt="" onerror="this.remove()">`
                    : ""}
              </div>
              <h3>${item.achievement_name}</h3>
              <p class="muted">ID: ${item.achievement_id}</p>
              <p>${item.achievement_description}</p>
              <p class="muted">Requirement: ${item.requirement_value} XP</p>
              <p><b>Unlocked</b></p>
            </article>`).join("")
        : '<p class="muted">No badges unlocked yet.</p>';

    // available (click to unlock)
    $("availableGrid").innerHTML = available.length
        ? available.map(item => `
            <article class="card badge-card item fade locked">
              <div class="photo">
                ${item.achievement_image
                    ? `<img src="../${item.achievement_image}" alt="" onerror="this.remove()">`
                    : ""}
              </div>
              <h3>${item.achievement_name}</h3>
              <p class="muted">ID: ${item.achievement_id}</p>
              <p>${item.achievement_description}</p>
              <p class="muted">Requirement: ${item.requirement_value} XP</p>
              <button type="button" class="btn" data-unlock="${Number(item.achievement_id)}">
              <button type="button" class="btn btn-unlock" data-unlock="${Number(item.achievement_id)}">
                Unlock
              </button>
            </article>`).join("")
        : '<p class="muted">No more badges to unlock.</p>';
}

async function loadAchievements() {
    achievements = await getAchievement();
    myAchievement = await getMyAchievement();
    renderAchievement();
}

$("availableGrid").addEventListener("click", async event => {
    const btn = event.target.closest(".btn-unlock");

    if (!btn) return;

    btn.disabled = true;   // stop double clicks

    try {
        const result = await unlockAchievement(btn.dataset.unlock);

        showToast(result.message);

        if (result.success) {
            await loadAchievements();   // the badge moves to "Your badges"
            return;
        }
    } catch (error) {
        console.error(error);
        showToast(error.message);
    }

    btn.disabled = false;
});

applySearch(renderAchievement);

async function initializeAchievementPage() {
    try {
        await loadAchievements();
    } catch (error) {
        console.error(error);
        $("badgeGrid").innerHTML = `<p class="muted">Could not load achievements: ${error.message}</p>`;
    }
}

initializeAchievementPage();