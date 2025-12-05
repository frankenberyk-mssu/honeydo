<?php
session_start();
require_once 'config.php';

function redirect_to($path) {
    header("Location: $path");
    exit();
}

//REGISTRATION HANDLER 

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
   
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    // Basic validation
    if ($name === '' || $email === '' || $password === '' || $confirm === '') {
        $_SESSION['register_error'] = 'Please fill in all fields.';
        $_SESSION['active_form'] = 'register';
        redirect_to('create-account.php');
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['register_error'] = 'Please enter a valid email address.';
        $_SESSION['active_form'] = 'register';
        redirect_to('create-account.php');
    }

    if ($password !== $confirm) {
        $_SESSION['register_error'] = 'Passwords do not match.';
        $_SESSION['active_form'] = 'register';
        redirect_to('create-account.php');
    }

    // Hash the password
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    // Check if email exists
    $checkEmail = $conn->prepare("SELECT id FROM users WHERE email = ?");
    if ($checkEmail === false) {
        $_SESSION['register_error'] = 'Database error (prepare failed).';
        $_SESSION['active_form'] = 'register';
        redirect_to('create-account.php');
    }

    $checkEmail->bind_param("s", $email);
    $checkEmail->execute();
    $checkEmail->store_result();

    if ($checkEmail->num_rows > 0) {

        $checkEmail->close();
        $_SESSION['register_error'] = 'Email is already registered!';
        $_SESSION['active_form'] = 'register';
        redirect_to('create-account.php');
    }
    $checkEmail->close();

    // Insert user
    $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    if ($stmt === false) {
        $_SESSION['register_error'] = 'Database error (prepare failed).';
        $_SESSION['active_form'] = 'register';
        redirect_to('create-account.php');
    }

    $stmt->bind_param("sss", $name, $email, $passwordHash);

    if ($stmt->execute()) {
        $stmt->close();

        $_SESSION['register_error'] = '';
        $_SESSION['login_error'] = '';
        $_SESSION['active_form'] = 'login';
        redirect_to('index.php');
    } else {
        $stmt->close();
        $_SESSION['register_error'] = 'Something went wrong creating your account.';
        $_SESSION['active_form'] = 'register';
        redirect_to('create-account.php');
    }
}


//LOGIN HANDLER 

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $_SESSION['login_error'] = 'Please enter both email and password.';
        $_SESSION['active_form'] = 'login';
        redirect_to('index.php');
    }

    // Look up user 
    $stmt = $conn->prepare("SELECT id, name, email, password FROM users WHERE email = ?");
    if ($stmt === false) {
        $_SESSION['login_error'] = 'Database error (prepare failed).';
        $_SESSION['active_form'] = 'login';
        redirect_to('index.php');
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user   = $result ? $result->fetch_assoc() : null;
    $stmt->close();

    if ($user && password_verify($password, $user['password'])) {
        // Successful
        $_SESSION['name']  = $user['name'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['login_error'] = '';
        $_SESSION['active_form'] = 'login';

        redirect_to('index.php');
    } else {
        // Failed
        $_SESSION['login_error'] = 'Invalid email or password!';
        $_SESSION['active_form'] = 'login';
        redirect_to('index.php');
    }
}

// If file was hit without a known action, just go back
redirect_to('index.php');
