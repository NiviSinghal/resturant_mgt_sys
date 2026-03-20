<?php
include 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Collect and sanitize inputs
  $email     = trim($_POST['email'] ?? '');
  $firstName = trim($_POST['firstName'] ?? '');
  $lastName  = trim($_POST['lastName'] ?? '');
  $contact   = trim($_POST['contact'] ?? '');
  $role      = trim($_POST['role'] ?? '');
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
  if (!in_array($role, ['superadmin', 'admin', 'delivery boy', 'waiter'], true)) {
    $errors[] = 'Invalid role selected.';
  }
  if ($password !== '' && strlen($password) < 6) {
    $errors[] = 'Password must be at least 6 characters.';
  }

  if (!empty($errors)) {
    $msg = implode(' ', $errors);
    echo '<script>alert("' . addslashes($msg) . '"); window.location.href="staffs.php";</script>';
    exit();
  }

  if ($password !== '') {
    $sql = "UPDATE staff SET firstName=?, lastName=?, contact=?, role=?, password=? WHERE email=?";
    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
      echo '<script>alert("Failed to prepare statement."); window.location.href="staffs.php";</script>';
      exit();
    }
    $stmt->bind_param('ssssss', $firstName, $lastName, $contact, $role, $password, $email);
  } else {
    $sql = "UPDATE staff SET firstName=?, lastName=?, contact=?, role=? WHERE email=?";
    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
      echo '<script>alert("Failed to prepare statement."); window.location.href="staffs.php";</script>';
      exit();
    }
    $stmt->bind_param('sssss', $firstName, $lastName, $contact, $role, $email);
  }

  if ($stmt->execute()) {
    $stmt->close();
    $conn->close();
    header('Location: staffs.php');
    exit();
  } else {
    $error = $stmt->error;
    $stmt->close();
    $conn->close();
    echo '<script>alert("Error updating staff: ' . addslashes($error) . '"); window.location.href="staffs.php";</script>';
    exit();
  }
}
?>
