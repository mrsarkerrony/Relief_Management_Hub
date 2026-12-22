<?php
require_once 'db.php'; 
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $donor_name = trim($_POST["name"] ?? "");
    $amount = $_POST["amount"] ?? "";
    $payment_method = trim($_POST["payment"] ?? "");

    if (empty($donor_name)) {
        $message = "Donator name is required";
    } elseif (!is_numeric($amount) || $amount < 1) {
        $message = "Invalid donation amount";
    } elseif (!in_array($payment_method, ["bKash", "Nagad", "Card"])) {
        $message = "Invalid payment method";
    } else {
        $stmt = $conn->prepare("INSERT INTO donations (donor_name, amount, payment_method) VALUES (?, ?, ?)");
        $amount_val = (float) $amount;
        $stmt->bind_param("sds", $donor_name, $amount_val, $payment_method);

        if ($stmt->execute()) {
            echo "<script>
                alert('Donation Successful! Thank you for your support.');
                window.location.href='donationHistory.php';
            </script>";
            $stmt->close();
            mysqli_close($conn);
            exit();
        } else {
            $message = "Error: " . $stmt->error;
        }

        $stmt->close();
    }
}

mysqli_close($conn);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Online Donation</title>
    <link rel="stylesheet" href="donation.css">
</head>
<body>
    <main>
        <h2>Make a Donation</h2>
        <br><br>
        <div class="container">
            <div class="card">
                <?php if (!empty($message)): ?>
                    <p style="color: red;"><?php echo htmlspecialchars($message); ?></p>
                <?php endif; ?>

                <form id="donationForm" action="" method="POST">
                    <label>Donator Name:</label>
                    <br><br>
                    <input type="text" id="name" name="name" required>
                    <br><br>

                    <label>Donation Amount:</label>
                    <br><br>
                    <input type="number" id="amount" name="amount" min="1" required>
                    <br><br>

                    <label>Payment Method:</label>
                    <br><br>
                    <select id="payment" name="payment" required>
                        <option value="">Select Payment Method</option>
                        <option value="bKash">bKash</option>
                        <option value="Nagad">Nagad</option>
                        <option value="Card">Card</option>
                    </select>
                    <br><br>

                    <button type="submit">Donate Now</button>
                </form>
            </div>

            <br><br>
            <button onclick="location.href='donationHome.html'">
                Back to Homepage
            </button>
        </div>
    </main>
</body>
</html>
