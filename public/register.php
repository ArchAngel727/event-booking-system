<?php
  include("../config/db.php");

  if (session_status() == PHP_SESSION_NONE) {
    session_start();
  }

  if (isset($_SESSION['is_logged_in']) && $_SESSION['is_logged_in'] == true) {
    session_unset();
    session_destroy();
    session_start();
  }

  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['login'])) {
      header("Location: ./login.php");
      exit();
    }

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
      $_SESSION['flash_error'] = "Please fill in all the fileds";
    } else {
      $check = $conn->prepare("SELECT UserID FROM Users where username = ?");
      $check->bind_param("s", $username);
      $check->execute();
      $check->store_result();

      if ($check->num_rows > 0) {
        $_SESSION['flash_error'] = "Username taken";
      } else {
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $insert = $conn->prepare("INSERT INTO Users (username, password) VALUES (?, ?)");
        $insert->bind_param("ss", $username, $hashed);

        if ($insert->execute()) {
          $_SESSION['flash_success'] = "Registration successful";

          header("Location: ./login.php");
          exit();
        } else {
          $_SESSION['flash_error'] = "Database error";
        }
      }

      $check->close();
    }

    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
  }

  if (isset($_SESSION['flash_error'])) {
    echo "<p>" . $_SESSION['flash_error'] . "</p>";
    unset($_SESSION['flash_error']);
  }

  if (isset($_SESSION['flash_success'])) {
    echo "<p>" . $_SESSION['flash_success'] . "</p>";
    unset($_SESSION['flash_success']);
  }
?>
<!DOCTYPE html>
<html>
    <head>
        <title>LeGic - Login</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
        <meta charset="url-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
    </head>
    <body>
        <br><br><br><br>
        <div class="text-center">
            <h1 class="display-6">Register</h1>
            <small>Please input your data in the fields below.</small>
            <form method="POST">
                <fieldset>
                    <br>
                    <label for="login_username">Username</label>
                    <br>
                    <input type="text" id="login_username" name="username">
                    <br><br>
                    <label for="login_password">Password</label>
                    <br>
                    <input type="password" id="login_password" name="password">
                    <br><br>
                    <input class="btn btn-dark" type="submit" name="register" value="Register">
                    <br><br>
                    <input class="btn btn-dark" type="submit" name="login" value="Login">
                </fieldset>
            </form>
        </div> 
    </body>
</html>
