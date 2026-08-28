<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

// If already logged in, redirect to dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . '/patient/index.php');
    exit;
}

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    
    $result = loginUser($email, $password, $pdo);
    
    if ($result['success']) {
        header('Location: ' . BASE_URL . '/patient/index.php');
        exit;
    } else {
        $message = $result['message'];
        $messageType = 'error';
    }
}
?>

<div class="container" style="padding: 2rem 0;">
    <div class="form-container">
        <h2 class="text-center mb-10">Patient Login</h2>
        
        <?php if ($message): ?>
            <div class="message <?php echo $messageType; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" required>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%;">Login</button>
        </form>
        
        <p class="text-center mt-10">
            Don't have an account? <a href="register.php">Register here</a>
        </p>
        
        <div class="text-center mt-8">
            <a href="<?php echo BASE_URL; ?>/doctor/index.php" class="btn btn-secondary" style="display: inline-block; margin: 5px;">Doctor Login</a>
            <a href="<?php echo BASE_URL; ?>/admin/index.php" class="btn btn-secondary" style="display: inline-block; margin: 5px;">Admin Login</a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
