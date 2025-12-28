<?php
  include("../config/db.php");

  if (session_status() == PHP_SESSION_NONE) {
    session_start();
  }

  unset($_SESSION['is_logged_in']);
  unset($_SESSION['id']);
  unset($_SESSION['username']);
  unset($_SESSION['password']);
  unset($_SESSION['pfp']);
  unset($_SESSION['role']);

  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['register'])) {
      header("Location: ./register.php");
      exit();
    }

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $query = $conn->prepare("SELECT * from Users where username = ?");
    $query->bind_param("s", $username);
    $query->execute();
    $query->store_result();

    if ($query->num_rows > 0) {
      $hashed_password = "";
      $query->bind_result($id, $username, $hashed_password, $pfp, $role);
      $query->fetch();

      $ban_check_querry = $conn->prepare("SELECT UserID FROM BannedUsers WHERE UserID = ?");
      $ban_check_querry->bind_param('i', $id);

      if ($ban_check_querry->execute()) {
        $ban_check_querry->store_result();

        if ($ban_check_querry->num_rows > 0) {
          $error = 'Banned';
        }
      } else {
        $error = 'Database error';
      }

      if ($error !== 'Banned' && password_verify($password, $hashed_password)) {
        $_SESSION['UserID'] = $id;
        $_SESSION['username'] = $username;
        $_SESSION['pfp'] = $pfp;
        $_SESSION['role'] = $role;

        $_SESSION['is_logged_in'] = true;
        header("Location: ./dashboard.php");
        $query->close();
        exit();
      }
    }

    $query->close();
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
            <h1 class="display-6">Login</h1>
            <small>Please input your data in the fields below.</small>
            <form action="login.php" method="POST">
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
                    <input class="btn btn-dark" type="submit" name="login" value="Login">
                    <br><br>
                    <input class="btn btn-dark" type="submit" name="register" value="Register">
                </fieldset>
            </form>
        </div> 
        <?php if (isset($error)): ?><p><?= $error ?></p><?php endif; ?>
    </body>
</html>
