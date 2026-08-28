<?php
// Database Test Script
require_once 'config/database.php';

echo "<h1>Database Connection Test</h1>";

try {
    // Test connection
    echo "<p>✓ Database connection successful</p>";
    
    // Check if tables exist
    $tables = ['users', 'doctors', 'admins', 'appointments', 'medical_history', 'referrals'];
    
    foreach ($tables as $table) {
        $stmt = $pdo->prepare("SHOW TABLES LIKE ?");
        $stmt->execute([$table]);
        $result = $stmt->fetch();
        
        if ($result) {
            // Count records
            $countStmt = $pdo->prepare("SELECT COUNT(*) as count FROM $table");
            $countStmt->execute();
            $count = $countStmt->fetch();
            echo "<p>✓ Table '$table' exists ({$count['count']} records)</p>";
        } else {
            echo "<p>✗ Table '$table' does NOT exist</p>";
        }
    }
    
    // Check if there are any users
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM users");
    $stmt->execute();
    $userCount = $stmt->fetch();
    
    if ($userCount['count'] == 0) {
        echo "<p style='color: red; font-weight: bold;'>⚠ No users found in database. You need to register a user first.</p>";
        echo "<p><a href='patient/register.php'>Register a new user</a></p>";
    } else {
        echo "<p>✓ Found {$userCount['count']} user(s) in database</p>";
        
        // Show first user
        $stmt = $pdo->prepare("SELECT id, name, email FROM users LIMIT 1");
        $stmt->execute();
        $user = $stmt->fetch();
        if ($user) {
            echo "<p>Sample user: ID={$user['id']}, Name={$user['name']}, Email={$user['email']}</p>";
        }
    }
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>✗ Database error: " . $e->getMessage() . "</p>";
    echo "<p>Please ensure:</p>";
    echo "<ul>";
    echo "<li>XAMPP is running (Apache and MySQL)</li>";
    echo "<li>Database 'prescripto' exists in phpMyAdmin</li>";
    echo "<li>database/schema.sql was imported</li>";
    echo "</ul>";
}
?>
