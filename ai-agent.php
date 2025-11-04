<?php
session_start();
include 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Text Summarizer - CareConnect</title>
    <link rel="stylesheet" href="css/ai-agent.css">
</head>
<body>
<header>
    <div class="header-content">
        <img src="assets/logo.jpg" alt="CareConnect Logo" class="logo">
        <h1>AI Text Summarizer & Context Analyzer</h1>
    </div>
    <nav>
        <a href="index.php">Home</a>
        <a href="login.php">Login</a>
        <a href="signup.php">Signup</a>
        <a href="aichatbot.php">AI Chatbot</a>
        <a href="ai-agent.php" class="active">AI Agent</a>
    </nav>
</header>

<main>
    <section class="agent-container">
        <div class="input-section">
            <h2>Enter Text to Analyze</h2>
            <textarea id="input-text" placeholder="Paste or type your text here for summarization and context analysis...&#10;&#10;Example: Medical reports, articles, notes, or any long-form content you want to understand quickly." rows="12"></textarea>
            
            <div class="controls">
                <label for="summary-length">Summary Length:</label>
                <select id="summary-length">
                    <option value="short">Short (2-3 sentences)</option>
                    <option value="medium" selected>Medium (4-5 sentences)</option>
                    <option value="long">Long (6-8 sentences)</option>
                </select>
                
                <button id="analyze-btn" class="btn-primary">
                    <span class="btn-text">Analyze & Summarize</span>
                    <span class="loader" style="display: none;"></span>
                </button>
                <button id="clear-btn" class="btn-secondary">Clear</button>
            </div>
        </div>

        <div class="results-section" id="results-section" style="display: none;">
            <h2>Analysis Results</h2>
            
            <div class="result-card">
                <h3>📝 Summary</h3>
                <div id="summary-output" class="output-content"></div>
            </div>

            <div class="result-card">
                <h3>🔍 Context & Key Points</h3>
                <div id="context-output" class="output-content"></div>
            </div>

            <div class="result-card">
                <h3>📊 Statistics</h3>
                <div id="stats-output" class="output-content stats-grid"></div>
            </div>
        </div>

        <div class="error-message" id="error-message" style="display: none;"></div>
    </section>
</main>

<footer>
    <p>&copy; 2025 CareConnect. All rights reserved.</p>
</footer>

<script src="js/ai-agent.js"></script>
</body>
</html>
