<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdminAuth();

$doctorId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$message = '';
$messageType = '';

if (!$doctorId) {
    redirect(BASE_URL . '/admin/doctors_list.php', 'Invalid doctor id', 'error');
}

// Fetch doctor
try {
    $stmt = $pdo->prepare("SELECT * FROM doctors WHERE id = ?");
    $stmt->execute([$doctorId]);
    $doctor = $stmt->fetch();
} catch (PDOException $e) {
    $doctor = null;
}

if (!$doctor) {
    redirect(BASE_URL . '/admin/doctors_list.php', 'Doctor not found', 'error');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        $message = 'Please choose an image to upload';
        $messageType = 'error';
    } else {
        $uploadResult = uploadFile($_FILES['image'], DOCTOR_UPLOAD_PATH, ALLOWED_IMAGE_TYPES);
        if ($uploadResult['success']) {
            $filename = $uploadResult['filename'];
            try {
                $stmt = $pdo->prepare("UPDATE doctors SET image = ? WHERE id = ?");
                $stmt->execute([$filename, $doctorId]);
                $message = 'Image uploaded successfully';
                $messageType = 'success';
            } catch (PDOException $e) {
                $message = 'Failed to update doctor image: ' . $e->getMessage();
                $messageType = 'error';
            }
        } else {
            $message = $uploadResult['message'];
            $messageType = 'error';
        }
    }
}
?>
<style>
.container { padding: 2rem; }
.form { background: white; padding: 1.5rem; border-radius: 8px; box-shadow: 0 6px 18px rgba(0,0,0,0.06); max-width: 600px; }
</style>
<div class="container">
    <div class="form">
        <h2>Upload Image for <?php echo htmlspecialchars($doctor['name']); ?></h2>
        <?php if ($message): ?>
            <div class="message <?php echo $messageType; ?>" style="margin-bottom: 12px;">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        <form method="POST" action="" enctype="multipart/form-data">
            <div class="form-group">
                <label for="image">Choose Image</label>
                <input type="file" id="image" name="image" accept="image/*" required>
            </div>
            <div style="margin-top:12px;">
                <button type="submit" class="btn btn-primary">Upload</button>
                <a href="doctors_list.php" class="btn" style="background:#95a5a6; color:white; padding:8px 12px; margin-left:8px; border-radius:4px; text-decoration:none;">Cancel</a>
            </div>
        </form>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
