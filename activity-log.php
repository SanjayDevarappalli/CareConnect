<?php
echo '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activity Log - CareConnect</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>

    <header>
        <div class="header-content">
            <h1>Activity Log</h1>
        </div>

        <nav>
            
            <a href="activity-log.php" class="active">Activity Log</a>
            <a href="communication.php">Communication</a>
            <a href="health-monitoring.php">Health Monitoring</a>
            <a href="profile.php">Profile</a>
            <a href="aichatbot.php">aichatbot</a>
        </nav>
    </header>

    <section>
        <form id="activity-log-form">
            <label for="activity">Activity</label>
            <input type="text" id="activity" required>
            <label for="notes">Notes</label>
            <textarea id="notes" required></textarea>
            <button type="submit">Log Activity</button>
        </form>
    </section>

    <footer>
        <button onclick="window.location.href=\'index.php\'">Go Home</button>
    </footer>

    <script src="js/activity-log.js"></script>
</body>
</html>';
?>
