<?php
session_start();
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $loginInput = trim($_POST["username"] ?? $_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($loginInput === "" || $password === "") {
        echo "<script>
            alert('Please enter both username/email and password!');
            window.location.href='login.html';
        </script>";
        exit();
    }

    // Detect role column if present in registration table
    $hasRoleCol = false;
    $colCheck = mysqli_query($conn, "SHOW COLUMNS FROM registration LIKE 'role'");
    if ($colCheck && mysqli_num_rows($colCheck) > 0) {
        $hasRoleCol = true;
    }

    if ($hasRoleCol) {
        $stmt = $conn->prepare("SELECT id, name, email, password, role FROM registration WHERE name = ? OR email = ? LIMIT 1");
    } else {
        $stmt = $conn->prepare("SELECT id, name, email, password FROM registration WHERE name = ? OR email = ? LIMIT 1");
    }

    $stmt->bind_param("ss", $loginInput, $loginInput);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user["password"])) {
            $role = strtolower(trim($user["role"] ?? ""));

            // Fallback role detection if `role` column does not exist or is empty
            if ($role === "") {
                $nameLower = strtolower(trim($user["name"] ?? ""));
                if ($nameLower === "admin") {
                    $role = "admin";
                } elseif (str_contains($nameLower, "volunteer")) {
                    $role = "volunteer";
                } elseif (str_contains($nameLower, "donor") || str_contains($nameLower, "donator")) {
                    $role = "donator";
                } else {
                    $role = "victim";
                }
            }

            $_SESSION["user_id"] = (int)$user["id"];
            $_SESSION["username"] = $user["name"];
            $_SESSION["email"] = $user["email"];
            $_SESSION["role"] = $role;

            switch ($role) {
                case "admin":
                    header("Location: adminHome.php");
                    break;
                case "volunteer":
                    header("Location: volunteerHome.html");
                    break;
                case "donator":
                case "donor":
                    header("Location: donationHome.html");
                    break;
                case "victim":
                default:
                    header("Location: victim.php");
                    break;
            }
            $stmt->close();
            mysqli_close($conn);
            exit();
        } else {
            $stmt->close();
            mysqli_close($conn);
            echo "<script>
                alert('Wrong Password!');
                window.location.href='login.html';
            </script>";
            exit();
        }
    } else {
        $stmt->close();
        mysqli_close($conn);
        echo "<script>
            alert('User Not Found!');
            window.location.href='login.html';
        </script>";
        exit();
    }
}

mysqli_close($conn);
?>
