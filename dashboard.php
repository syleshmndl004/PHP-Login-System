<?php

require 'session.php';
require 'db.php';

$user_email = '';
$is_logged_in = false;

// Check if user is logged in
if (isset($_SESSION['user_id'])) {
    // Handle logout request
    if (isset($_GET['logout'])) {
        // Destroy the session
        session_destroy();
        header('Location: login.php');
        exit;
    }

    $is_logged_in = true;
    $user_id = $_SESSION['user_id'];
    
    // Use prepared statement to prevent SQL injection
    $sql = "SELECT email FROM users WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();
    
    if ($user) {
        // Sanitize output using htmlspecialchars() to prevent XSS
        $user_email = htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8');
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

<h1>Welcome to my site</h1>
<?php if ($is_logged_in): ?>
    <p>Logged In User : <?php echo $user_email; ?></p>
    <a href="dashboard.php?logout=true">
        <button>Logout</button>
    </a>
<?php else: ?>
    <a href="login.php">
        <button>Login</button>
    </a>
<?php endif; ?>

</body>
</html>