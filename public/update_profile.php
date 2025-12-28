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

  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['btn-username'])) {
      $username = trim($_POST['username']);
      $password = trim($_POST['password']);

      $check = $conn->prepare("SELECT password FROM Users WHERE UserID = ?");
      $check->bind_param('i', $_SESSION['UserID']);
      $check->execute();
      $hashed_password = $check->get_result()->fetch_all(MYSQLI_ASSOC)[0]['password'];

      if (password_verify($password, $hashed_password)) {
        $update = $conn->prepare("UPDATE Users SET username = ? WHERE UserID = ?");
        $update->bind_param('si', $username, $_SESSION['UserID']);

        if ($update->execute()) {
          header('Location: ./user_profile.php');
          exit();
        } else {
          $error = 'Update error';
        }
      } else {
        $error = 'Wrong password';
      }
    }

    if (isset($_POST['btn-password'])) {
      $new_password = trim($_POST['password-new']);
      $password = trim($_POST['password']);

      $check = $conn->prepare("SELECT password FROM Users WHERE UserID = ?");
      $check->bind_param('i', $_SESSION['UserID']);
      $check->execute();
      $hashed_password = $check->get_result()->fetch_all(MYSQLI_ASSOC)[0]['password'];

      if (password_verify($password, $hashed_password)) {
        $update = $conn->prepare("UPDATE Users SET password = ? WHERE UserID = ?");
        $update->bind_param('si', password_hash($new_password, PASSWORD_DEFAULT), $_SESSION['UserID']);

        if ($update->execute()) {
          header('Location: ./user_profile.php');
          exit();
        } else {
          $error = 'Update error';
        }
      } else {
        $error = 'Wrong password';
      }
    }
  }
?>
<!DOCTYPE html>
<html>
    <head>
    </head>
    <body>
        <form method="POST">
            <label>New Username</label>
            <input name="username">
            <br><br>
            <label>Current Password</label>
            <input name="password" type="password">
            <br><br>
            <input name="btn-username" type="submit">
        </form>
        <form method="POST">
            <label>New Password</label>
            <input name="password-new" type="password">
            <br><br>
            <label>Current Password</label>
            <input name="password" type="password">
            <br><br>
            <input name="btn-password" type="submit">
        </form>
        <?php if (isset($error)): ?><p><?= $error ?></p><?php endif; ?>
    </body>
</html>
