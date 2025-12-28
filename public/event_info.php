<?php
  require 'nav_bar.php';
  include('../config/db.php');

  if (session_status() == PHP_SESSION_NONE) {
    session_start();
  }

  if (empty($_SESSION['is_logged_in'])) {
    header('Location: ./index.php');
    exit();
  }
  
  $query = $conn->prepare('SELECT EventID, name, description, event_date, creator_id, image, username, `Users`.`UserID` FROM `Events` LEFT OUTER JOIN `Users` on `Users`.`UserID` = `Events`.`creator_id` where EventID = ?');
  $query->bind_param('i', $_SESSION['btn']);
  $query->execute();
  $result = $query->get_result();
  $events = $result->fetch_all(MYSQLI_ASSOC);
  $event = $events[0];

  $query = $conn->prepare('SELECT UserID, EventID FROM `EventRegistration` where `EventRegistration`.`UserID` = ?');
  $query->bind_param('i', $_SESSION['UserID']);
  $query->execute();
  $result = $query->get_result();
  $user_events = $result->fetch_all(MYSQLI_ASSOC);

  $is_registered = 0;

  if (count($user_events) != 0 && $event['creator_id'] != $_SESSION['UserID']) {
    foreach ($user_events as $user_event) {
      if ($user_event['EventID'] === $event['EventID']) {
        $is_registered = 1;
      }
    }
  }

  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['exit'])) {
      header('Location: ./dashboard.php');
      exit();
    }

    if (isset($_POST['delete'])) {
      $delete = $conn->prepare('DELETE FROM `Events` where `EventID` = ?');
      $delete->bind_param('i', $event['EventID']);
      $image_path = './event_imgs/' . $event["image"];

      if (file_exists($image_path) && is_file($image_path)) {
        if (unlink($image_path)) {
        } else {
          $error = 'File Deletion error';
        }
      }

      if ($delete->execute()) {
        header('Location: ./dashboard.php');
        exit();
      } else {
        $error = 'Deletion error';
      }
    }

    print_r($is_registered === 0);
    echo '<br>';
    print_r(isset($_POST['signup']));
    echo '<br>';
    print_r($_SESSION['UserID']);
    echo '<br>';
    print_r($event['EventID']);

    if (isset($_POST['signup']) && $is_registered === 0) {
      $query = $conn->prepare('INSERT INTO `EventRegistration` (UserID, EventID) VALUES (?, ?)');
      $query->bind_param('ii', $_SESSION['UserID'], $event['EventID']);

      if ($query->execute()) {
        header('Location: ./event_info.php');
        exit();
      } else {
        $error = 'Signup error';
      }
    }

    if (isset($_POST['signedup']) && isset($is_registered)) {
      $query = $conn->prepare('DELETE FROM `EventRegistration` where `UserID` = ? and `EventID` = ?');
      $query->bind_param('ii', $_SESSION['UserID'], $event['EventID']);

      if ($query->execute()) {
        header('Location: ./event_info.php');
        exit();
      } else {
        $error = 'Signdown error';
      }
    }

    if (isset($_POST['ban'])) {
      $query = $conn->prepare('INSERT INTO BannedUsers (UserID) VALUES (?)');
      $query->bind_param('i', $event['creator_id']);

      if ($query->execute()) {
        header('Location: ./dashboard.php');
        exit();
      } else {
        $error = 'Error banning user';
      }
    }
  }

  if (isset($error)) {
    echo '<p>' . $error . '</p>';
    unset($error);
  }
?>
<!DOCTYPE html>
<html>
    <head>
    </head>
    <body>
        <div class='container'>
            <div class='row'>
                <div class='col-12' style='margin-top: 75px; margin-bottom: 75px'>
                    <div class='card card-tall h-100 w-100 d-inline-block'>
                        <div class='card-body'>
                            <div class='row'>
                                <div class='col-6'>
                                    <?php if (isset($event['image'])): ?>
                                        <img src='./event_imgs/<?= htmlspecialchars($event["image"]) ?>' alt='event cover image' style='padding-bottom: 30px;  max-height: 400px' class='card-cover'> 
                                    <?php endif; ?>
                                </div>
                                <div class='col-6 text-end'>
                                    <form method="POST">
                                        <button class='btn-close' aria-label='Close' name='exit'></button>
                                    </form>
                                </div>
                            </div>
                            <div class='row'>
                                <div class='col-12'>
                                    <h1 class='h1 card-title' style='font-size: 50px;'><?= htmlspecialchars($event['name']) ?></h1>
                                    <p class='card-text' style='margin-bottom: 100px'><?= htmlspecialchars($event['description']) ?></p>
                                </div>
                            </div>
                            <div class='row'>
                                <div class='col-6'>
                                    <br>
                                    <small class='text-muted'>Created by: <?= htmlspecialchars($event['username'])?></small>
                                </div>
                                <div class='col-6 text-end'>
                                    <div class='flex-row'>
                                        <span style='margin-right: 15px; display: inline;'>Date: <?= htmlspecialchars($event['event_date'] ?? '') ?></span>
                                        <form method='POST' style='display: inline;'>
                                            <?php if ($is_registered === 1): ?>
                                                <button class='btn btn-danger btn-lg' style='padding-left: 50px; padding-right: 50px' name='signedup'>Signed Up</button>
                                            <?php elseif ($event['creator_id'] != $_SESSION['UserID']): ?>
                                                <button class='btn btn-primary btn-lg' style='padding-left: 50px; padding-right: 50px' name='signup'>Sign up</button>
                                            <?php endif; ?>
                                            <?php if ($_SESSION['role'] === 'Admin' || $event['creator_id'] === $_SESSION['UserID']): ?>
                                                <button class='btn btn-danger btn-lg' style='padding-left: 50px; padding-right: 50px' name='delete'>Delete</button>
                                            <?php endif; ?>
                                            <?php if ($_SESSION['role'] === 'Admin' && $_SESSION['UserID'] !== $event['creator_id']): ?>
                                                <button class='btn btn-danger btn-lg' style='padding-left: 50px; padding-right: 50px' name='ban'>Ban</button>
                                            <?php endif; ?>
                                        </form>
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
