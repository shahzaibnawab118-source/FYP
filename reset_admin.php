<?php
// Admin Reset Script
require_once 'config/database.php';
require_once 'includes/functions.php';

echo "<h1>Admin Account Setup/Reset</h1>";

$email = 'admin@prescripto.com';
$password = 'admin123';
$name = 'Admin';

try {
    // Check if admin exists
    $stmt = $pdo->prepare("SELECT * FROM admins WHERE email = ?");
    $stmt->execute([$email]);
    $admin = $stmt->fetch();
    
    if ($admin) {
        echo "<p>Admin account exists with email: $email</p>";
        echo "<p>Updating password...</p>";
        
        // Update password
        $hashedPassword = hashPassword($password);
        $stmt = $pdo->prepare("UPDATE admins SET password = ? WHERE email = ?");
        $stmt->execute([$hashedPassword, $email]);
        
        echo "<p style='color: green;'>✓ Admin password updated successfully!</p>";
    } else {
        echo "<p>Admin account does not exist. Creating new admin...</p>";
        
        // Create new admin
        $hashedPassword = hashPassword($password);
        $stmt = $pdo->prepare("INSERT INTO admins (name, email, password) VALUES (?, ?, ?)");
        $stmt->execute([$name, $email, $hashedPassword]);
        
        echo "<p style='color: green;'>✓ Admin account created successfully!</p>";
    }
    
    echo "<h2>Admin Login Credentials:</h2>";
    echo "<p><strong>Email:</strong> $email</p>";
    echo "<p><strong>Password:</strong> $password</p>";
    echo "<p><a href='admin/index.php'>Go to Admin Login</a></p>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>✗ Error: " . $e->getMessage() . "</p>";
}
?>
