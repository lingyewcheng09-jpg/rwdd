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
  <link rel="stylesheet" href="css/rewards.css" />
  <title>Rewards | Fun Collectorss</title>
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
    <a href="history.php"><img src="../images/history.png" alt="Reviews Submission" />History</a>
    <br />
    <br />
    <p>Management</p>
    <a href="users.php"><img src="../images/user.png" alt="Reviews Submission" />User
      Management</a>
    <a href="challenges.php"><img src="../images/challenge.png" alt="Reviews Submission" />Challenges
      Management</a>
    <a href="achievement.php"><img src="../images/badge.png" alt="Reviews Submission" />Achievement
      Management</a>

    <a href="rewards.php" class="active" aria-current="page"><img src="../images/reward.png" alt="Reviews Submission" />Reward
      Management</a>

    <br />
    <br />
    <p>Account</p>
    <a href="profile.php"><img src="../images/profile.png" alt="Reviews Submission" />Profile</a>
    <a href="../auth/index.html"><img src="../images/logout.png" alt="Reviews Submission" />Log Out</a>
  </nav>
  <!-- ============ PAGE CONTENT: leaderboard Submission ============ -->
  <main class="main">
    <h1>Rewards Management</h1>
    <p>
      This page is use to create, update, delete, and view all the rewards
    </p>
    <hr />

    <div class="message" id="message"></div>

    <div class="header">
      <label class="search">
        <img src="../images/search.png" alt="Search" />
        <input
          type="search"
          id="search"
          placeholder="Search the user"
          aria-label="Search the user" />
      </label>
      <br>
      <button class="btn" id="btnCreate">+ Create</button>
    </div>
    <br>

    <div id="cards" class="reward-grid"></div>

    <!-- Create -->
    <dialog id="createDialog" class="dialog">
      <div class="dialog-head">
        <h2>Create Reward</h2>
        <button class="btn-close" id="dialogCreateClose" type="button" aria-label="Close">✕</button>
      </div>

      <form action="../../backend/api/rewards.php" method="POST" enctype="multipart/form-data">
        <div class="dialog-body">
          <div class="form-grid">

            <div class="field full">
              <label for="createRewardItem">Reward Item</label>
              <input type="text" id="createRewardItem" name="reward_item" required placeholder="Bottle" />
            </div>

            <div class="field full">
              <label for="createDescription">Description</label>
              <textarea id="createDescription" name="description" required placeholder="Describe this reward..."></textarea>
            </div>

            <div class="field">
              <label for="createPointsCost">Points Cost</label>
              <input type="number" id="createPointsCost" name="points_cost" min="1" required placeholder="150" />
            </div>

            <div class="field full">
              <label for="createImage">Image</label>
              <input type="file" id="createImage" name="image" accept="image/png,image/jpeg,image/webp" />
            </div>

          </div>
        </div>

        <div class="dialog-footer">
          <button class="btn-done" type="submit">Create</button>
        </div>
      </form>
    </dialog>

    <!-- Update -->
    <dialog id="updateDialog" class="dialog">
      <div class="dialog-head">
        <h2>Update Reward</h2>
        <button class="btn-close" id="dialogUpdateClose" type="button" aria-label="Close">✕</button>
      </div>

      <form action="../../backend/api/rewards.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="_method" value="PUT">
        <input type="hidden" name="id" id="updateRewardId">
        <input type="hidden" name="old_image" id="updateOldImage">

        <div class="dialog-body">
          <div class="form-grid">

            <div class="field full">
              <label for="updateRewardItem">Reward Item</label>
              <input type="text" id="updateRewardItem" name="reward_item" required>
            </div>

            <div class="field full">
              <label for="updateDescription">Description</label>
              <textarea id="updateDescription" name="description" required></textarea>
            </div>

            <div class="field">
              <label for="updatePointsCost">Points Cost</label>
              <input type="number" id="updatePointsCost" name="points_cost" min="1" required>
            </div>

            <div class="field full">
              <label for="updateImage">Image</label>
              <input type="file" id="updateImage" name="image" accept="image/png,image/jpeg,image/webp">
            </div>

          </div>
        </div>

        <div class="dialog-footer">
          <button class="btn-done" type="submit">Save</button>
        </div>
      </form>
    </dialog>

    <dialog id="deleteDialog">
      <div class="dialog-content">
        <h2>Delete Reward?</h2>
        <p id="deleteMessage">Are you sure you want to delete this reward?</p>

        <div class="dialog-actions">
          <button type="button" class="btn btn-ghost" id="cancelDelete">
            Cancel
          </button>

          <button type="button" class="btn btn-danger" id="confirmDelete">
            Yes, Delete
          </button>
        </div>
      </div>
    </dialog>

    <!-- hidden form for delete -->
    <form action="../../backend/api/rewards.php" method="POST" id="deleteForm">
      <input type="hidden" name="_method" value="DELETE">
      <input type="hidden" name="id" id="deleteRewardId">
    </form>

  </main>
  <div class="toast" id="toast" role="status" aria-live="polite"></div>
  <script src="js/admin.js"></script>
  <script src="js/rewards.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
</body>

</html>