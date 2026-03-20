<?php
include 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Collect and sanitize inputs
  $email     = trim($_POST['email'] ?? '');
  $firstName = trim($_POST['firstName'] ?? '');
  $lastName  = trim($_POST['lastName'] ?? '');
  $contact   = trim($_POST['contact'] ?? '');
  $password  = isset($_POST['password']) ? trim($_POST['password']) : '';

  // Basic server-side validations
  $errors = [];
  // Names: 4-20 alphabetic characters
  if (!preg_match('/^[A-Za-z]{4,20}$/', $firstName)) {
    $errors[] = 'First name must be 4-20 alphabetic characters.';
  }
  if (!preg_match('/^[A-Za-z]{4,20}$/', $lastName)) {
    $errors[] = 'Last name must be 4-20 alphabetic characters.';
  }
  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid email address.';
  }
  if (!preg_match('/^\d{10}$/', $contact)) {
    $errors[] = 'Contact number must be exactly 10 digits.';
  }
  if ($password !== '' && !preg_match('/^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{8,}$/', $password)) {
    $errors[] = 'Password must be at least 8 characters and contain both letters and numbers.';
  }

  if (!empty($errors)) {
    $msg = implode(' ', $errors);
    echo '<script>alert("' . addslashes($msg) . '"); window.location.href="users.php";</script>';
    exit();
  }

  if ($password !== '') {
    $sql = "UPDATE users SET firstName=?, lastName=?, contact=?, password=? WHERE email=?";
    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
      echo '<script>alert("Failed to prepare statement."); window.location.href="users.php";</script>';
      exit();
    }
    $stmt->bind_param('sssss', $firstName, $lastName, $contact, $password, $email);
  } else {
    $sql = "UPDATE users SET firstName=?, lastName=?, contact=? WHERE email=?";
    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
      echo '<script>alert("Failed to prepare statement."); window.location.href="users.php";</script>';
      exit();
    }
    $stmt->bind_param('ssss', $firstName, $lastName, $contact, $email);
  }

  if ($stmt->execute()) {
    $stmt->close();
    $conn->close();
    header('Location: users.php');
    exit();
  } else {
    $error = $stmt->error;
    $stmt->close();
    $conn->close();
    echo '<script>alert("Error updating user: ' . addslashes($error) . '"); window.location.href="users.php";</script>';
    exit();
  }
}
?>
