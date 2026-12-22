<?php
require_once "../../backend/security/admin_check.php";
?>

<!doctype html>
<!--
=================================
* Filename : index.html
* Date : 18/10/2026
* Author : ivan yong
* Description : The Challenge page: your numbers and the challenges
=================================
-->
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />

  <link rel="stylesheet" href="css/admin.css" />
  <link rel="stylesheet" href="css/reviews.css" />
  <link
    href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700&display=swap"
    rel="stylesheet" />

  <title>Review Submission | Fun Collectors</title>
</head>

<body class="splash-on">

  <header class="topbar">
    <a href="index.php" class="brand">
      <span class="logo">
        <img src="../images/logo.jpeg" alt="Fun Collectors Logo" />
      </span>
      Fun Collectors
    </a>

    <div class="top-right">
      <span class="points-pill" title="Points to spend">
        <img src="../images/points.png" alt="Points">
        <p>Points to Spend</p>
        <span id="ptsText">0</span>
      </span>

      <div class="user-wrap">
        <button class="user" id="userBtn" aria-haspopup="true" aria-expanded="false">
          <span class="avatar"><span id="userInitial"></span><img id="userPic" alt="Profile picture" onerror="this.remove()" /></span>
          <span class="user-name" id="userName">Loading...</span>
          <img src="../images/dropdown.png" alt="Drop Down Menu">
        </button>
        <div class="menu" id="userMenu" hidden>
          <div class="menu-info"><b id="menuRank"></b><span class="muted" id="menuPts"></span></div>
          <!-- BACKEND: the logout should also end the session -->
          <a href="../auth/index.html">Log out</a>
        </div>
      </div>
    </div>
  </header>

  <nav class="sidebar" aria-label="Dashboard">
    <p>Review</p>
    <a href="index.php" class="active" aria-current="page">
      <img src="../images/review.png" alt="Reviews Submission" />
      Reviews Submission
    </a>
    <a href="leaderboard.php"><img
        src="../images/leaderboard.png"
        alt="Leaderboard" />Leaderboard</a>
    <a href="history.php"><img src="../images/history.png" alt="History" />History</a>
    <br />
    <br />
    <p>Management</p>
    <a href="users.php"><img src="../images/user.png" alt="Users" />User
      Management</a>
    <a href="challenges.php"><img src="../images/challenge.png" alt="Challenges" />Challenges
      Management</a>
    <a href="achievement.php"><img src="../images/badge.png" alt="Achievement" />Achievement
      Management</a>

    <a href="rewards.php"><img src="../images/reward.png" alt="Reward" />Reward
      Management</a>

    <br />
    <br />
    <p>Account</p>
    <a href="profile.php"><img src="../images/profile.png" alt="Reviews Submission" />Profile</a>
    <a href="../auth/index.html"><img src="../images/logout.png" alt="Reviews Submission" />Log Out</a>
  </nav>

  <!-- ============ PAGE CONTENT: Review Submission ============ -->
  <main class="main">
    <h1>Reviews Submission Page</h1>
    <p class="muted">This page is use to review the studnet submission</p>
    <hr />
    <div class="stats" id="stats"></div>
    <div class="chart-row">
      <div style="height: 260px" class="chart">
        <canvas id="pie_chart"></canvas>
      </div>

      <div style="height: 260px" class="chart">
        <canvas id="line_chart"></canvas>
      </div>
    </div>

    <div class="filters" id="filters">
      <button class="filter" data-f="all" aria-pressed="true">All</button>
      <button class="filter" data-f="pending" aria-pressed="false">Pending</button>
      <button class="filter" data-f="approved" aria-pressed="false">
        Approved
      </button>
      <button class="filter" data-f="rejected" aria-pressed="false">
        Rejected
      </button>

      <label class="search">
        <div class="toast" id="toast" role="status" aria-live="polite"></div>
        <img src="../images/search.png" alt="Search" />
        <input
          type="search"
          id="search"
          placeholder="Search the user"
          aria-label="Search the user" />
      </label>
      <button class="btn" id="export"><a href="../../backend/api/export.php">Export Full Database Report</a></button>
    </div>

    <div class="table">
      <section class="table-body">
        <table>
          <thead>
            <tr>
              <th>Submission ID</th>
              <th>Challenge Title</th>
              <th>Username</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>

          <tbody id="submissionBody"></tbody>
        </table>
      </section>

      <!-- Dialog -->
      <dialog id="submissionDialog" class="dialog">
        <div class="dialog-head">
          <h2>Submission <span id="dId"></span></h2>
          <button class="btn-close" id="dialogClose" aria-label="Close">
            ✕
          </button>
        </div>

        <div class="dialog-body">
          <div class="review-top">
            <dl class="dialog-info">
              <dt>Challenge</dt>
              <dd id="dChallenge"></dd>
              <dt>User</dt>
              <dd id="dUser"></dd>
              <dt>Points</dt>
              <dd id="dPoints"></dd>
              <dt>Submitted</dt>
              <dd id="dDate"></dd>
              <dt>Status</dt>
              <dd id="dStatus"></dd>
            </dl>

            <div class="review-photo" id="dPhotoBox">
              <img id="dPhoto" alt="Submitted Photo" class="submission-photo" />
              <small class="photo-hint">Click to enlarge</small>
            </div>
          </div>

          <label for="dNote">Note (shown to the user if rejected)</label>
          <textarea id="dNote" rows="2"></textarea>
        </div>

        <div class="dialog-footer">
          <button class="btn-reject" id="dReject">Reject</button>
          <button class="btn-approve" id="dApprove">Approve</button>
        </div>
      </dialog>

      <!-- the photo, shown big -->
      <dialog id="photoDialog" class="photo-dialog">
        <img id="photoBig" alt="Submitted photo (large)" />
      </dialog>
    </div>
  </main>
  <div class="toast" id="toast" role="status" aria-live="polite"></div>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
  <script src="js/admin.js"></script>
  <script src="js/reviews.js"></script>


</body>

<.php>