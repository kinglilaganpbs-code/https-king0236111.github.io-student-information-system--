<?php
/**
 * Password Setup Script
 * Run this once to set up the admin password hash
 * Delete this file after use for security
 */

require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['password'])) {
    $password = $_POST['password'];
    $hash = password_hash($password, PASSWORD_BCRYPT);
    
    $stmt = $conn->prepare("UPDATE users SET password = ? WHERE username = 'admin'");
    $stmt->bind_param("s", $hash);
    
    if ($stmt->execute()) {
        echo "<div style='color: green; padding: 20px;'>Password hash updated successfully!</div>";
        echo "<div style='padding: 20px;'>Hash: " . htmlspecialchars($hash) . "</div>";
        echo "<div style='padding: 20px;'><strong>Please delete this file (setup_password.php) for security!</strong></div>";
    } else {
        echo "<div style='color: red; padding: 20px;'>Error: " . $conn->error . "</div>";
    }
    $stmt->close();
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Setup Admin Password</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 500px; margin: 50px auto; padding: 20px; }
        input, button { width: 100%; padding: 10px; margin: 10px 0; }
        button { background: #007bff; color: white; border: none; cursor: pointer; }
        button:hover { background: #0056b3; }
    </style>
</head>
<body>
    <h2>Setup Admin Password Hash</h2>
    <p><strong>Warning:</strong> This script should be deleted after use!</p>
    <form method="POST">
        <label>New Password:</label>
        <input type="password" name="password" required>
        <button type="submit">Generate Hash and Update</button>
    </form>
</body>
</html>

