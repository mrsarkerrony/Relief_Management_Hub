<?php
session_start();
require_once 'db.php';

// Ensure required tables exist (safe to run; can also be run via SQL)
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS assistance_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    victim_name VARCHAR(120) NOT NULL,
    victim_phone VARCHAR(20) NOT NULL,
    victim_email VARCHAR(120) NOT NULL,
    assistance_type VARCHAR(60) NOT NULL,
    disaster_type VARCHAR(60) NOT NULL,
    location VARCHAR(200) NOT NULL,
    family_members INT NOT NULL,
    amount_needed DECIMAL(10, 2) NOT NULL,
    description TEXT NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS request_donations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    request_id INT NOT NULL,
    donor_name VARCHAR(120) NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    donated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX (request_id)
)");

$message = "";
$error = "";

// Handle Logout
if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("Location: login.html");
    exit();
}

// Optional session user info (works even if user opens victim.php directly)
$userId = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;
$sessionEmail = $_SESSION['email'] ?? '';
$displayName = $_SESSION['username'] ?? 'Victim';

// Handle Assistance Request Submission
if ($_SERVER["REQUEST_METHOD"] === "POST" && ($_POST['action'] ?? '') === 'submit_request') {
    $victimName = trim($_POST['victimName'] ?? '');
    $victimPhone = trim($_POST['victimPhone'] ?? '');
    $victimEmail = trim($_POST['victimEmail'] ?? '');
    $assistance = trim($_POST['assistance'] ?? '');
    $disasterType = trim($_POST['disasterType'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $family = (int)($_POST['family'] ?? 0);
    $amount = (float)($_POST['amount'] ?? 0);
    $description = trim($_POST['description'] ?? '');

    $allowedAssistance = ['Food', 'Medicine', 'Financial Assistance', 'Shelter', 'Clothes', 'Rescue', 'Other'];
    $allowedDisaster = ['Flood', 'Cyclone', 'Landslide', 'Fire', 'Earthquake', 'Other'];

    if ($victimName === '') {
        $error = "Full Name is required.";
    } elseif (!preg_match('/^01[0-9]{9}$/', $victimPhone)) {
        $error = "Phone Number must be in 01XXXXXXXXX format.";
    } elseif (!filter_var($victimEmail, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid Email Address.";
    } elseif (!in_array($assistance, $allowedAssistance, true)) {
        $error = "Please select a valid Type of Assistance.";
    } elseif (!in_array($disasterType, $allowedDisaster, true)) {
        $error = "Please select a valid Disaster Type.";
    } elseif ($location === '') {
        $error = "Location is required.";
    } elseif ($family < 1) {
        $error = "Number of Family Members must be at least 1.";
    } elseif ($amount < 1) {
        $error = "Amount Needed must be at least 1.";
    } elseif ($description === '') {
        $error = "Please describe your situation.";
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO assistance_requests
            (user_id, victim_name, victim_phone, victim_email, assistance_type, disaster_type, location, family_members, amount_needed, description, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pending')"
        );
        $stmt->bind_param(
            "issssssids",
            $userId,
            $victimName,
            $victimPhone,
            $victimEmail,
            $assistance,
            $disasterType,
            $location,
            $family,
            $amount,
            $description
        );

        if ($stmt->execute()) {
            $newId = $stmt->insert_id;
            $stmt->close();
            header("Location: victim.php?submitted=1&req_id=" . $newId . "#requests");
            exit();
        } else {
            $error = "Failed to submit request: " . $stmt->error;
            $stmt->close();
        }
    }
}

if (isset($_GET['submitted']) && $_GET['submitted'] === '1') {
    $reqId = isset($_GET['req_id']) ? (int)$_GET['req_id'] : 0;
    $message = $reqId > 0
        ? "Assistance request #REQ-" . str_pad((string)$reqId, 4, '0', STR_PAD_LEFT) . " submitted successfully!"
        : "Assistance request submitted successfully!";
}

// Fetch Victim's Requests
if ($userId !== null) {
    $stmt = $conn->prepare("SELECT * FROM assistance_requests WHERE user_id = ? ORDER BY id DESC");
    $stmt->bind_param("i", $userId);
} elseif ($sessionEmail !== '') {
    $stmt = $conn->prepare("SELECT * FROM assistance_requests WHERE victim_email = ? ORDER BY id DESC");
    $stmt->bind_param("s", $sessionEmail);
} else {
    $stmt = $conn->prepare("SELECT * FROM assistance_requests ORDER BY id DESC");
}
$stmt->execute();
$requestsRes = $stmt->get_result();
$requests = [];
while ($row = $requestsRes->fetch_assoc()) {
    $requests[] = $row;
}
$stmt->close();

// Stats
$totalRequests = count($requests);
$approvedCount = 0;
$pendingCount = 0;
$requestIds = [];
$approvedRequests = [];

foreach ($requests as $r) {
    $requestIds[] = (int)$r['id'];
    if (strcasecmp($r['status'], 'Approved') === 0) {
        $approvedCount++;
        $approvedRequests[] = $r;
    } elseif (strcasecmp($r['status'], 'Pending') === 0) {
        $pendingCount++;
    }
}

// Fetch Donations linked to this victim's requests
$donationsByRequest = [];
$totalReceived = 0.0;

if (!empty($requestIds)) {
    $idList = implode(',', array_map('intval', $requestIds));
    $donSql = "SELECT id, request_id, donor_name, amount, donated_at FROM request_donations WHERE request_id IN ($idList) ORDER BY donated_at DESC";
    $donRes = mysqli_query($conn, $donSql);
    if ($donRes) {
        while ($d = mysqli_fetch_assoc($donRes)) {
            $rid = (int)$d['request_id'];
            $donationsByRequest[$rid][] = $d;
            $totalReceived += (float)$d['amount'];
        }
    }
}

$selectedRequestId = isset($_GET['request_id']) ? (int)$_GET['request_id'] : (count($approvedRequests) > 0 ? (int)$approvedRequests[0]['id'] : 0);

mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Victim Dashboard | ReliefHub</title>
    <link rel="stylesheet" href="victim.css">
    <style>
        .section { display: none; }
        .section.active { display: block; }
        .alert-success { background: #e6f7ed; color: #155724; padding: 12px 16px; border-radius: 6px; margin-bottom: 16px; }
        .alert-error { background: #fdecea; color: #842029; padding: 12px 16px; border-radius: 6px; margin-bottom: 16px; }
        .progress-container { width: 100%; background: #e5e7eb; border-radius: 8px; height: 18px; overflow: hidden; margin: 10px 0; }
        #progressBar { height: 100%; width: 0%; background: #16a34a; transition: width 0.3s ease; }
    </style>
</head>
<body>

<header class="navbar">
    <h2>Relief<span>Hub</span></h2>

    <nav>
        <a href="#dashboard" class="nav-link active" data-section="dashboard">Dashboard</a>
        <a href="#submit" class="nav-link" data-section="submit">Submit Request</a>
        <a href="#requests" class="nav-link" data-section="requests">My Requests</a>
        <a href="#donations" class="nav-link" data-section="donations">Donations</a>
    </nav>

    <a href="victim.php?logout=1"><button type="button" id="logoutBtn">Logout</button></a>
</header>

<main class="container">

    <?php if ($message !== ''): ?>
        <div class="alert-success"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <?php if ($error !== ''): ?>
        <div class="alert-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <section id="dashboard" class="section active">
        <div class="welcome">
            <h1>Victim Dashboard</h1>
            <p>Welcome back, <span id="displayName"><?php echo htmlspecialchars($displayName); ?></span>!</p>
            <p>Submit your assistance request and track the support you receive.</p>
            <button type="button" class="btn" data-go="submit">Request Assistance</button>
        </div>

        <h2 style="color: azure;">Dashboard Overview</h2>

        <div class="stats">
            <div class="stat-card">
                <h3>Total Requests</h3>
                <p id="statTotal"><?php echo (int)$totalRequests; ?></p>
            </div>
            <div class="stat-card">
                <h3>Approved</h3>
                <p id="statApproved"><?php echo (int)$approvedCount; ?></p>
            </div>
            <div class="stat-card">
                <h3>Pending</h3>
                <p id="statPending"><?php echo (int)$pendingCount; ?></p>
            </div>
            <div class="stat-card">
                <h3>Total Received</h3>
                <p id="statReceived">৳ <?php echo number_format($totalReceived, 2); ?></p>
            </div>
        </div>
    </section>

    <section id="submit" class="section">
        <div class="form-card">
            <h2>Submit Assistance Request</h2>
            <p>Provide your information and describe the help you need.</p>

            <form id="requestForm" action="victim.php#requests" method="POST">
                <input type="hidden" name="action" value="submit_request">

                <label for="victimName">Full Name</label>
                <input type="text" id="victimName" name="victimName" placeholder="Enter your full name" value="<?php echo htmlspecialchars($_POST['victimName'] ?? $displayName); ?>" required>

                <label for="victimPhone">Phone Number</label>
                <input type="tel" id="victimPhone" name="victimPhone" placeholder="01XXXXXXXXX" pattern="01[0-9]{9}" value="<?php echo htmlspecialchars($_POST['victimPhone'] ?? ''); ?>" required>

                <label for="victimEmail">Email Address</label>
                <input type="email" id="victimEmail" name="victimEmail" placeholder="Enter your email" value="<?php echo htmlspecialchars($_POST['victimEmail'] ?? $sessionEmail); ?>" required>

                <label for="assistance">Type of Assistance Needed</label>
                <select id="assistance" name="assistance" required>
                    <option value="">Select assistance</option>
                    <?php
                    $assistanceOptions = ['Food', 'Medicine', 'Financial Assistance', 'Shelter', 'Clothes', 'Rescue', 'Other'];
                    $selectedAssistance = $_POST['assistance'] ?? '';
                    foreach ($assistanceOptions as $opt):
                    ?>
                        <option value="<?php echo htmlspecialchars($opt); ?>" <?php echo $selectedAssistance === $opt ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($opt); ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <label for="disasterType">Disaster Type</label>
                <select id="disasterType" name="disasterType" required>
                    <option value="">Select disaster</option>
                    <?php
                    $disasterOptions = ['Flood', 'Cyclone', 'Landslide', 'Fire', 'Earthquake', 'Other'];
                    $selectedDisaster = $_POST['disasterType'] ?? '';
                    foreach ($disasterOptions as $opt):
                    ?>
                        <option value="<?php echo htmlspecialchars($opt); ?>" <?php echo $selectedDisaster === $opt ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($opt); ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <label for="location">Location</label>
                <input type="text" id="location" name="location" placeholder="Your location" value="<?php echo htmlspecialchars($_POST['location'] ?? ''); ?>" required>

                <label for="family">Number of Family Members</label>
                <input type="number" id="family" name="family" min="1" placeholder="Family members" value="<?php echo htmlspecialchars($_POST['family'] ?? ''); ?>" required>

                <label for="amount">Amount Needed (৳)</label>
                <input type="number" id="amount" name="amount" min="1" placeholder="Enter amount" value="<?php echo htmlspecialchars($_POST['amount'] ?? ''); ?>" required>

                <label for="description">Describe Your Situation</label>
                <textarea id="description" name="description" rows="4" placeholder="Describe what happened and what help you need" required><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>

                <p id="formError" class="error"></p>

                <button type="submit" class="btn">Submit Request</button>
            </form>
        </div>
    </section>

    <section id="requests" class="section">
        <div class="table-card">
            <h2>My Assistance Requests</h2>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Request ID</th>
                            <th>Disaster</th>
                            <th>Assistance</th>
                            <th>Location</th>
                            <th>Amount</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="requestsBody">
                        <?php if (empty($requests)): ?>
                            <tr>
                                <td colspan="7">No assistance requests found.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($requests as $req): ?>
                                <tr>
                                    <td>REQ-<?php echo str_pad((string)$req['id'], 4, '0', STR_PAD_LEFT); ?></td>
                                    <td><?php echo htmlspecialchars($req['disaster_type']); ?></td>
                                    <td><?php echo htmlspecialchars($req['assistance_type']); ?></td>
                                    <td><?php echo htmlspecialchars($req['location']); ?></td>
                                    <td>৳ <?php echo number_format((float)$req['amount_needed'], 2); ?></td>
                                    <td><?php echo htmlspecialchars(date('Y-m-d', strtotime($req['created_at']))); ?></td>
                                    <td><?php echo htmlspecialchars($req['status']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <section id="donations" class="section">
        <div class="donation-card">
            <h2>Donation Tracking</h2>

            <label for="donationSelect">Select Approved Request</label>
            <select id="donationSelect" onchange="if(this.value){ location.href='victim.php?request_id=' + encodeURIComponent(this.value) + '#donations'; }">
                <option value="">Select request</option>
                <?php foreach ($approvedRequests as $ar): ?>
                    <?php $aid = (int)$ar['id']; ?>
                    <option value="<?php echo $aid; ?>" <?php echo $selectedRequestId === $aid ? 'selected' : ''; ?>>
                        REQ-<?php echo str_pad((string)$aid, 4, '0', STR_PAD_LEFT); ?> - <?php echo htmlspecialchars($ar['assistance_type']); ?> (৳ <?php echo number_format((float)$ar['amount_needed'], 0); ?>)
                    </option>
                <?php endforeach; ?>
            </select>

            <?php
            $selectedReq = null;
            foreach ($approvedRequests as $ar) {
                if ((int)$ar['id'] === $selectedRequestId) {
                    $selectedReq = $ar;
                    break;
                }
            }
            $selectedDonations = $selectedRequestId > 0 ? ($donationsByRequest[$selectedRequestId] ?? []) : [];
            $selectedReceived = 0.0;
            foreach ($selectedDonations as $sd) {
                $selectedReceived += (float)$sd['amount'];
            }
            $neededAmt = $selectedReq ? (float)$selectedReq['amount_needed'] : 0.0;
            $pct = ($neededAmt > 0) ? min(100, round(($selectedReceived / $neededAmt) * 100)) : 0;
            ?>

            <h3>Total Received: <span id="donationAmount">৳ <?php echo number_format($selectedReceived, 2); ?></span></h3>

            <div class="progress-container">
                <div id="progressBar" style="width: <?php echo $pct; ?>%;"></div>
            </div>

            <p id="progressText">
                <?php if ($selectedReq): ?>
                    <?php echo $pct; ?>% funded (৳ <?php echo number_format($selectedReceived, 2); ?> of ৳ <?php echo number_format($neededAmt, 2); ?>)
                <?php else: ?>
                    Select an approved request.
                <?php endif; ?>
            </p>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Donor</th>
                            <th>Amount</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody id="donationBody">
                        <?php if (empty($selectedDonations)): ?>
                            <tr>
                                <td colspan="3">No donations recorded for this request yet.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($selectedDonations as $sd): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($sd['donor_name']); ?></td>
                                    <td>৳ <?php echo number_format((float)$sd['amount'], 2); ?></td>
                                    <td><?php echo htmlspecialchars(date('Y-m-d', strtotime($sd['donated_at']))); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

</main>

<script>
(function() {
    const links = document.querySelectorAll('.nav-link');
    const sections = document.querySelectorAll('.section');

    function showSection(id) {
        sections.forEach(sec => sec.classList.toggle('active', sec.id === id));
        links.forEach(lnk => lnk.classList.toggle('active', lnk.dataset.section === id));
    }

    links.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const target = this.dataset.section;
            showSection(target);
            history.replaceState(null, '', '#' + target);
        });
    });

    document.querySelectorAll('[data-go]').forEach(btn => {
        btn.addEventListener('click', function() {
            const target = this.dataset.go;
            showSection(target);
            history.replaceState(null, '', '#' + target);
        });
    });

    const hash = window.location.hash.replace('#', '');
    if (hash && document.getElementById(hash)) {
        showSection(hash);
    }
})();
</script>
</body>
</html>
