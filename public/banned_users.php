<?php
  require 'nav_bar.php';
  include("../config/db.php");

  if (session_status() == PHP_SESSION_NONE) {
    session_start();
  }

  if (!isset($_SESSION['is_logged_in'])) {
    header('Location: ./login.php');
    exit();
  }

  if ($_SESSION['role'] !== 'Admin') {
    header('Location: ./dashboard.php');
    exit();
  }

  $ban_querry = $conn->prepare("SELECT UserID FROM BannedUsers");
  $ban_querry->execute();
  $banned_users = $ban_querry->get_result()->fetch_all(MYSQLI_ASSOC)[0];

  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($banned_users as $banned_user) {
      if (isset($_POST['unban-' . $banned_user])) {
        $delete_querry = $conn->prepare("DELETE FROM BannedUsers WHERE UserID = ?");
        $delete_querry->bind_param('i', $banned_user);

        if ($delete_querry->execute()) {
          header('Location: ./dashboard.php');
          exit();
        }
      }
    }
  }
?>
<html>
  <head>
      <title>LeGic - Dashboard</title>
  </head>
  <body> 
    <?php if (count($banned_users) > 0): ?>
      <?php foreach ($banned_users as $banned_user_id): ?>
        <div style="background-color: #333;">
          <?php
            $user_querry = $conn->prepare("SELECT username, pfp FROM Users WHERE UserID = ?");
            $user_querry->bind_param('i', $banned_user_id);
            $user_querry->execute();
            $banned_user = $user_querry->get_result()->fetch_all()[0];
          ?>
          <h1><?= htmlspecialchars($banned_user[0]) ?></h1>
          <img src="./imgs/<?= htmlspecialchars($banned_user[1]) ?>" style="max-width: 200px; max-height: 200px;">
          <form method="POST">
            <input type="submit" name="unban-<?= $banned_user_id ?>" value="Unban user">
          </form>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </body>
</html>
