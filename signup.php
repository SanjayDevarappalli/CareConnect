<?php
session_start();
include 'db.php';

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (empty($name) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        // Check if email already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        if ($stmt) {
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $stmt->store_result();
            if ($stmt->num_rows > 0) {
                $error = "Email is already registered.";
            } else {
                // Insert new user
                $stmt->close();
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
                if ($stmt) {
                    $stmt->bind_param("sss", $name, $email, $hashed_password);
                    if ($stmt->execute()) {
                        $success = "Registration successful. You can now <a href='login.php'>login</a>.";
                    } else {
                        $error = "Database error: Failed to register user.";
                    }
                    $stmt->close();
                } else {
                    $error = "Database error: Failed to prepare statement.";
                }
            }
        } else {
            $error = "Database error: Failed to prepare statement.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Signup - CareConnect</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
<header>
    <h1>Signup for CareConnect</h1>
    <nav>
        <a href="index.php">Home</a>
       
        <a href="login.php">Login</a>
        <a href="signup.php" class="active">Signup</a>

    </nav>
</header>

<section>
    <?php if (!empty($error)): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php elseif (!empty($success)): ?>
        <p class="success"><?= $success ?></p>
    <?php endif; ?>
    <form id="signup-form" action="signup.php" method="POST">
        <label for="name">Name</label>
        <input type="text" id="name" name="name" required value="<?= htmlspecialchars($name ?? '') ?>">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" required value="<?= htmlspecialchars($email ?? '') ?>">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>
        <label for="confirm_password">Confirm Password</label>
        <input type="password" id="confirm_password" name="confirm_password" required>
        <button type="submit">Sign Up</button>
    </form>
</section>

<footer>
    <p>Already have an account? <a href="login.php">Login here</a></p>
</footer>
</body>
</html>
