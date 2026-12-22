/*
=================================
* Filename : profile.js
* Description : Profile page for admin and marker (own information only)
=================================
*/


let user_profile = null;
let newPic = null;                       // the photo chosen in the dialog, not saved yet

const PIC_FOLDER = "../";

const params = new URLSearchParams(window.location.search);
const success = params.get("success");
const error = params.get("error");

if (success === "updated") {
    showToast("Profile updated successfully");
}

if (error) {
    const error_message = {
        update_failed: "Profile update failed",
        already_used: "Email or TP number already used",
        invalid_email: "Invalid email",
        invalid_age: "Age must be between 18 and 40",
        invalid_tp: "TP number must be TP followed by 6 digits, for example TP012345"
    };

    if (error_message[error]) {
        showToast(error_message[error]);
    }
}

if (params.toString()) {
    history.replaceState(null, "", window.location.pathname);
}

function fillForm(me) {
    $("username").value = me.username;
    $("email").value = me.email;
    $("age").value = me.age;
    $("tp_number").value = me.tp_number;
    $("course").value = me.course;
}

// put the saved photo (or the first letter) in the dialog
function resetDialogPic() {
    newPic = null;
    $("picInput").value = "";
    $("picMsg").textContent = "";
    $("dlgInitial").textContent = user_profile.username.charAt(0).toUpperCase();

    if (user_profile.profile_picture) {
        $("dlgPic").src = PIC_FOLDER + user_profile.profile_picture;
        $("dlgPic").hidden = false;
    } else {
        $("dlgPic").hidden = true;
    }
}

// show the profile picture on the profile card and in the top bar
function showPic(filename) {
    const url = PIC_FOLDER + filename;

    const top = document.querySelector("#userBtn img");
    if (top) top.src = url;

    const big = document.querySelector("#profileAvatar .avatar");
    if (!big) return;

    let img = big.querySelector("img");
    if (!img) {
        img = document.createElement("img");
        img.style.cssText = "position:absolute;inset:0;width:100%;height:100%;object-fit:cover";
        big.appendChild(img);
    }
    img.src = url;
}

function renderProfile() {
    const avatar = document.createElement("span");
    avatar.className = "avatar";
    avatar.textContent = user_profile.username.charAt(0).toUpperCase();
    $("profileAvatar").replaceChildren(avatar);

    $("profileName").textContent = user_profile.username;
    $("profileRole").innerHTML = `<span class="chip">${esc(user_profile.role)}</span>`;

    if (user_profile.profile_picture) showPic(user_profile.profile_picture);
}

function renderAbout() {
    $("aboutList").innerHTML = `
        <div><dt>Username</dt><dd>${esc(user_profile.username)}</dd></div>
        <div><dt>Email</dt><dd>${esc(user_profile.email)}</dd></div>
        <div><dt>Age</dt><dd>${esc(user_profile.age)}</dd></div>
        <div><dt>TP Number</dt><dd>${esc(user_profile.tp_number)}</dd></div>
        <div><dt>Course</dt><dd>${esc(user_profile.course)}</dd></div>
    `;
}

async function initializeProfilePage() {
    try {
        user_profile = await getProfile();
        renderProfile();
        renderAbout();
        fillForm(user_profile);
        resetDialogPic();
    } catch (err) {
        console.error(err);
        $("aboutList").innerHTML = `<p>Could not load profile: ${esc(err.message)}</p>`;
    }
}

const editDialog = $("editDialog");
const editForm = editDialog.querySelector("form");

$("btnEdit").onclick = () => editDialog.showModal();
$("dialogEditClose").onclick = () => editDialog.close();
$("dialogEditCancel").onclick = () => editDialog.close();

// click on the dark backdrop closes it
editDialog.addEventListener("click", (e) => {
    if (e.target === editDialog) editDialog.close();
});

// discard unsaved edits (and an unsaved photo) when closed
editDialog.addEventListener("close", () => {
    if (user_profile) {
        fillForm(user_profile);
        resetDialogPic();
    }
});

// choose a photo in the dialog (preview only, uploaded when Save is clicked)
$("btnPic").onclick = () => $("picInput").click();

$("picInput").onchange = () => {
    const file = $("picInput").files[0];
    if (!file) return;

    if (!["image/jpeg", "image/png", "image/webp"].includes(file.type)) {
        $("picMsg").textContent = "Only JPG, PNG or WEBP pictures are allowed";
        $("picInput").value = "";
        return;
    }

    if (file.size > 2 * 1024 * 1024) {
        $("picMsg").textContent = "Picture must be 2 MB or smaller";
        $("picInput").value = "";
        return;
    }

    $("picMsg").textContent = "";
    newPic = file;
    $("dlgPic").src = URL.createObjectURL(file);
    $("dlgPic").hidden = false;
};

// Save: upload the new photo first (if any), then save the details
editForm.addEventListener("submit", async (e) => {
    if (!newPic) return;                 // no new photo, normal save

    e.preventDefault();

    const formData = new FormData();
    formData.append("profile_picture", newPic);

    try {
        const res = await fetch("../../backend/api/profile_picture.php", { method: "POST", body: formData });
        const data = await res.json();
        if (!data.success) throw new Error(data.error);

        editForm.submit();               // now save the other details
    } catch (err) {
        $("picMsg").textContent = err.message;
    }
});

initializeProfilePage();