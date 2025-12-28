<?php
  require 'nav_bar.php';
  include("../config/db.php");

  if (session_status() == PHP_SESSION_NONE) {
    session_start();
  }

  if (empty($_SESSION['is_logged_in'])) {
    header("Location: ./index.php");
    exit();
  }

  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['profile_pic'])) {
      header("Location: ./profile_picture.php");
      exit();
    }
  }

  $query = $conn->prepare("SELECT UserID, username, pfp FROM `Users` WHERE `Users`.`UserID` = ?");
  $query->bind_param("i", $_SESSION['UserID']);
  $query->execute();
  $result = $query->get_result();
  $user = $result->fetch_all(MYSQLI_ASSOC)[0];

  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update'])){
      header('Location: ./update_profile.php');
      exit();
    }
  }
?>
<!DOCTYPE html>
<html>
  <head>
    <title>LeGic - Profile</title>
  </head>
  <body> 
    <div class="container text-center">
      <div class="row">
        <div class="col-12">
          <h1 class="display-6" style="margin-top: 60px; margin-bottom: 40px;">Customize Profile</h1>
        </div>
      </div>
      <div class="row">
        <div class="col-6"> 
        <img src="./imgs/<?= htmlspecialchars($user['pfp']) ?>" id="profilePic_Preview" style="margin-bottom: 30px; max-width: 200px; aspect-ratio: 1 / 1" class="border border-white border-3 rounded-circle" alt="Current profile picture"><br>
          <div class="mb-3">
            <form method="POST">
              <input type="submit" name="profile_pic" value="profile_pic">
            </form>
          </div>
        </div>
        <div class="col-6"> 
          <form method="POST">
            <input class="form-control" style="height: 50px" type="text" id="profile_usernameInput" name="profile_usernameInput" value="<?= htmlspecialchars($user['username']) ?>" disabled readonly>
            <label for="profile_usernameInput">Username</label><br><br><br> 
            <input class="form-control" style="height: 50px" type="text" id="profile_passwordInput" name="profile_passwordInput" disabled readonly>
            <label for="profile_passwordInput">Password</label><br>
            <input type="submit" id="submit" name="update" value="Update Profile" class="btn btn-primary btn-lg" style="margin-top: 100px">
          </form>
        </div>
      </div>
    </div>
  </body>
</html>
