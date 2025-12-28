<?php
  include("../config/db.php");
  require 'nav_bar.php';

  if (session_status() == PHP_SESSION_NONE) {
    session_start();
  }

  if (empty($_SESSION['is_logged_in'])) {
    header("Location: ./index.php");
    exit();
  }

  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($_SESSION['UserID'])) {
      die("userid is empty");
      exit();
    }

    $file = $_FILES['image_upload'];

    $creator_id = $_SESSION['UserID'];
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $event_date = $_POST['date'];
    $short_description = trim($_POST['short_description']);

    if (empty($name) || empty($description) || empty($short_description)) {
      $error = "Please fill all required fields";
      header("Location: " . $_SERVER['PHP_SELF']);
      exit();
    }

    if ($event_date <= date("Y-m-d")) {
      $error = "Event date must be in the future";
      header("Location: " . $_SERVER['PHP_SELF']);
      exit();
    }

    $upload_dir = './event_imgs/';

    if (!is_dir($upload_dir)) {
      mkdir($upload_dir, 0755, true);
    }

    $statement = $conn->prepare("INSERT INTO `Events` (name, description, creator_id, short_description, event_date, image)
      VALUES (?, ?, ?, ?, ?, ?)");

    if ($file['error'] === UPLOAD_ERR_OK) {
      if ($file['size'] < 1024 * 1024 * 5) {
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $random_name = bin2hex(random_bytes(8));
        $file_name = $random_name . '.' . strtolower($extension);
        $new_path = $upload_dir . $file_name;

        if (move_uploaded_file($file['tmp_name'], $new_path)) {
          $statement->bind_param("ssisss", $name, $description, $creator_id, $short_description, $event_date, $file_name);

          if ($statement->execute()) {
            header("Location: ./dashboard.php");
            exit();
          } else {
            $error = 'Database error';
          }
        } else {
          $error = 'Failed to move file';
        }
      } else {
        $error = 'File too big (5mb)';
      }
    } else {
      $error = 'File upload error';
    }
  }

  if (isset($error)) {
    echo "<p>" . $error . "</p>";
    unset($error);
  }
?>
<!DOCTYPE html>
<html>
  <head>
      <title>LeGic - Event Creation</title>
  </head>
  <body> 
      <div class="container" style="margin-top: 27px">
          <div class="row">
              <h1 class="display-6" style="margin-bottom: 30px">Create Event</h1>
              <br>
              <div class="col-6">
                  <form method="POST" enctype="multipart/form-data">
                      <fieldset>
                          <label for="event_nameInput">Event Title</label>
                          <br>
                          <input type="text" id="event_nameInput" name="name" class="form-control input-sm">
                          <br>
                          <label for="event_shortDescInput">Short Summary</label>
                          <br> 
                          <input type="text" id="event_shortDescInput" name="short_description" class="form-control input-sm">
                          <br>
                          <label for="event_descInput">Full Description</label>
                          <br> 
                          <textarea type="text" id="event_descInput" name="description" class="form-control" rows="3"> </textarea>
                          <br>
                          <label for="event_dateInput">Event Date</label>
                          <br>
                          <input type="date" id="event_nameInput" name="date" class="form-control input-sm">
                          <br><br>
                          <label for="event_eventCoverInput">Event Cover</label>
                          <br><br>
                          <input type="file" id="image_upload" name="image_upload" accept="image/png image/jpeg">
                          <input type="submit" id="event_submitInput" name="submit" class="btn btn-primary" value="Submit">
                      </fieldset>
                  </form>
              </div>
              <div class="col-6 text-center">
                  <img src="" alt="current Event Cover" class="rounded border border-3 border-light">
                  <h6 class="h6">Event Cover (current)</h6>
              </div>
          </div>
      </div>
  </body>
</html>
