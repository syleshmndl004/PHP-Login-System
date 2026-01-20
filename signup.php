<?php

require 'session.php';
require 'db.php';

$message = '';

// Generate CSRF token if not already set
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

try {

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        // Verify CSRF token
        $csrf_token = $_POST['csrf_token'] ?? '';
        if (empty($csrf_token) || !hash_equals($_SESSION['csrf_token'], $csrf_token)) {
            $message = "Invalid request. Please try again.";
        } else {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            // Input validation
            if (empty($email) || empty($password)) {
                $message = "Email and password are required.";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $message = "Invalid email format.";
            } elseif (strlen($password) < 6) {
                $message = "Password must be at least 6 characters long.";
            } else {
                // Hash password using password_hash()
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                // Use prepared statement to prevent SQL injection
                $sql = "INSERT INTO users (email, password) VALUES (?, ?)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$email, $hashed_password]);

                $message = "User signed up successfully";
                header('refresh: 2; url=login.php');
            }
        }
    }

} catch (Exception $e) {
    $message = "Something went wrong.";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Signup</title>
</head>
<body>

<h2>Signup</h2>

<?php if ($message): ?>
    <p><?php echo $message; ?></p>
<?php endif; ?>

<form method="POST">
    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
    
    <label>Email:</label><br>
    <input type="text" name="email"><br><br>

    <label>Password:</label><br>
    <input type="password" name="password"><br><br>

    <button type="submit">Signup</button>
</form>

<br>
<a href="login.php">Go to Login</a>

</body>
</html>