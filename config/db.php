<?php
  $host = 'localhost';
  $user = 'root';
  $pass = '';
  $dbname = 'event_booking';

  $conn = new mysqli($host, $user, $pass, $dbname);

  if ($conn->connect_error) {
    die("" . $conn->connect_error);
  }
?>
