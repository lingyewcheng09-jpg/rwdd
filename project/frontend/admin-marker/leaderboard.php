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
  <link rel="stylesheet" href="css/leaderboard.css" />
  <title>Leaderboard | Fun Collectorss</title>
</head>

<body>
  <header class="topbar">
    <a href="index.html" class="brand">
      <span class="logo">
        <img src="../images/logo.jpeg" alt="Fun Collectors Logo" />
      </span>
      Fun Collectors
    </a>

    <div class="top-right">
      <span class="points-pill" title="Points to spend">
        <p>Points to Spend</p>
        <span id="ptsText">0</span>
      </span>

      <div class="user-wrap">
        <button
          class="user"
          id="userBtn"
          aria-haspopup="true"
          aria-expanded="false">
          <span class="avatar"><span id="userInitial"></span><img id="userPic" alt="Profile picture" onerror="this.remove()" /></span>
          <span class="user-name" id="userName">Loading...</span>
          <img src="../images/dropdown.png" alt="Drop Down Menu">
        </button>
        <div class="menu" id="userMenu" hidden>
          <div class="menu-info">
            <b id="menuRank"></b><span class="muted" id="menuPts"></span>
          </div>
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
    <a href="leaderboard.php" class="active" aria-current="page"><img
        src="../images/leaderboard.png"
        alt="Reviews Submission" />Leaderboard</a>
    <a href="history.php"><img src="../images/history.png" alt="Reviews Submission" />History</a>
    <br />
    <br />
    <p>Management</p>
    <a href="users.php"><img src="../images/user.png" alt="Reviews Submission" />User
      Management</a>
    <a href="challenges.php"><img src="../images/challenge.png" alt="Reviews Submission" />Challenges
      Management</a>
    <a href="badges.php"><img src="../images/badge.png" alt="Reviews Submission" />Achievement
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
    <h1>Leaderboard Page</h1>
    <p>This page is use to show the rank and leaderboard</p>
    <hr />
    <div class="rank">

      <!-- LEFT: selected rank, its range and one sentence (filled by js/leaderboard.js) -->
      <div class="rank-left">
        <span class="rank-label">Selected rank</span>
        <h2 id="rankName"></h2>
        <p class="rank-range" id="rankRange"></p>
        <p class="rank-poem" id="rankPoem"></p>
      </div>

      <!-- CENTER: the carousel -->
      <div class="rank-body">
        <button id="prev" aria-label="Previous">&lt;</button>

        <div class="track" id="track">

          <div class="item active">
            <img src="../images/seed.png" alt="Seed" />
            <p>Seed</p>
            <p>0-99</p>
          </div>
          <div class="item">
            <img src="../images/sprout.png" alt="Sprout" />
            <p>Sprout</p>
            <p>100-499</p>
          </div>
          <div class="item">
            <img src="../images/sampling.png" alt="Sapling" />
            <p>Sapling</p>
            <p>500-999</p>
          </div>
          <div class="item">
            <img src="../images/tree.png" alt="Tree" />
            <p>Tree</p>
            <p>1000-1499</p>
          </div>
          <div class="item">
            <img src="../images/forest.png" alt="Forest" />
            <p>Forest</p>
            <p>1500+</p>
          </div>
        </div>
        <button id="next" aria-label="Next">&gt;</button>
      </div>

      <!-- RIGHT: all ranks and their points (filled by js/leaderboard.js) -->
      <div class="rank-list" id="rankList"></div>
    </div>
    <br />
    <label class="search">
      <img src="../images/search.png" alt="Search" />
      <input
        type="search"
        id="search"
        placeholder="Search the user"
        aria-label="Search the user" />
    </label>
    <div class="table">
      <div class="section-head">
        <h2>Top 20</h2>
      </div>
      <section class="table-body">
        <table>
          <thead>
            <th>#</th>
            <th>Name</th>
            <th>Rank</th>
            <th>Points</th>
          </thead>

          <tbody id="leaderboardBody"></tbody>
        </table>
      </section>
    </div>
    <div class="container">
  </main>
  <div class="toast" id="toast" role="status" aria-live="polite"></div>
  <script src="js/admin.js"></script>
  <script src="js/leaderboard.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
</body>

</html>