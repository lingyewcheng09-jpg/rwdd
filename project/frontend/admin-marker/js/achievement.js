/*
=================================
* Filename : achievement.js
* Date : 18/10/2026
* Author : ivan yong
* Description : create, update, delete and review for each achievement
=================================
*/

let achievements = [];

const updateDialog = $("updateDialog");
const viewDialog = $("viewDialog");
const createDialog = $("createDialog");

const findAchievement = id => achievements.find(achievement => Number(achievement.achievement_id) === Number(id));

const params = new URLSearchParams(window.location.search);
const success = params.get("success");
const error = params.get("error");
const auth = params.get("auth");
const id_failed = params.get("id_failed");
const hue = name => (String(name).charCodeAt(0) * 37) % 360;

if (success){
    const success_message = {
        created: "Achievement created successfully",
        updated: "Achievement updated succesfully",
        deleted: "Achievement deleted successfully"
    };

    if (success_message[success]){
        showToast(success_message[success]);
    }
}

if (error){

    const error_message = {
        create_failed: "Achievement created failed",
        update_failed: "Achievement updated failed",
        delete_failed: "Achievement deleted failed",
        image_failed: "Imgae upload failed",
        no_chages: "Database no changes",
        achievements_not_found: "Achievement not found"
    };

    if(error_message[error]){
        showToast(error_message[error]);
    }
}

if (auth){

    const error_message = {
        auth: "You are not allow to perform this action"
    };

    if(error_message[auth]){
        showToast(error_message[auth]);
    }
}

if (id_failed){

    const error_message = {
        invalid_id: "You are not allow to perform this action"
    };

    if(error_message[id_failed]){
        showToast(error_message[id_failed]);
    }
}

if (params.toString()) {
    history.replaceState(null, "", window.location.pathname);   // so a refresh doesn't show the message again
}

function openCreateAchievementDialog(){

    console.log("Create Dialog Click");
    createDialog.showModal();
}

// ===========================
// update
// =================================
function openUpdateAchievementDialog(id){

    console.log("Update Dialog Click");
    const achievement = findAchievement(id);
 
    if (!achievement){
        return;
    }
 
    $("updateAchievementId").value = achievement.achievement_id;
    $("updateAchievementName").value = achievement.achievement_name;
    $("updateAchievementDescription").value = achievement.achievement_description;
    $("updateRequirementValue").value = achievement.requirement_value;
 
    updateDialog.showModal();
}

// ===========================
// delete
// =================================
const deleteDialog = $("deleteDialog");

function openDeleteAchievementDialog(id){
    const achievement = findAchievement(id);

    if (!achievement){
        return;
    }

    $("deleteMessage").textContent =
    `Are you sure you want to delete "${achievement.achievement_name}"?`;

    $("deleteAchievementId").value = achievement.achievement_id;

    deleteDialog.showModal();
}

$("cancelDelete").onclick = () =>deleteDialog.close();

$("confirmDelete").onclick = () => {
    $("deleteForm").submit();
};


// ===========================
// show achievement
// =================================
function renderAchievement(){
    const isAdmin = currentRole === "admin";

    const cards = achievements
        .filter(item => matches(item.achievement_name, item.achievement_description))
        .map(item => `
            <article class="card badge-card item fade">
              <div class="photo">
                ${item.achievement_image
                    ? `<img src="../${esc(item.achievement_image)}" alt="" onerror="this.remove()">`
                    : ""}
              </div>
              <h3>${esc(item.achievement_name)}</h3>
              <p class="muted">ID: ${esc(item.achievement_id)}</p>
              <p>${esc(item.achievement_description)}</p>
              <p class="muted">Requirement: ${esc(item.requirement_value)} XP</p>
              ${isAdmin ? `
              <br>
                <button class="btn btn-update"onclick="openUpdateAchievementDialog(${Number(item.achievement_id)})">Edit</button>
                <br>
                <button class="btn btn-delete" onclick="openDeleteAchievementDialog(${Number(item.achievement_id)})">Delete</button>
              ` : ""}
            </article>`);

    $("achievement").innerHTML = cards.length ? cards.join("") : '<p class="muted">No achievements found.</p>';
}

// ================================
// // all button function
// =================================

$("btnCreate").onclick = () => openCreateAchievementDialog();
$("dialogCreateClose").onclick = () => createDialog.close();
$("dialogUpdateClose").onclick = () => updateDialog.close();

function refreshAchievement(){
    renderAchievement();
}

applySearch(refreshAchievement);

async function initializeAchievementPage(){
    try {

        currentRole = await getRole();

        if (currentRole != "admin"){
            $("btnCreate").style.display = "none";
        }
        achievements = await getAchievement();
        refreshAchievement();
    } catch (error) {
        console.error(error);
        $("achievement").innerHTML = `<p class="ach-empty">Could not load achievements: ${esc(error.message)}</p>`;
    }
}

initializeAchievementPage();