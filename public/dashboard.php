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

  unset($_SESSION['btn']);

  $query = $conn->prepare("SELECT * FROM `Events` where creator_id = " . $_SESSION['UserID']);
  $query->execute();
  $result = $query->get_result();
  $events = $result->fetch_all(MYSQLI_ASSOC);

  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    for ($i = 1; $i <= $events[count($events) - 1]['EventID'] + 1; $i++) {
      if (isset($_POST['button-' . $i])) {
        $_SESSION['btn'] = $i;
      }
    }

    if (isset($_SESSION['btn'])) {
      header("Location: ./event_info.php");
      exit();
    }
  }
?>
<!DOCTYPE html>
<html>
  <head>
      <title>LeGic - Dashboard</title>
  </head>
      <body> 
          <div class="container text-center">
              <div class="row">
                  <div class="col-12 text-center" style="margin-bottom: 40px; margin-top: 50px">
                      <h1 class="display-6">Dashboard</h1>
                  </div>
              </div>
              <div class="row g-5">
                  <div class="col-6" style="height: 400px">
                      <div class="card card-tall h-100 w-100 d-inline-block">
                          <div class="card-body">
                              <h5 class="h5 card-title">Your Events</h5>
                              <div class="container text-end">
                                  <div class="row">
                                      <div class="col-12">
                                          <a href="create_event.php">
                                              <button class="btn btn-primary" style="margin-bottom: 15px">Create Event</button> 
                                          </a>
                                      </div>
                                  </div>
                              </div>
                              <div class="container text-center overflow-scroll" style="max-height: 260px; overflow-y: auto">
                                  <?php foreach ($events as $event): ?>
                                      <form method="POST" class="row mb-1">
                                          <div class="col-12">
                                              <button class="btn btn-warning btn-lg btn-block w-100" name="button-<?= $event['EventID'] ?>"><?= htmlspecialchars($event['name']) ?></button>
                                          </div>
                                      </form>
                                  <?php endforeach; ?>
                              </div>
                          </div>
                      </div>
                  </div>   
                  <div class="col-6" style="height: 400px">
                      <div class="card card-tall h-100 w-100 d-inline-block">
                          <div class="card-body">
                              <h5 class="h5 card-title">Profile</h5>
                              <div class="container">
                                  <div class="row">
                                      <div class="col-12 mt-2">
                                          <img src="./imgs/<?= htmlspecialchars($_SESSION['pfp']) ?>" alt="Profile Picture" class="rounded-circle" style="height: 220px; width: 220px">
                                          <!-- add image uploading support -->
                                          <h4 class="h4" style="margin-top: 12px;"><?= htmlspecialchars($_SESSION['username']) ?></h4>
                                          <a href="user_profile.php">
                                              <button class="btn btn-primary btn-lg" style="margin-top: 5px">Customize</button>
                                          </a>
                                          <?php if ($_SESSION['role'] === 'Admin'): ?>
                                              <a href="./banned_users.php">
                                                  <div class="btn btn-primary btn-lg" style="margin-top: 5px">Banned Users</div>
                                              </a>
                                          <?php endif; ?>
                                      </div>
                                  </div>
                              </div>
                          </div>
                      </div>
                  </div>  
              </div>
          </div>
      </body>
</html>
