<?php
// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "restaurant";

// Enable error reporting (optional, for debugging)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Establishing connection to the database
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handling form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collecting form data with trimming
    $email     = trim($_POST['email'] ?? '');
    $firstName = trim($_POST['firstName'] ?? '');
    $lastName  = trim($_POST['lastName'] ?? '');
    $contact   = trim($_POST['contact'] ?? '');
    $role      = trim($_POST['role'] ?? '');
    $password  = trim($_POST['password'] ?? '');

    // Basic server-side validation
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
    if (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters.';
    }

    if (!empty($errors)) {
        $msg = implode(' ', $errors);
        echo '<script>alert("' . addslashes($msg) . '"); window.location.href="staffs.php";</script>';
        exit();
    }

    // Prepare SQL statement to insert data into staff table
    $sql = "INSERT INTO staff (email, firstName, lastName, contact, role, password) 
            VALUES (?, ?, ?, ?, ?, ?)";

    // Prepare and bind parameters
    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        die("Prepare failed: " . $conn->error);
    }
    $stmt->bind_param("ssssss", $email, $firstName, $lastName, $contact, $role, $password);

    // Execute the statement
    if ($stmt->execute()) {
        echo '<script>alert("Staff Added successfully!"); window.location.href="staffs.php";</script>';
    } else {
        // Handle duplicate email gracefully (unique on staff.email)
        if (strpos($conn->error, 'Duplicate entry') !== false) {
            echo '<script>alert("Email already exists."); window.location.href="staffs.php";</script>';
        } else {
            echo "Error: " . $stmt->error;
        }
    }

    // Close statement
    $stmt->close();
}

// Close connection
$conn->close();
?>