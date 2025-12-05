<?php
session_start();


$errors = array(
    'login'    => isset($_SESSION['login_error'])    ? $_SESSION['login_error']    : '',
    'register' => isset($_SESSION['register_error']) ? $_SESSION['register_error'] : ''
);


$activeForm = isset($_SESSION['active_form']) ? $_SESSION['active_form'] : 'login';

session_unset();

function showError($error) {
    return !empty($error)
        ? "<p class='error-message'>" . htmlspecialchars($error) . "</p>"
        : '';
}

function isActiveForm($formName, $activeForm) {
    return ($formName === $activeForm) ? 'active' : '';
}
?>



<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="style.css" />
    <title>HoneyDo - Create Account</title>
  </head>
  <body>
    <main class="container">
      <header>
        <h1 class="title" id="title">HoneyDo</h1>
      </header>

      <div class= "form-box <?= isActiveForm('register', $activeForm); ?>" id="create-account-section">
        <h2>Create Account</h2>

        <form action= "login_register.php" id="create-account-form" method = "post">
          <?= showError($errors['register']); ?>
          <p>Full Name</p>
          <input type="text" id="name" name = "name" placeholder="Enter your name" required />

          <p>Email</p>
          <input type="email" id="email" name="email" placeholder="Enter your email" required />

          <p>Password</p>
          <input type="password" id="password" name="password" placeholder="Create a password" required />

          <p>Confirm Password</p>
          <input
            type="password"
            id="confirm-password"
            name="confirm_password"
            placeholder="Re-enter your password"
            required
          />

          <br />
          <button type="submit" name="submit" value="1">Create Account</button>
        </form>

        <p class="create-account">
          Already have an account?
          <a href="index.php">Back to Login</a>
        </p>
      </div>
    </main>

    
  </body>
</html>
