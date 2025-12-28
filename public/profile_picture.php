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

  $query = $conn->prepare('SELECT pfp FROM Users WHERE UserID = ?');
  $query->bind_param('i', $_SESSION['UserID']);
  $query->execute();
  $query->store_result();
  $query->bind_result($pfp);
  $query->fetch();

  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_FILES['image_upload'])) {
      $error = 'No file';
    }

    $upload_dir = './imgs/';

    if (!is_dir($upload_dir)) {
      mkdir($upload_dir, 0755, true);
    }

    $file = $_FILES['image_upload'];

    if ($file['error'] === UPLOAD_ERR_OK) {
      if ($file['size'] < 1024 * 1024 * 5) {
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $random_name = bin2hex(random_bytes(8));
        $name = $random_name . '.' . strtolower($extension);
        $new_path = './imgs/' . $name;

        if (move_uploaded_file($file['tmp_name'], $new_path)) {
          $update = $conn->prepare('UPDATE Users SET pfp = ? WHERE UserID = ?');
          $update->bind_param('si', $name, $_SESSION['UserID']);

          if ($update->execute()) {
            $_SESSION['pfp'] = $name;

            if (file_exists($upload_dir . $pfp)) {
              echo "EXISTS";
              if (!unlink($upload_dir . $pfp)) {
                $error = 'Failed to unlink old file';
              }
            }

            header('Location: ./user_profile.php');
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
?>
<!DOCTYPE html>
<html>
  <head>
    <title>LeGic - Profile</title>
  </head>
  <body> 
    <h1>Upload profile picture</h1>
    <form method="POST" enctype="multipart/form-data">
      <input type="file" id="image_upload" name="image_upload" accept="image/png image/jpeg">
      <input type="submit" name="upload" value="Upload">
    </form>
    <?php if (isset($error)): ?><p><?= $error ?></p><?php endif; ?>
  </body>
</html>
