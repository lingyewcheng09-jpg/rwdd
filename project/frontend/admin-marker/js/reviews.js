/*
=================================
* Filename : reviews.js
* Date : 18/10/2026
* Author : ivan yong
* Description : Review submission table and review actions
=================================
*/

// =======================
// the 3 card stat
// =======================
let submission = [];
let stats = [];

function getReviewCounts(){
  return submission.reduce((counts, submission) => {
    const status = String(submission.status || "").toLowerCase();
    if (status === "approved") {
      counts.approved++;
    } else if (status === "pending"){
      counts.pending++;
    } else {
      counts.rejected++;
    }
    return counts
  }, {approved: 0, pending: 0, rejected: 0});
}

function renderReviewStat(){

  const counts = getReviewCounts();

  const items = [
    {label: "Completed", value: counts.approved, sub: "Completed by all the student"},
    {label: "Pending", value: counts.pending, sub: "Waiting to mark"},
    {label: "Rejected", value: counts.rejected, sub: "Submission that were not acceptable"}
  ];

  $("stats").innerHTML = items.map(item => `
    <div class="card stat">
      <span class="stat__label">${item.label}</span>
      <b class="stat__value">${item.value}</b>
      <span class="stat__sub">${item.sub}</span>
    </div>
    `).join("");
}

// ============================
// pie chart in review page
// ===========================
let pieChart = null;
function renderReviewPieChart(){

  const counts = getReviewCounts();

  const data = [counts.approved, counts.pending, counts.rejected];

  if (pieChart){
    pieChart.data.datasets[0].data = data;
    pieChart.update();
    return;
  }

  pieChart = new Chart($("pie_chart"), {
    type : "pie",
    data : {
      labels: ["Approved", "Pending", "Rejected"],
      datasets: [{data,
        backgroundColor: ["#0c9260", "#f5a623", "#d64545"]
      }]
    },
    options: {responsive: true, maintainAspectRatio: false}
  });
}

// ============================
// line chart in review page
// ===========================
let lineChart = null;
function renderReivewLineChart() {
  const labels = ["Mon", "Tue", "Wed", "Thu", "Fri"];
  const counts = labels.map((_, index) =>
    submission.filter(s => {
      const date = new Date(String(s.submitted_at).replace(" ", "T"));
      return !Number.isNaN(date.getTime()) && date.getDay() === index + 1;   // Mon = 1
    }).length
  );

  if (lineChart) {
    lineChart.data.datasets[0].data = counts;
    lineChart.update();
    return;
  }
  lineChart = new Chart($("line_chart"), {
  type: "line",
  data: {
    labels,
    datasets: [{
      data: counts,
      borderColor: "#0c9260",
      backgroundColor: "rgba(12, 146, 96, 0.12)",
      fill: true,
      tension: 0.35,
      pointRadius: 3,                       // small dots always visible
      pointHoverRadius: 6,                  // grows when hovered
      pointBackgroundColor: "#0c9260",
      pointHoverBorderColor: "#fff",
      pointHoverBorderWidth: 2
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    interaction: { mode: "index", intersect: false },   // ← the important part
    plugins: {
      legend: { display: false },
      tooltip: {
        backgroundColor: "#1f2a24",
        padding: 10,
        cornerRadius: 8,
        displayColors: false,
        callbacks: {
          label: item => item.parsed.y + " submissions"   // text shown in the hover box
        }
      }
    },
    scales: {
      y: { beginAtZero: true, ticks: { stepSize: 1 } }    // whole numbers only
    }
  }
});
}

// ==================================
// Table Submmision
// ================================

const dialog = $("submissionDialog");
const tbody  = $("submissionBody");
let current = null;                 // the submission being viewed


let levelFilter = "all";
function renderReviewTable() {

  const shown = submission.filter(c => (levelFilter === "all" || c.status === levelFilter) &&
  matches(c.title, c.username)
  );

  tbody.innerHTML = shown.length ? shown.map(s => `
    <tr>
      <td>${s.submission_id}</td>
      <td>${esc(s.title)}</td>
      <td>${esc(s.username)}</td>
      <td>${esc(s.status)}</td>
      <td><button class="btn" data-view="${s.submission_id}">View</button></td>
    </tr>`).join(""): '<tr><td colspan="5">No submission found</td></tr>';
}

$("filters").addEventListener("click", event => {
  const btn = event.target.closest(".filter");

  if (!btn) {
    return;
  }

  levelFilter = btn.dataset.f;

  document.querySelectorAll(".filter").forEach(b => 
    b.setAttribute("aria-pressed", b === btn)
  );

  renderReviewTable();

});

// 2. open the dialog and fill it
function openDialog(id) {
  current = submission.find(s => Number(s.submission_id) === Number(id));

  if (!current) {
    console.log("not found", id, submission);
    return;
  }

  dialog.showModal();

  $("dId").textContent = "#" + current.submission_id;
  $("dChallenge").textContent = current.title ?? current.challenges_id;
  $("dUser").textContent = current.username ?? current.user_id;
  $("dPoints").textContent = current.points_reward ?? "-";
  $("dDate").textContent = current.submitted_at ?? "-";
  $("dStatus").textContent = current.status;
  $("dNote").value = current.rejection_reason ?? "";
  $("dStatus").className = "badge badge--" + current.status;


  // the API sends the photo as "photo" (photo_path is removed in submission.php)
  $("dPhoto").src = current.photo ?? "";
  $("dPhotoBox").hidden = !current.photo;

  const canReview = current.status === "pending";
  $("dApprove").hidden = !canReview;
  $("dReject").hidden = !canReview;
}

tbody.addEventListener("click", event => {
  const button = event.target.closest("[data-view]");
  if (button) openDialog(button.dataset.view);
});

$("dialogClose").onclick = () => dialog.close();

// click the small photo -> big photo; click outside the photo (or press Esc) -> back
$("dPhoto").onclick = () => {
  $("photoBig").src = $("dPhoto").src;
  $("photoDialog").showModal();
};
$("photoDialog").addEventListener("click", event => {
  if (event.target.id !== "photoBig") {
    event.currentTarget.close();
  }
});

async function reviewCurrent(status) {
  if (!current) return;

  const formData = new FormData();
  formData.append("_method", "PUT");
  formData.append("action", "admin");
  formData.append("id", current.submission_id);
  formData.append("status", status);
  formData.append("reason", $("dNote").value);

  try {
    await request("submission.php", {
      method: "POST",
      body: formData
    });

    dialog.close();
    submission = await getSubmissions();
    refreshReview();
  } catch (error) {
    alert(error.message);
  }
}

$("dApprove").onclick = () => reviewCurrent("approve");
$("dReject").onclick = () => reviewCurrent("reject");

// =================================
// Start
// =================================
applySearch(renderReviewTable);

function refreshReview(){
  renderReviewStat();
  renderReviewPieChart();
  renderReivewLineChart();
  renderReviewTable();
}

async function initializeReviewPage() {
  try {
    currentRole = await getRole();

    if (currentRole != "admin") {
      $("export").style.display = "none";
    }

    submission = await getSubmissions();
    refreshReview();
  } catch (error) {
    console.error(error);
    tbody.innerHTML = `<tr><td colspan="5">Could not load submissions: ${esc(error.message)}</td></tr>`;
  }
}

initializeReviewPage();