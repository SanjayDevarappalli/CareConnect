<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch all users for selection
$users = [];
$stmt = $conn->prepare("SELECT id, name FROM users");
if ($stmt === false) {
    die("Error preparing statement: " . $conn->error);
}
$stmt->execute();
$stmt->bind_result($id, $name);
while ($stmt->fetch()) {
    $users[] = ['id' => $id, 'name' => $name];
}
$stmt->close();

// Get selected user ID from GET or default to logged-in user
$selected_user_id = isset($_GET['user_id']) ? (int)$_GET['user_id'] : $user_id;

// Fetch profile information for the selected user
$stmt = $conn->prepare("SELECT name, email FROM users WHERE id = ?");
if ($stmt === false) {
    die("Error preparing statement: " . $conn->error);
}
$stmt->bind_param("i", $selected_user_id);
$stmt->execute();
$stmt->bind_result($selected_name, $selected_email);
$stmt->fetch();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile - CareConnect</title>
    <link rel="stylesheet" href="css/styles.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            margin: 0;
            padding: 0;
        }

        header {
            background-color: #4CAF50;
            padding: 1rem;
            color: white;
            text-align: center;
        }

        nav {
            text-align: center;
            margin: 1rem 0;
        }

        nav a {
            margin: 0 1rem;
            text-decoration: none;
            color: #333;
            font-weight: bold;
        }

        nav a.active {
            color: #4CAF50;
        }

        .container {
            max-width: 700px;
            margin: 2rem auto;
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .section-title {
            margin-top: 0;
        }

        select {
            padding: 0.5rem;
            font-size: 1rem;
            margin-top: 0.5rem;
            width: 100%;
        }

        .profile-info p {
            font-size: 1.1rem;
            margin: 0.5rem 0;
        }

        .btn {
            display: inline-block;
            margin-top: 1rem;
            padding: 0.5rem 1rem;
            background-color: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        footer {
            text-align: center;
            margin-top: 2rem;
        }

        footer button {
            background-color: #333;
            color: white;
            padding: 0.7rem 1.2rem;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
    </style>
</head>
<body>

    <header>
        <div class="header-content">
            <h1>User Profile</h1>
        </div>

        <nav>
            <a href="index.php">Home</a>
            <a href="activity-log.php">Activity Log</a>
            <a href="communication.php">Communication</a>
            <a href="health-monitoring.php">Health Monitoring</a>
            <a href="profile.php" class="active">Profile</a>
            <a href="login.php">Login</a>
            <a href="signup.php">Signup</a>
        </nav>
    </header>

    <div class="container">
        <h2 class="section-title">Select a User Profile</h2>
        <form method="GET" action="profile.php">
            <label for="user_id">Choose a user:</label>
            <select name="user_id" id="user_id" onchange="this.form.submit()">
                <?php
                foreach ($users as $user) {
                    echo '<option value="' . $user['id'] . '"' . ($user['id'] == $selected_user_id ? ' selected' : '') . '>' . htmlspecialchars($user['name']) . '</option>';
                }
                ?>
            </select>
        </form>

        <div class="profile-info">
            <h2 class="section-title">Profile Information</h2>
            <p><strong>Name:</strong> <?php echo htmlspecialchars($selected_name); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($selected_email); ?></p>
            <a class="btn" href="health-monitoring.php?user_id=<?php echo $selected_user_id; ?>">View Health Monitoring</a>
        </div>
    </div>

    <footer>
        <button onclick="window.location.href='index.php'">Go Home</button>
    </footer>

</body>
</html>
