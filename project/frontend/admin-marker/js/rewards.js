// =================================
// * Filename : AchievementControllers.php
// * Date : 16/10/2026
// * Author : Ivan Yong
// * Description : For delete, login, get all list of users, and upate user
// =================================

let rewards = [];

const updateDialog = $("updateDialog");
const viewDialog = $("viewDialog");
const createDialog = $("createDialog");

const findReward = id => rewards.find(reward => Number(reward.reward_id) === Number(id));

const params = new URLSearchParams(window.location.search);
const success = params.get("success");
const error = params.get("error");
const auth = params.get("auth");
const id_failed = params.get("id_failed");
const hue = name => (String(name).charCodeAt(0) * 37) % 360;

if (success){
    const success_message = {
        created: "Rewards created successfully",
        updated: "Rewards updated succesfully",
        deleted: "Rewards deleted successfully"
    };

    if (success_message[success]){
        showToast(success_message[success]);
    }
}

if (error){

    const error_message = {
        create_failed: "Rewards created failed",
        update_failed: "Rewards updated failed",
        delete_failed: "Rewards deleted failed",
        reward_not_found: "Challenge not found",
        image_failed: "Image Failed",
        no_chages: "Database not changes",
        invalid_image: "Invalid Image"
    };

    if(error_message[error]){
        showToast(error_message[error]);
    }
}

if (auth){

    const error_message = {
        not_allowed: "You are not allowed to perform this action"
    };

    if(error_message[auth]){
        showToast(error_message[auth]);
    }
}

if (id_failed){

    const error_message = {
        invalid_id: "Invalid ID"
    };

    if(error_message[id_failed]){
        showToast(error_message[id_failed]);
    }
}

if (params.toString()) {
    history.replaceState(null, "", window.location.pathname);   // so a refresh doesn't show the message again
}


// ===========================
// update
// =================================
function openCreateRewardDialog(){
    console.log("Created Dialog Click");
    createDialog.showModal();
}

// ===========================
// update
// =================================
function openUpdateRewardDialog(id){

    console.log("Update Dialog Check");
    const reward = findReward(id);

    if (!reward){
        return;
    }

    $("updateRewardId").value = reward.reward_id;
    $("updateRewardItem").value = reward.reward_item;
    $("updateDescription").value = reward.description;
    $("updatePointsCost").value = reward.points_cost;
    $("updateOldImage").value = reward.image ?? "";

    updateDialog.showModal();
}

// ===========================
// delete
// =================================
const deleteDialog = $("deleteDialog");

function openDeleteRewardDialog(id){
    const reward = findReward(id);

    if (!reward){
        return;
    }

    $("deleteMessage").textContent =
    `Are you sure you want to delete "${reward.reward_item}"?`;

    $("deleteRewardId").value = reward.reward_id;

    deleteDialog.showModal();
}

$("cancelDelete").onclick = () =>deleteDialog.close();

$("confirmDelete").onclick = () => {
    $("deleteForm").submit();
};

// ===========================
// delete
// =================================
function renderReward(){

    const isAdmin = currentRole === "admin";

    const cards = rewards
        .filter(item => matches(item.reward_item, item.description))
        .map(item => `
            <article class="card badge-card item fade">

                <div class="photo">
                    ${item.image
                    ? `<img src="../${esc(item.image)}" alt="" onerror="this.remove()">`
                    : ""}
                </div>

                <h3>${esc(item.reward_item)}</h3>
                <p class="muted">ID: ${esc(item.reward_id)}</p>
                <p>${esc(item.description)}</p>
                <p class="muted">Requirement: ${esc(item.points_cost)} XP</p>

                ${isAdmin ? `
                <br>
                    <button class="btn btn-update" onclick="openUpdateRewardDialog(${Number(item.reward_id)})">Edit</button>
                    <br>
                    <button class="btn btn-delete" onclick="openDeleteRewardDialog(${Number(item.reward_id)})">Delete</button>
                `: ""}

            </article>`);

    $("cards").innerHTML = cards.length ? cards.join("") : '<p class="reward-empty">No rewards found.</p>';
}

// ================================
// // all button function
// =================================

$("btnCreate").onclick = () => openCreateRewardDialog();
$("dialogCreateClose").onclick = () => createDialog.close();
$("dialogUpdateClose").onclick = () => updateDialog.close();

function refreshReward(){
    renderReward();
}

applySearch(refreshReward);

async function initializeRewardPage() {
    try {
        currentRole = await getRole();

        if (currentRole != "admin"){
            $("btnCreate").style.display = "none";
        }
        rewards = await getRewards();
        refreshReward();
    } catch(error){
        console.error(error);
        $("message").innerHTML = `<p class="reward-empty">Could not load rewards: ${esc(error.message)}</p>`;
    }
}

initializeRewardPage();

