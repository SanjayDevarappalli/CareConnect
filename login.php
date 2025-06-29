<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "Email and password are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } else {
        $stmt = $conn->prepare("SELECT id, name, password FROM users WHERE email = ?");
        
        if ($stmt === false) {
            die("Query Error: " . $conn->error);
        }

        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 1) {
            $stmt->bind_result($id, $name, $hashed_password);
            $stmt->fetch();

            if (password_verify($password, $hashed_password)) {
                $_SESSION['user_id'] = $id;
                $_SESSION['user_name'] = $name;
                header("Location: dashboard.php");
                exit();
            } else {
                $error = "Incorrect password.";
            }
        } else {
            $error = "Email not found.";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - CareConnect</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <header>
        <h1>Login to CareConnect</h1>
        <nav>
            <a href="index.php">Home</a>
            <a href="login.php" class="active">Login</a>
            <a href="signup.php">Signup</a>
           
        </nav>
    </header>

    <section>
        <?php if (isset($error)) echo '<p class="error">' . $error . '</p>'; ?>
        <form action="login.php" method="POST">
            <label>Email</label>
            <input type="email" name="email" required value="<?= htmlspecialchars($email ?? '') ?>">
            <label>Password</label>
            <input type="password" name="password" required>
            <button type="submit">Login</button>
        </form>
    </section>

    <footer>
        <p>Don't have an account? <a href="signup.php">Sign up here</a></p>
    </footer>
</body>
</html>
