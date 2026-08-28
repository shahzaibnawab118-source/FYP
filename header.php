<?php
require_once __DIR__ . '/../config/config.php';
// Ensure DB is available and load user image into session for navbar
require_once __DIR__ . '/../config/database.php';
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
// Load patient image if logged in and not already set
if (isset($_SESSION['user_id']) && empty($_SESSION['user_image'])) {
    try {
        $stmt = $pdo->prepare("SELECT image FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $row = $stmt->fetch();
        if ($row && !empty($row['image'])) {
            $_SESSION['user_image'] = $row['image'];
        }
    } catch (Exception $e) {
        // ignore errors
    }
}
// Load doctor image if logged in and not already set
if (isset($_SESSION['doctor_id']) && empty($_SESSION['doctor_image'])) {
    try {
        $stmt = $pdo->prepare("SELECT image FROM doctors WHERE id = ?");
        $stmt->execute([$_SESSION['doctor_id']]);
        $row = $stmt->fetch();
        if ($row && !empty($row['image'])) {
            $_SESSION['doctor_image'] = $row['image'];
        }
    } catch (Exception $e) {
        // ignore
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prescripto - Healthcare Management</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
