<?php
echo '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CareConnect - Family Care App</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>

    <header>
        <div class="header-content">
            <img src="assets/logo.jpg" alt="CareConnect Logo" class="logo">
            <div>
                <h1>Welcome to CareConnect</h1>
                <p>Your comprehensive family care and monitoring solution.</p>
            </div>
        </div>

        <nav>
            <a href="index.php" class="active">Home</a>
            <a href="login.php">Login</a>
            <a href="signup.php">Signup</a>
            <a href="aichatbot.php">AI Chatbot</a>
            <a href="ai-agent.php">AI Agent</a>
        </nav>
    </header>

    <section id="features">
        <div class="feature">
            <img src="  assets/feature1.jpg" alt="Health Monitoring">
            <h3>Health Monitoring</h3>
            <p>Track health vitals, medication, and doctor visits.</p>
        </div>
        <div class="feature">
            <img src=" assets/feature2.jpg" alt="Activity Log">
            <h3>Activity Log</h3>
            <p>Log daily activities, meals, and exercise routines.</p>
        </div>
        <div class="feature">
            <img src=" assets/feature3.jpg" alt="Communication">
            <h3>Communication</h3>
            <p>Stay connected with family through messaging and video calls.</p>
        </div>
    </section>

    <footer>
        <button onclick="window.location.href=\'login.php\'">Login</button>
    </footer>

    <script src="js/main.js"></script>
</body>
</html>';
?>
