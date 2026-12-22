<?php
require_once "../../backend/security/admin_check.php";
?>

<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />

  <link rel="stylesheet" href="css/admin.css" />
  <link
    href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700&display=swap"
    rel="stylesheet" />
  <link rel="stylesheet" href="css/history.css" />
  <title>History | Fun Collectors</title>
</head>

<body>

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
    <a href="index.php">
      <img src="../images/review.png" alt="Reviews Submission" />
      Reviews Submission
    </a>
    <a href="leaderboard.php"><img
        src="../images/leaderboard.png"
        alt="Reviews Submission" />Leaderboard</a>
    <a href="history.php" class="active" aria-current="page"><img src="../images/history.png" alt="Reviews Submission" />History</a>
    <br />
    <br />
    <p>Management</p>
    <a href="users.php"><img src="../images/user.png" alt="Reviews Submission" />User
      Management</a>
    <a href="challenges.php"><img src="../images/challenge.png" alt="Reviews Submission" />Challenges
      Management</a>
    <a href="achievement.php"><img src="../images/badge.png" alt="Reviews Submission" />Achievement
      Management</a>

    <a href="rewards.php"><img src="../images/reward.png" alt="Reviews Submission" />Reward
      Management</a>

    <br />
    <br />
    <p>Account</p>
    <a href="profile.php"><img src="../images/profile.png" alt="Reviews Submission" />Profile</a>
    <a href="../auth/index.html"><img src="../images/logout.png" alt="Reviews Submission" />Log Out</a>
  </nav>
  <!-- ============ PAGE CONTENT: leaderboard Submission ============ -->
  <main class="main">
    <h1>History Page</h1>
    <p>View user achievements, reward redemptions and challenge submissions.</p>
    <hr />

    <!-- User Achievements -->
    <section class="history-section">
      <h2>User Achievements</h2>
      <div class="table-card">
        <table>
          <thead>
            <tr>
              <th>Username</th>
              <th>Achievement</th>
              <th>Unlocked At</th>
            </tr>
          </thead>
          <tbody id="achievementBody"></tbody>
        </table>
      </div>
    </section>

    <!-- Reward Redemptions -->
    <section class="history-section">
      <h2>Reward Redemptions</h2>
      <div class="table-card">
        <table>
          <thead>
            <tr>
              <th>Redemption ID</th>
              <th>Username</th>
              <th>Reward</th>
              <th>Points Spent</th>
              <th>Redeemed At</th>
            </tr>
          </thead>
          <tbody id="redemptionBody"></tbody>
        </table>
      </div>
    </section>

    <!-- Challenge Submissions -->
    <section class="history-section">
      <h2>Challenge Submissions</h2>
      <div class="table-card">
        <table>
          <thead>
            <tr>
              <th>Submission ID</th>
              <th>Username</th>
              <th>Challenge</th>
              <th>Status</th>
              <th>Submitted At</th>
            </tr>
          </thead>
          <tbody id="submissionBody"></tbody>
        </table>
      </div>
    </section>

  </main>
  <div class="toast" id="toast" role="status" aria-live="polite"></div>
  <script src="js/admin.js"></script>
  <script src="js/history.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
</body>

</html>