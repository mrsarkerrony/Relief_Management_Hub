
<?php
include "db.php";

// Create Table
$sql = "CREATE TABLE IF NOT EXISTS delivery_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    task_id VARCHAR(20) NOT NULL,
    assignment VARCHAR(100) NOT NULL,
    location VARCHAR(100) NOT NULL,
    delivery_date VARCHAR(30) NOT NULL,
    status VARCHAR(50) NOT NULL
)";

if (mysqli_query($conn, $sql)) {
    echo "Delivery History Table Created Successfully!<br>";
} else {
    die("Error: " . mysqli_error($conn));
}

// Insert Sample Data
$check = mysqli_query($conn, "SELECT COUNT(*) AS total FROM delivery_history");
$row = mysqli_fetch_assoc($check);

if ($row['total'] == 0) {

    $insert = "INSERT INTO delivery_history
    (task_id, assignment, location, delivery_date, status)
    VALUES
    ('RH084', 'Food Package Delivery', 'Dhaka', '12 Oct 2026', 'Completed'),
    ('RH076', 'Water Distribution', 'Sylhet', '05 Oct 2026', 'Completed'),
    ('RH069', 'Emergency Supply Delivery', 'Feni', '28 Sep 2026', 'In Progress')";

    if (mysqli_query($conn, $insert)) {
        echo "Sample Data Inserted Successfully!";
    } else {
        echo "Insert Error: " . mysqli_error($conn);
    }

} else {
    echo "Sample Data Already Exists!";
}

mysqli_close($conn);
?>
