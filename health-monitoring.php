<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$viewer_id = $_SESSION['user_id'];
$selected_user_id = isset($_GET['user_id']) ? (int)$_GET['user_id'] : $viewer_id;

// Fetch health data for selected user
$stmt = $conn->prepare("SELECT heart_rate, blood_pressure FROM health_data WHERE user_id = ?");
if (!$stmt) {
    die("Error preparing statement: " . $conn->error);
}
$stmt->bind_param("i", $selected_user_id);
$stmt->execute();
$stmt->bind_result($heart_rate, $blood_pressure);
$stmt->fetch();
$stmt = $conn->prepare("SELECT name FROM users WHERE id = ?");
if (!$stmt) {
    die("Error preparing statement: " . $conn->error);
}
$stmt->bind_param("i", $selected_user_id);
$stmt->execute();
$stmt->bind_result($user_name);
$stmt->fetch();
$stmt->close();
$stmt->bind_result($user_name);
$stmt->fetch();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Health Monitoring - CareConnect</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>

    <header>
        <div class="header-content">
            <h1>Health Monitoring</h1>
        </div>

        <nav>
            <a href="activity-log.php">Activity Log</a>
            <a href="communication.php">Communication</a>
            <a href="health-monitoring.php" class="active">Health Monitoring</a>
            <a href="profile.php">Profile</a>
            <a href="aichatbot.php">AI Chatbot</a>
        </nav>
    </header>

    <section>
        <h2>Vital Signs for <?php echo htmlspecialchars($user_name); ?></h2>
        <?php if ($heart_rate && $blood_pressure): ?>
            <p>Heart Rate: <?php echo $heart_rate; ?> bpm</p>
            <p>Blood Pressure: <?php echo $blood_pressure; ?> mmHg</p>
        <?php else: ?>
            <p>No health data found for this user.</p>
        <?php endif; ?>
    </section>

    <script src="js/health-monitoring.js"></script>
</body>
</html>
