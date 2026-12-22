<?php
require_once 'db.php'; 

$sql = "SELECT donor_name, amount, payment_method, donated_at FROM donations ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donation History</title>
    <link rel="stylesheet" href="donation.css">
</head>
<body>
    <main>
        <h2>Donation History</h2>

        <div class="card">
            <div id="donationRecords">
                <?php if ($result && mysqli_num_rows($result) > 0): ?>
                    <table border="1" cellpadding="10" cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th>Donator Name</th>
                                <th>Amount</th>
                                <th>Payment Method</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['donor_name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['amount']); ?></td>
                                    <td><?php echo htmlspecialchars($row['payment_method']); ?></td>
                                    <td><?php echo htmlspecialchars($row['donated_at']); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p>No donation records found.</p>
                <?php endif; ?>
            </div>
        </div>

        <br><br>

        <button onclick="location.href='donationHome.html'">
            Back to Homepage
        </button>
    </main>
</body>
</html>
<?php
mysqli_close($conn);
?>
