<?php
echo '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Communication - CareConnect</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>

    <header>
        <div class="header-content">
            <h1>Communication</h1>
        </div>

        <nav>
            <a href="activity-log.php">Activity Log</a>
            <a href="communication.php" class="active">Communication</a>
            <a href="health-monitoring.php">Health Monitoring</a>
            <a href="profile.php">Profile</a>
            <a href="aichatbot.php">AI Chatbot</a>
        </nav>
    </header>

    <section>
        <h2>In-App Messaging</h2>
        <div id="messages">
            <!-- Chat messages will be appended here -->
        </div>
        <input type="text" id="message-input" placeholder="Type a message...">
        <button id="send-message">Send</button>
    </section>

    <footer>
        <button onclick="window.location.href=\'index.php\'">Go Home</button>
    </footer>

    <script src="js/communication.js"></script>
</body>
</html>';
?>
