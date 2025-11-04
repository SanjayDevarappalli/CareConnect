<?php
session_start();
include 'db.php';

// For now, this is a basic AI Chatbot page with a simple UI.
// The actual AI backend integration can be added later.

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>AI Chatbot - CareConnect</title>
    <link rel="stylesheet" href="css/aichatbot.css">
</head>
<body>
<header>
    <div></div>

    <h1>AI Chatbot</h1>
    <nav>
        <a href="index.php">Home</a>
         <a href="login.php">Login</a>
        <a href="signup.php">Signup</a>
        <a href="aichatbot.php" class="active">AI Chatbot</a>
        <a href="ai-agent.php">AI Agent</a>
    </nav>
</header>

<section id="chatbot-container">
    <div id="chat-window">
        <div id="chat-messages"></div>
    </div>
    <form id="chat-form">
        <input type="text" id="user-input" placeholder="Type your message..." autocomplete="off" required>
        <button type="submit">Send</button>
    </form>
</section>

<script src="js/aichatbot.js"></script>
</body>
</html>
