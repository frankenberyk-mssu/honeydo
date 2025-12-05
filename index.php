<?php
session_start();

$errors = array(
    'login'    => isset($_SESSION['login_error'])    ? $_SESSION['login_error']    : '',
    'register' => isset($_SESSION['register_error']) ? $_SESSION['register_error'] : ''
);

$activeForm = isset($_SESSION['active_form']) ? $_SESSION['active_form'] : 'login';

session_unset();

function showError($error) {
    
    return !empty($error) ? "<p class='error-message'>" . htmlspecialchars($error) . "</p>" : '';
}

function isActiveForm($formName, $activeForm) {
    return $formName === $activeForm ? 'active' : '';
}
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="style.css" />
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/main.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>

    <title>HoneyDo</title>
  </head>
  <body>
    <main class="container">
      <header>
        <h1 class="title" id="title">HoneyDo</h1>
        <div class="auth-buttons">
          <button id="logout-btn" style="display: none;">Logout</button>
        </div>
      </header>

      <!-- Login section -->
      <div id="login-section">
        <form action= "login_register.php" id="login-form" method = "post"> 
        <h2> Login</h2>
        <?php echo showError($errors['login']); ?>
          <p>Email</p>
          <input type="email" id="email" name="email" placeholder="Enter your email" required />
          <p>Password</p>
          <input type="password" id="password" name="password" placeholder="Enter your password" required />
          <br />
          <button type="submit" name="login" value="1">Login</button>
        </form>
        <p class="create-account">
          Don’t have an account? <a href="create-account.php">Create one here</a>
        </p>
      </div>

      <!-- Task section -->
      <div id="task-section" style="display: none;">
        <h3 class="headers" id="add-tasks">Add your tasks!</h3>
        <h3>Task Calendar</h3>
        <div id="calendar" style="max-width:900px; margin:20px auto;"></div>

        <form id="task-form">
          <input type="text" id="task-input" placeholder="Enter a task" />
          <input type="date" id="task-due-date" />
          <select id="categorySelect">
            <option value="Work">Work</option>
            <option value="Home">Home</option>
            <option value="School">School</option>
            <option value="Errands">Errands</option>
          </select>
          <button type="submit">Add</button>
        </form>

        <div class="categories">
          <div class="category" id="Work">
            <h2>Work</h2>
            <ul class="task-list"></ul>
          </div>
          <div class="category" id="Home">
            <h2>Home</h2>
            <ul class="task-list"></ul>
          </div>
          <div class="category" id="School">
            <h2>School</h2>
            <ul class="task-list"></ul>
          </div>
          <div class="category" id="Errands">
            <h2>Errands</h2>
            <ul class="task-list"></ul>
          </div>
        </div>
      </div>

      <!-- Edit modal -->
      <div id="edit-modal" class="modal" style="display: none;">
        <div class="modal-content">
          <h3>Edit Task</h3>
          <input type="text" id="edit-task-text" placeholder="Task text" />
          <select id="edit-task-category">
            <option value="Work">Work</option>
            <option value="Home">Home</option>
            <option value="School">School</option>
            <option value="Errands">Errands</option>
          </select>
          <div class="modal-buttons">
            <button id="edit-save-btn">Save</button>
            <button id="edit-cancel-btn">Cancel</button>
          </div>
        </div>
      </div>

    </main>

    <script src="app.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
  </body>
</html>
