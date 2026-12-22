<?php
require_once "../../backend/security/admin_check.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Challenges Management | Fun Collectors</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

  <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="css/admin.css">
  <link rel="stylesheet" href="css/challenges.css">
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

  <!-- Sidebar -->
  <nav class="sidebar" aria-label="Dashboard">

    <p>Review</p>

    <a href="index.php">
      <img src="../images/review.png" alt="Review">
      Reviews Submission
    </a>

    <a href="leaderboard.php">
      <img src="../images/leaderboard.png" alt="Leaderboard">
      Leaderboard
    </a>

    <a href="history.php">
      <img src="../images/history.png" alt="History">
      History
    </a>

    <br><br>

    <p>Management</p>

    <a href="users.php">
      <img src="../images/user.png" alt="Users">
      User Management
    </a>

    <a href="challenges.php" class="active" aria-current="page">
      <img src="../images/challenge.png" alt="Challenges">
      Challenges Management
    </a>

    <a href="achievement.php">
      <img src="../images/badge.png" alt="Achievement">
      Achievement Management
    </a>

    <a href="rewards.php">
      <img src="../images/reward.png" alt="Rewards">
      Reward Management
    </a>

    <br><br>

    <p>Account</p>

    <a href="profile.php">
      <img src="../images/profile.png" alt="Account">
      Profile
    </a>

    <a href="../auth/index.html">
      <img src="../images/logout.png" alt="Logout">
      Log Out
    </a>

  </nav>

  <!-- Main Content -->
  <main class="main">

    <div class="page-heading">
      <h1>Challenges Management</h1>
      <p>Manage environmental challenges, rewards and deadlines.</p>
    </div>

    <hr>

    <!-- Search and Create -->
    <div class="header">

      <label class="search">
        <img src="../images/search.png" alt="">

        <input
          type="search"
          id="search"
          placeholder="Search challenges..."
          aria-label="Search challenges">
      </label>
      <br>
      <button class="btn" id="btnCreateChallenge">
        + Create Challenge
      </button>

    </div>

    <!-- Challenge Table -->
    <div class="table">

      <section class="table-body">

        <table>

          <thead>
            <tr>
              <th>Challenge ID</th>
              <th>Title</th>
              <th>Category</th>
              <th>Quantity</th>
              <th>Action</th>
            </tr>
          </thead>

          <tbody id="challengeBody">
          </tbody>

        </table>

      </section>

    </div>

    <!-- Create Challenge Dialog -->
    <dialog id="createDialog" class="dialog">

      <div class="dialog-head">
        <h2>Create Challenge</h2>
        <button class="btn-close" id="dialogCreateClose" type="button" aria-label="Close">
          ✕
        </button>
      </div>

      <form
        action="../../backend/api/challenge.php"
        method="POST"
        enctype="multipart/form-data">
        <input type="hidden" name="action" value="create">

        <div class="dialog-body">
          <div class="form-grid">

            <div class="field full">
              <label for="createTitle">Title</label>
              <input
                type="text"
                id="createTitle"
                name="title"
                required
                placeholder="Collect Tin">
            </div>

            <div class="field full">
              <label for="createDescription">Description</label>
              <textarea
                name="description"
                id="createDescription"
                placeholder="Describe this challenge..."></textarea>
            </div>

            <div class="field">
              <label for="createQuantity">Quantity</label>
              <input
                type="number"
                id="createQuantity"
                name="quantity"
                min="1"
                required
                placeholder="1">
            </div>

            <div class="field">
              <label for="createCategory">Category</label>
              <select name="category" id="createCategory" required>
                <option value="beginner">Beginner</option>
                <option value="intermediate">Intermediate</option>
                <option value="advanced">Advanced</option>
              </select>
            </div>

            <div class="field">
              <label for="createPointsReward">Points Reward</label>
              <input
                type="number"
                id="createPointsReward"
                name="points_reward"
                min="0"
                required
                placeholder="180">
            </div>

            <div class="field">
              <label for="createXpReward">XP Reward</label>
              <input
                type="number"
                id="createXpReward"
                name="xp_reward"
                min="0"
                required
                placeholder="180">
            </div>

            <div class="field">
              <label for="createLocation">Location</label>
              <select name="location" id="createLocation" required>
                <option value="block_a">block_a</option>
                <option value="block_b">block_b</option>
                <option value="block_c">block_c</option>
                <option value="block_d">block_d</option>
              </select>
            </div>

            <div class="field full">
              <label for="createImage">Image</label>
              <input
                type="file"
                name="image"
                id="createImage"
                accept="image/png,image/jpeg,image/webp">
            </div>

          </div>
        </div>

        <div class="dialog-footer">
          <button type="submit" class="btn-done">Create Challenge</button>
        </div>
      </form>

    </dialog>


    <!-- View Challenge Dialog -->
    <dialog id="viewDialog" class="dialog">

      <div class="dialog-head">
        <h2>Challenge Details</h2>
        <button class="btn-close" id="dialogViewClose" type="button" aria-label="Close">
          ✕
        </button>
      </div>

      <div class="dialog-body">

        <img src="" alt="Challenge image" id="image" class="challenge-image">

        <div class="challenge-card">
          <span class="chip" id="category"></span>
          <h3 id="title"></h3>
          <p id="description"></p>
        </div>

        <div class="reward-row">
          <div class="reward-box">
            <span class="reward-label">Points</span>
            <b id="pointsReward"></b>
          </div>
          <div class="reward-box">
            <span class="reward-label">XP</span>
            <b id="xpReward"></b>
          </div>
        </div>

        <h4 class="dialog-section">Challenge info</h4>
        <dl class="dialog-info">
          <dt>Challenge ID</dt>
          <dd id="challengeId"></dd>

          <dt>Quantity</dt>
          <dd id="quantity"></dd>

          <dt>Location</dt>
          <dd id="location"></dd>
        </dl>

      </div>

      <div class="dialog-footer">
        <button class="btn-done" id="dialogViewDone" type="button">Done</button>
      </div>

    </dialog>


    <!-- Update Challenge Dialog -->
    <dialog id="updateDialog" class="dialog">

      <div class="dialog-head">
        <h2>Update Challenge</h2>
        <button class="btn-close" id="dialogUpdateClose" type="button" aria-label="Close">
          ✕
        </button>
      </div>

      <form
        action="../../backend/api/challenge.php"
        method="POST"
        enctype="multipart/form-data">
        <input type="hidden" name="_method" value="PUT">

        <div class="dialog-body">
          <div class="form-grid">

            <div class="field">
              <label for="updateChallengeId">Challenge ID</label>
              <input
                type="text"
                id="updateChallengeId"
                name="id"
                readonly>
            </div>

            <div class="field">
              <label for="updateQuantity">Quantity</label>
              <input
                type="number"
                id="updateQuantity"
                name="quantity"
                min="1"
                required>
            </div>

            <div class="field full">
              <label for="updateTitle">Title</label>
              <input
                type="text"
                id="updateTitle"
                name="title"
                required>
            </div>

            <div class="field full">
              <label for="updateDescription">Description</label>
              <textarea
                id="updateDescription"
                name="description"></textarea>
            </div>

            <div class="field">
              <label for="updateCategory">Category</label>
              <select id="updateCategory" name="category" required>
                <option value="beginner">Beginner</option>
                <option value="intermediate">Intermediate</option>
                <option value="advanced">Advanced</option>
              </select>
            </div>

            <div class="field">
              <label for="updateLocation">Location</label>
              <select id="updateLocation" name="location" required>
                <option value="block_a">block_a</option>
                <option value="block_b">block_b</option>
                <option value="block_c">block_c</option>
                <option value="block_d">block_d</option>
              </select>
            </div>

            <div class="field">
              <label for="updatePointsReward">Points Reward</label>
              <input
                type="number"
                id="updatePointsReward"
                name="points_reward"
                min="0"
                required>
            </div>

            <div class="field">
              <label for="updateXpReward">XP Reward</label>
              <input
                type="number"
                id="updateXpReward"
                name="xp_reward"
                min="0"
                required>
            </div>

            <div class="field full">
              <label for="challengeImage">Image</label>
              <input type="file" id="challengeImage" name="image" accept="image/*">
              <img id="currentImage" alt="Current challenge image">
            </div>

          </div>
        </div>

        <div class="dialog-footer">
          <button type="submit" class="btn-done">Save Changes</button>
        </div>
      </form>

    </dialog>

    <dialog id="deleteDialog">
      <div class="dialog-content">
        <h2>Delete Challenges?</h2>
        <p id="deleteMessage">Are you sure you want to delete this challenge?</p>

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
  </main>

  <form action="../../backend/api/challenge.php" method="POST" id="deleteForm">
    <input type="hidden" name="_method" value="DELETE">
    <input type="hidden" name="id" id="deleteChallengeId">
  </form>

  <div class="toast" id="toast" role="status" aria-live="polite"></div>
  <!-- JavaScript -->
  <script src="js/admin.js"></script>
  <script src="js/challenges.js"></script>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>

</body>

</html>