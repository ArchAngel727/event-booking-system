<?php
  require 'nav_bar.php';
  include("../config/db.php");

  function goto_index() {
    header("Location: ./index.php");
    exit();
  }

  if (session_status() == PHP_SESSION_NONE) {
    session_start();
  }

  if (empty($_SESSION['is_logged_in'])) {
    goto_index();
  }

  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['logout'])) {
      session_unset();
      session_destroy();
      goto_index();
    }
  }

  $query = $conn->prepare("SELECT * FROM `Events`");
  $query->execute();
  $result = $query->get_result();
  $events = $result->fetch_all(MYSQLI_ASSOC);

  $ban_querry = $conn->prepare("SELECT UserID FROM BannedUsers");
  $ban_querry->execute();
  $banned_users_array = $ban_querry->get_result()->fetch_all(MYSQLI_ASSOC);

  if (count($banned_users_array) > 0) {
    $banned_users = $banned_users_array[0];
  } else {
    $banned_users = [];
  }

  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    for ($i = 1; $i <= end($events)['EventID']; $i++) {
      if (isset($_POST['button-' . $i])) {
        $_SESSION['btn'] = $i;
      }
    }

    if (isset($_SESSION['btn'])) {
      header("Location: ./event_info.php");
    }
  }
?>
<html>
  <head>
      <title>LeGic - Home</title>
  </head>
  <body> 
      <div class="container">
          <div class="row">
              <div class="col-12 text-center" style="margin-bottom: 40px; margin-top: 50px">
                  <h1 class="display-6">Explore</h1>
              </div> 
              <div class="row">
                  <div class="col-4" style="padding-top: 15px">
                      <?php foreach ($events as $event): ?>
                          <?php if (!in_array($event['creator_id'], $banned_users)): ?>
                              <form method="POST">
                                  <div class="card">
                                      <button class="btn" name="button-<?= htmlspecialchars($event['EventID'])?>">
                                          <div class="card-body">
                                              <?php if (isset($event['image'])): ?>
                                                  <img class="card-img-top" src="./event_imgs/<?= htmlspecialchars($event['image']) ?>" alt="Event preview image" style="margin-bottom: 12px; max-width: 200px; max-height: 200px">
                                              <?php endif; ?>
                                              <h5 class="h5 card-title"><?= htmlspecialchars($event['name']) ?></h5>
                                              <p class="card-text"><?= htmlspecialchars($event['short_description']) ?></p>
                                           </div>
                                      </button>
                                  </div>
                            </form>
                          <?php endif; ?>
                      <?php endforeach; ?>
                  </div>
              <div>
          </div>
      </div>
    </body>
</html>
