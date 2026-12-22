<?php

$host = "localhost";
$user = "root";
$password = "";
$dbName = "relief_regi_db";

// Database Connection
$conn = mysqli_connect("localhost", "root", "", "relief_regi_db");

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get Form Data
    $username = trim($_POST["username"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirmPassword"] ?? "";
    $location = trim($_POST["location"] ?? "");

    // Validations
    if (empty($username)) {
        die("Username is required");
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Invalid Email");
    }
    if (!preg_match("/^01[3-9][0-9]{8}$/", $phone)) {
        die("Invalid Phone Number"); 
    }
    if (strlen($password) < 8) {
        die("Password must be at least 8 characters");
    }
    if ($password !== $confirmPassword) {
        die("Password does not match");
    }
    if (empty($location)) {
        die("Location is required");
    }
    if (!isset($_POST["terms"])) {
        die("Please agree to Terms");
    }

    // Check if email or phone already exists
    $checkStmt = $conn->prepare("SELECT email FROM registration WHERE email = ? ");
    $checkStmt->bind_param("s", $email);
    $checkStmt->execute();
    $checkStmt->store_result();

    if ($checkStmt->num_rows > 0) {
        $checkStmt->close();
        die("This Email  is already registered!");
    }
    $checkStmt->close();

    // Password Hash
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Insert Data safely using Prepared Statement
    $stmt = $conn->prepare("INSERT INTO registration (name, email, phone, password, location) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $username, $email, $phone, $hashedPassword, $location);

    if ($stmt->execute()) {
        echo "<script>
            alert('Registration Successful!');
            window.location.href='login.html';
        </script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

// Close Connection
mysqli_close($conn);

?>
