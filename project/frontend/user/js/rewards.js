/*
=================================
* Filename : rewards.js
* Date : 18/10/2026
* Author : (add your name)
* Description : Script of the Rewards page (rewards.html): spend points on rewards
=================================
*/


let rewards = [];
let myRewards = [];
const hue = name => (String(name).charCodeAt(0) * 37) % 360;

function renderRewards() {
    const redeemedIds = myRewards.map(item => Number(item.reward_id));

    const available = rewards.filter(item =>
        !redeemedIds.includes(Number(item.reward_id)) &&
        matches(item.reward_item, item.description)
    );

    // Create both grids inside the existing rewardGrid element
    $("rewardGrid").innerHTML = `
        <section>
            <div class="section-head"><h2>Available rewards</h2></div>
            <div class="grid" id="availableGrid"></div>
        </section>
        <section>
            <div class="section-head"><h2>Already redeemed</h2></div>
            <div class="grid" id="redeemedGrid"></div>
        </section>
    `;

    $("redeemedGrid").innerHTML = myRewards.length
        ? myRewards.map(item => `
            <article class="card reward-card item fade">
              <div class="photo">
                ${item.image
                    ? `<img src="../${item.image}" alt="" onerror="this.remove()">`
                    : ""}
              </div>
              <h3>${item.reward_item}</h3>
              <p class="muted">ID: ${item.reward_id}</p>
              <p>${item.description}</p>
              <p><b>Redeemed</b></p>
            </article>`).join("")
        : '<p class="muted">No rewards redeemed yet.</p>';

    $("availableGrid").innerHTML = available.length
        ? available.map(item => `
            <article class="card reward-card item fade locked">
              <div class="photo">
                ${item.image
                    ? `<img src="../${item.image}" alt="" onerror="this.remove()">`
                    : ""}
              </div>
              <h3>${item.reward_item}</h3>
              <p class="muted">ID: ${item.reward_id}</p>
              <p>${item.description}</p>
              <p class="muted">Cost: ${item.points_cost} points</p>
              <button type="button" class="btn " data-unlock="${Number(item.reward_id)}">
                Redeem
              </button>
            </article>`).join("")
        : '<p class="muted">No more rewards available.</p>';
}

async function loadRewards() {

    rewards = await getRewards() || [];

    myRewards = await getMyRewards() || [];

    renderRewards();
}

$("rewardGrid").addEventListener("click", async event => {
    const btn = event.target.closest("[data-unlock]");

    if (!btn) return;

    btn.disabled = true;   // stop double clicks

    try {
        const result = await redeemReward(btn.dataset.unlock);

        showToast(result.message ?? (result.success ? "Redeem Successful" : "Redeem Failed"));

        if (result.success) {
            await loadRewards();
            return;
        }
    } catch (error) {
        console.log(error);
        showToast(error.message);
    }

    btn.disabled = false;
});

applySearch(renderRewards);

async function initializeRewardPage(){
    try {
        await loadRewards();
    } catch (error){
        console.error(error);
        $("rewardGrid").innerHTML = `<p class="muted">Could not load rewards: ${error.message}</p>`;
    }
}

initializeRewardPage();