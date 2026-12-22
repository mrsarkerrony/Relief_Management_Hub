<?php
session_start();
require_once 'db.php';

// Status update (Approve / Reject / Pending)
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['request_id'], $_POST['status'])) {
    $id = (int)$_POST['request_id'];
    $status = $_POST['status'];

    if (in_array($status, ['Pending', 'Approved', 'Rejected'], true)) {
        $stmt = $conn->prepare("UPDATE assistance_requests SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $id);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: adminHome.php");
    exit();
}

// Counts
$totalUsers = (int)(mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM registration"))[0] ?? 0);
$totalDonations = (int)(mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM donations"))[0] ?? 0);
$pendingRequests = (int)(mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM assistance_requests WHERE status = 'Pending'"))[0] ?? 0);

// Load requests
$sql = "SELECT * FROM assistance_requests ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Relief Hub</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="adminHome.css?v=2.0">
</head>
<body>

    <aside class="sidebar">
        <div class="brand">
            <i class="fa-solid fa-hand-holding-heart"></i>
            <h2>Relief Hub</h2>
        </div>

        <nav class="nav-links">
            <a href="adminHome.php" class="active"><i class="fa-solid fa-chart-pie"></i> Dashboard</a>
            <a href="manageUser.php"><i class="fa-solid fa-users-gear"></i> Manage Users</a>
            <a href="volunteerHome.html"><i class="fa-solid fa-handshake-angle"></i> Volunteer Dashboard</a>
            <a href="victim.php"><i class="fa-solid fa-house-chimney-crack"></i> Victim Dashboard</a>
            <a href="donationHome.html"><i class="fa-solid fa-box-open"></i> Donator Dashboard</a>
        </nav>

        <form action="logout.php" method="POST" class="logout-form">
            <button type="submit" class="logout-btn">
                <i class="fa-solid fa-right-from-bracket"></i> Logout
            </button>
        </form>
    </aside>

    <main class="main">
        <header class="topbar">
            <div class="welcome-text">
                <h1>Admin Dashboard</h1>
                <p>Welcome back, <strong>Admin!</strong></p>
            </div>
            <div class="admin-profile">
                <span class="badge-live"><i class="fa-solid fa-circle"></i> System Active</span>
                <div class="avatar">A</div>
            </div>
        </header>

        <section class="overview-section">
            <h2 class="section-title">Dashboard Overview</h2>
            <div class="cards">
                <div class="card card-emerald">
                    <div class="card-info">
                        <span>Total Users</span>
                        <h3><?php echo $totalUsers; ?></h3>
                    </div>
                    <div class="card-icon"><i class="fa-solid fa-users"></i></div>
                </div>

                <div class="card card-blue">
                    <div class="card-info">
                        <span>Total Donations</span>
                        <h3><?php echo $totalDonations; ?></h3>
                    </div>
                    <div class="card-icon"><i class="fa-solid fa-hand-holding-dollar"></i></div>
                </div>

                <div class="card card-purple">
                    <div class="card-info">
                        <span>Total Volunteers</span>
                        <h3>0</h3>
                    </div>
                    <div class="card-icon"><i class="fa-solid fa-people-carry-box"></i></div>
                </div>

                <div class="card card-amber">
                    <div class="card-info">
                        <span>Pending Requests</span>
                        <h3><?php echo $pendingRequests; ?></h3>
                    </div>
                    <div class="card-icon"><i class="fa-solid fa-clock"></i></div>
                </div>
            </div>
        </section>

        <section class="recent-section">
            <div class="section-header">
                <h2>Victim Assistance Requests</h2>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Location</th>
                            <th>Disaster</th>
                            <th>Assistance</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result && mysqli_num_rows($result) > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                <?php
                                $status = $row['status'] ?? 'Pending';
                                $badge = strtolower($status);
                                ?>
                                <tr>
                                    <td>#REQ-<?php echo (int)$row['id']; ?></td>
                                    <td><?php echo htmlspecialchars($row['victim_name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['victim_phone']); ?></td>
                                    <td><?php echo htmlspecialchars($row['location']); ?></td>
                                    <td><?php echo htmlspecialchars($row['disaster_type']); ?></td>
                                    <td><?php echo htmlspecialchars($row['assistance_type']); ?></td>
                                    <td>৳ <?php echo htmlspecialchars($row['amount_needed']); ?></td>
                                    <td><span class="status <?php echo $badge; ?>"><?php echo htmlspecialchars($status); ?></span></td>
                                    <td>
                                        <div class="action-group">
                                            <form method="POST" style="display:inline;">
                                                <input type="hidden" name="request_id" value="<?php echo (int)$row['id']; ?>">
                                                <input type="hidden" name="status" value="Approved">
                                                <button type="submit" class="action-btn btn-approve">Approve</button>
                                            </form>
                                            <form method="POST" style="display:inline;">
                                                <input type="hidden" name="request_id" value="<?php echo (int)$row['id']; ?>">
                                                <input type="hidden" name="status" value="Rejected">
                                                <button type="submit" class="action-btn btn-reject">Reject</button>
                                            </form>
                                            <form method="POST" style="display:inline;">
                                                <input type="hidden" name="request_id" value="<?php echo (int)$row['id']; ?>">
                                                <input type="hidden" name="status" value="Pending">
                                                <button type="submit" class="action-btn btn-pending">Pending</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="9">No requests found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

</body>
</html>