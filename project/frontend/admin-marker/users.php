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
  <link rel="stylesheet" href="css/users.css" />
  <title>Users | Fun Collectorss</title>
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
    <a href="users.php" class="active" aria-current="page"><img src="../images/user.png" alt="Reviews Submission" />User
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
    <!-- Title -->
    <h1>Users Managment</h1>
    <p>This page is use create, update, delete, and view all the users</p>
    <hr />

    <!-- Header -->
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

    <!-- Table -->
    <div class="table">
      <section class="table-body">
        <table>
          <thead>
            <tr>
              <th>User ID</th>
              <th>Username</th>
              <th>Email</th>
              <th>TP Number</th>
              <th>Role</th>
              <th>Action</th>
            </tr>
          </thead>

          <tbody id="usersBody"></tbody>
        </table>
      </section>
    </div>

    <!-- Create -->
    <dialog id="createDialog" class="dialog">
      <div class="dialog-head">
        <h2>Create User</h2>
        <button class="btn-close" id="dialogCreateClose" type="button" aria-label="Close">
          ✕
        </button>
      </div>

      <form action="../../backend/api/admin/users.php" method="POST">
        <div class="dialog-body">
          <div class="form-grid">

            <div class="field">
              <label for="createUsername">Username</label>
              <input
                type="text"
                id="createUsername"
                required
                name="username"
                placeholder="Ivan" />
            </div>

            <div class="field">
              <label for="createPassword">Password</label>
              <input
                type="password"
                id="createPassword"
                required
                name="password"
                placeholder="********" />
            </div>

            <div class="field full">
              <label for="createEmail">Email</label>
              <input
                type="email"
                id="createEmail"
                required
                name="email"
                placeholder="ivanyong@gmail.com" />
            </div>

            <div class="field">
              <label for="createAge">Age</label>
              <input type="number" name="age" id="createAge" required placeholder="18" />
            </div>

            <div class="field">
              <label for="createTpNumber">TP Number</label>
              <input
                type="text"
                id="createTpNumber"
                required
                name="tp_number"
                placeholder="TP090955" />
            </div>

            <div class="field full">
              <label for="createCourse">Course</label>
              <input
                type="text"
                id="createCourse"
                name="course"
                required
                placeholder="Diploma in Business" />
            </div>

          </div>
        </div>

        <div class="dialog-footer">
          <button type="submit" class="btn-done">Create</button>
        </div>
      </form>
    </dialog>


    <!-- View -->
    <dialog id="viewDialog" class="dialog">
      <div class="dialog-head">
        <h2>User Details</h2>
        <button class="btn-close" id="dialogViewClose" aria-label="Close" type="button">
          ✕
        </button>
      </div>

      <div class="dialog-body">

        <div class="user-card">
          <span class="chip" id="viewRole"></span>
          <h3 id="viewUsername"></h3>
          <p id="viewEmail"></p>
        </div>

        <div class="reward-row">
          <div class="reward-box">
            <span class="reward-label">Rank</span>
            <b id="viewRank"></b>
          </div>
          <div class="reward-box">
            <span class="reward-label">Points balance</span>
            <b id="viewPointsBalance"></b>
          </div>
        </div>

        <h4 class="dialog-section">Account info</h4>
        <dl class="dialog-info">
          <dt>User ID</dt>
          <dd id="viewUserId"></dd>

          <dt>Password</dt>
          <dd id="viewPassword"></dd>

          <dt>Created At</dt>
          <dd id="viewCreatedAt"></dd>
        </dl>

        <h4 class="dialog-section">Personal info</h4>
        <dl class="dialog-info">
          <dt>Age</dt>
          <dd id="viewAge"></dd>

          <dt>TP Number</dt>
          <dd id="viewTpNumber"></dd>

          <dt>Course</dt>
          <dd id="viewCourse"></dd>
        </dl>

      </div>

      <div class="dialog-footer">
        <button class="btn-done" id="btn-done">Done</button>
      </div>
    </dialog>


    <!-- Update -->
    <dialog id="updateDialog" class="dialog">
      <div class="dialog-head">
        <h2>Update user</h2>
        <button class="btn-close" id="dialogUpdateClose" type="button" aria-label="Close">✕</button>
      </div>

      <form action="../../backend/api/admin/users.php" method="POST">
        <input type="hidden" name="_method" value="PUT" />
        <input type="hidden" name="id" id="updateUserId" />

        <div class="dialog-body">
          <div class="form-grid">

            <div class="field">
              <label for="updateUsername">Username</label>
              <input type="text" id="updateUsername" name="username" />
            </div>

            <div class="field">
              <label for="updateEmail">Email</label>
              <input type="email" id="updateEmail" name="email" />
            </div>

            <div class="field">
              <label for="updateAge">Age</label>
              <input type="number" id="updateAge" name="age" />
            </div>

            <div class="field">
              <label for="updateTpNumber">TP Number</label>
              <input type="text" id="updateTpNumber" name="tp_number" />
            </div>

            <div class="field full">
              <label for="updateCourse">Course</label>
              <input type="text" id="updateCourse" name="course" />
            </div>

            <div class="field">
              <label for="updateRole">Role</label>
              <select id="updateRole" name="role">
                <option value="user">User</option>
                <option value="marker">Marker</option>
                <option value="admin">Admin</option>
              </select>
            </div>

            <div class="field">
              <label for="updateRank">Rank</label>
              <input type="text" id="updateRank" name="rank" />
            </div>

            <div class="field">
              <label for="updatePointsBalance">Points Balance</label>
              <input type="number" id="updatePointsBalance" name="points_balance" />
            </div>

            <div class="field">
              <label for="updateCreatedAt">Created At</label>
              <input type="text" id="updateCreatedAt" readonly />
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
        <h2>Delete User?</h2>
        <p id="deleteMessage">Are you sure you want to delete this user?</p>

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
    <form action="../../backend/api/admin/users.php" method="POST" id="deleteForm" hidden>
      <input type="hidden" name="_method" value="DELETE">
      <input type="hidden" name="id" id="deleteUserId">
    </form>
  </main>

  <div class="toast" id="toast" role="status" aria-live="polite"></div>
  <script src="js/admin.js"></script>
  <script src="js/users.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
</body>

</html>