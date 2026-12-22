
<?php
include "db.php";

$sql = "SELECT * FROM delivery_history";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Delivery History</title>
    <link rel="stylesheet" href="volunteerHome.css">
</head>

<body>

    <h1>My Delivery History</h1>

    <p id="menu">
        <a href="volunteerHome.html">Home</a>
        <a href="available-assignments.html">Available Tasks</a>
        <a href="delivery-history.php">Delivery History</a>
        <a href="update-status.html">Update Status</a>
    </p>

    <p id="intro">
        Here volunteers can see their previous relief delivery activities.
    </p>

    <table>
        <tr>
            <th>Task ID</th>
            <th>Assignment</th>
            <th>Location</th>
            <th>Date</th>
            <th>Status</th>
        </tr>

        <?php
        if ($result && mysqli_num_rows($result) > 0) {

            while ($row = mysqli_fetch_assoc($result)) {
        ?>

        <tr>
            <td><?php echo htmlspecialchars($row['task_id']); ?></td>
            <td><?php echo htmlspecialchars($row['assignment']); ?></td>
            <td><?php echo htmlspecialchars($row['location']); ?></td>
            <td><?php echo htmlspecialchars($row['delivery_date']); ?></td>
            <td><?php echo htmlspecialchars($row['status']); ?></td>
        </tr>

        <?php
            }

        } else {
            echo "<tr><td colspan='5'>No Delivery History Found</td></tr>";
        }
        ?>
    </table>

    <p id="note">
        The records above are delivery history from the database.
    </p>

    <p><a href="volunteerHome.html">Back to Home</a></p>

    <p id="footer">Relief Management Hub | Volunteer Section</p>

</body>
</html>

<?php
mysqli_close($conn);
?>
