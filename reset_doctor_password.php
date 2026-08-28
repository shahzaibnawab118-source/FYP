<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdminAuth();

$doctorId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$message = '';
$messageType = '';

if ($doctorId <= 0) {
    redirect(BASE_URL . '/admin/doctors_list.php', 'Invalid doctor selected', 'error');
}

try {
    $stmt = $pdo->prepare("SELECT id, name, email FROM doctors WHERE id = ?");
    $stmt->execute([$doctorId]);
    $doctor = $stmt->fetch();
} catch (PDOException $e) {
    $doctor = null;
}

if (!$doctor) {
    redirect(BASE_URL . '/admin/doctors_list.php', 'Doctor not found', 'error');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if (empty($newPassword) || strlen($newPassword) < 8) {
        $message = 'Password must be at least 8 characters long';
        $messageType = 'error';
    } elseif ($newPassword !== $confirmPassword) {
        $message = 'Passwords do not match';
        $messageType = 'error';
    } else {
        try {
            $hashed = hashPassword($newPassword);
            $update = $pdo->prepare("UPDATE doctors SET password = ? WHERE id = ?");
            $update->execute([$hashed, $doctorId]);

            redirect(BASE_URL . '/admin/doctors_list.php', 'Doctor password updated successfully', 'success');
        } catch (PDOException $e) {
            $message = 'Failed to update password: ' . $e->getMessage();
            $messageType = 'error';
        }
    }
}
?>

<style>
.admin-layout { display: flex; min-height: 100vh; }
.admin-sidebar { width: 250px; background: #2c3e50; color: white; padding: 20px; }
.admin-content { flex: 1; padding: 30px; background: #ecf0f1; }
.reset-box { background: white; padding: 24px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); max-width: 600px; }
.form-group { margin-bottom: 16px; }
.form-group label { display:block; margin-bottom:8px; font-weight:600; }
.form-group input { width:100%; padding:10px; border:1px solid #ddd; border-radius:6px; }
.btn { padding:10px 18px; border-radius:6px; cursor:pointer; text-decoration:none; display:inline-block; }
.btn-primary { background:#4f46e5; color:#fff; }
.btn-secondary { background:#eef2ff; color:#333; border:1px solid #ddd; }
</style>

<div class="admin-layout">
    <aside class="admin-sidebar">
        <h2>Admin Panel</h2>
        <ul>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="add_doctor.php">Add Doctor</a></li>
            <li><a href="doctors_list.php">Doctors List</a></li>
            <li><a href="messages.php">Messages</a></li>
            <li><a href="appointments.php">All Appointments</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </aside>
    <main class="admin-content">
        <div class="admin-header">
            <h1>Reset Doctor Password</h1>
        </div>

        <?php if ($message): ?>
            <div class="message <?php echo $messageType; ?>" style="margin-bottom: 16px;">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <div class="reset-box">
            <p><strong>Doctor:</strong> <?php echo htmlspecialchars($doctor['name']); ?> &lt;<?php echo htmlspecialchars($doctor['email']); ?>&gt;</p>
            <form method="POST" action="">
                <div class="form-group">
                    <label for="new_password">New Password</label>
                    <input type="password" id="new_password" name="new_password" required minlength="8">
                </div>
                <div class="form-group">
                    <label for="confirm_password">Confirm Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" required minlength="8">
                </div>
                <button type="submit" class="btn btn-primary">Update Password</button>
                <a href="doctors_list.php" class="btn btn-secondary" style="margin-left:8px;">Cancel</a>
            </form>
        </div>
    </main>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
