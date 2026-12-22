
<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "relief_regi_db");

if (!$conn) {
    die("Connection Failed");
}

$username = trim($_POST["username"]);
$email = trim($_POST["email"]);

$stmt = $conn->prepare(
    "SELECT email FROM registrationtable WHERE name = ? AND email = ?"
);

$stmt->bind_param("ss", $username, $email);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 1) {

    $_SESSION["reset_email"] = $email;

    header("Location: resetPassword.html");
    exit();

} else {

    echo "<script>
        alert('Username or Email is incorrect!');
        window.location.href='forgetPassword.html';
    </script>";
}

$stmt->close();
$conn->close();
?>
