<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'] ?? 'User';

// Example queries to fetch user-specific data (replace with actual queries)
$health_status = "Normal";
$recent_activity = "Last activity recorded 3 hours ago";
$new_messages_count = 5;
$reports = [
    "Blood Pressure Report - April 2025",
    "Heart Rate Report - March 2025",
    "Fitness Log - February 2025"
];

echo '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - CareConnect</title>
    <link rel="stylesheet" href="css/dashboard.css">
</head>
<body>
    <header>
        <div class="header-content">
            <h2>Welcome, '.htmlspecialchars($user_name).'</h2>
            <nav class="navbar">
                <ul>
                    <li><a href="activity-log.php">Activity Log</a></li>
                    <li><a href="health-monitoring.php">Health Monitoring</a></li>
                    <li><a href="communication.php">Communication</a></li>
                    <li><a href="settings.php">Settings</a></li>
                    <li><a href="login.php">Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <div class="dashboard-container">
            <div class="dashboard-sidebar">
                <ul>
                    <li><a href="profile.php">Profile</a></li>
                    <li><a href="activity-log.php">Activity Log</a></li>
                    <li><a href="health-monitoring.php">Health Monitoring</a></li>
                    <li><a href="communication.php">Communication</a></li>
                    <li><a href="settings.php">Settings</a></li>
                </ul>
            </div>

            <div class="dashboard-content">
                <div class="tiles-container">
                    <div class="tile">
                        <h4>Health Status</h4>
                        <p>'.htmlspecialchars($health_status).'</p>
                    </div>
                    <div class="tile">
                        <h4>Recent Activity</h4>
                        <p>'.htmlspecialchars($recent_activity).'</p>
                    </div>
                    <div class="tile">
                        <h4>Messages</h4>
                        <p>You have '.intval($new_messages_count).' new messages</p>
                    </div>
                    <div class="tile">
                        <h4>Reports</h4>
                        <ul>';
foreach ($reports as $report) {
    echo '<li>'.htmlspecialchars($report).'</li>';
}
echo '</ul>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="/js/dashboard.js"></script>
</body>
</html>';
?>
