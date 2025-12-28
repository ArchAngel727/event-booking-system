<?php
  if (session_status() == PHP_SESSION_NONE) {
    session_start();
  }

  if (isset($_SESSION['is_logged_in']) && $_SESSION['is_logged_in']) {
    header("Location: ./dashboard.php");
  } else {
    header("Location: ./login.php");
  }
?>
