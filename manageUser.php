
<?php

// Database Connection
$conn = mysqli_connect("localhost", "root", "", "relief_regi_db");

if (!$conn) {
    die("Database Connection Failed");
}

// Get users from registration table
$result = mysqli_query($conn, "SELECT name, email, phone, location FROM registration");

// Convert data into JSON
$users = [];

while ($row = mysqli_fetch_assoc($result)) {
    $users[] = $row;
}

$jsonData = json_encode($users);
$data = json_decode($jsonData, true);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - Relief Hub</title>

    <link rel="stylesheet" href="manageUser.css?v=1.1">
</head>
<body>

    <div class="header">
        <h1>Relief Hub - Manage Users</h1>
        <a href="adminHome.php">Back to Dashboard</a>
    </div>

    <div class="container">

        <h2>Registered Users</h2>

        <p>Total users: <?php echo count($data); ?></p>

        <div class="table-wrap">

            <table>
                <thead>
                    <tr>
                        <th>Serial</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Location</th>
                    </tr>
                </thead>

                <tbody>

                    <?php
                    $serial = 1;

                    foreach ($data as $user) {
                    ?>

                    <tr>
                        <td><?php echo $serial++; ?></td>

                        <td>
                            <?php echo htmlspecialchars($user["name"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($user["email"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($user["phone"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($user["location"]); ?>
                        </td>
                    </tr>

                    <?php } ?>

                    <?php if (count($data) == 0) { ?>
                    <tr>
                        <td colspan="5">No users found.</td>
                    </tr>
                    <?php } ?>

                </tbody>
            </table>

        </div>
    </div>

</body>
</html>

<?php
mysqli_close($conn);
?>
