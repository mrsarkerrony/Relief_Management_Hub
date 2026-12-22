
<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "relief_regi_db");

if (!$conn) {
    die("Connection Failed");
}

if (!isset($_SESSION["reset_email"])) {
    header("Location: forgetPassword.html");
    exit();
}

$password = $_POST["password"];
$confirmPassword = $_POST["confirmPassword"];

if (strlen($password) < 8) {
    die("Password must be at least 8 characters");
}

if ($password !== $confirmPassword) {
    die("Password does not match!");
}

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$email = $_SESSION["reset_email"];

$stmt = $conn->prepare(
    "UPDATE registrationtable SET password = ? WHERE email = ?"
);

$stmt->bind_param("ss", $hashedPassword, $email);

if ($stmt->execute() && $stmt->affected_rows > 0) {

    unset($_SESSION["reset_email"]);

    echo "<script>
        alert('Password Updated Successfully!');
        window.location.href='login.html';
    </script>";

} else {
    echo "Password Update Failed!";
}

$stmt->close();
$conn->close();
?>
