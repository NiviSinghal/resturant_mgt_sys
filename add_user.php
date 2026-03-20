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
    $password  = trim($_POST['password'] ?? '');

    // Basic server-side validation mirroring client rules
    $errors = [];
    // Names: 4-20 alphabetic characters
    if (!preg_match('/^[A-Za-z]{4,20}$/', $firstName)) {
        $errors[] = 'First name must be 4-20 alphabetic characters.';
    }
    if (!preg_match('/^[A-Za-z]{4,20}$/', $lastName)) {
        $errors[] = 'Last name must be 4-20 alphabetic characters.';
    }
    if (!preg_match('/^[a-zA-Z0-9._%+-]+@gmail\.com$/', $email)) {
        $errors[] = 'Please enter a valid Gmail address (example@gmail.com).';
    }
    if (!preg_match('/^\d{10}$/', $contact)) {
        $errors[] = 'Contact number must be exactly 10 digits.';
    }
    if (!preg_match('/^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{8,}$/', $password)) {
        $errors[] = 'Password must be at least 8 characters and contain both letters and numbers.';
    }

    if (!empty($errors)) {
        $msg = implode(' ', $errors);
        echo '<script>alert("' . addslashes($msg) . '"); window.location.href="users.php";</script>';
        exit();
    }

    // Prepare SQL statement to insert data into users table
    $sql = "INSERT INTO users (email, firstName, lastName, contact, password) 
            VALUES (?, ?, ?, ?, ?)";

    // Prepare and bind parameters
    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        die("Prepare failed: " . $conn->error);
    }
    $stmt->bind_param("sssss", $email, $firstName, $lastName, $contact, $password);

    // Execute the statement
    if ($stmt->execute()) {
        echo '<script>alert("User Added successfully!"); window.location.href="users.php";</script>';
    } else {
        // Handle duplicate email gracefully
        if (strpos($conn->error, 'Duplicate entry') !== false) {
            echo '<script>alert("Email already exists."); window.location.href="users.php";</script>';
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