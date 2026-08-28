<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireUserAuth();

$medicalHistoryId = 0;
if (isset($_GET['medical_history_id'])) {
    $medicalHistoryId = (int)$_GET['medical_history_id'];
} elseif (isset($_POST['medical_history_id'])) {
    $medicalHistoryId = (int)$_POST['medical_history_id'];
}
$message = '';
$messageType = '';

// Verify medical history belongs to user
try {
    $stmt = $pdo->prepare("SELECT * FROM medical_history WHERE id = ? AND user_id = ?");
    $stmt->execute([$medicalHistoryId, $_SESSION['user_id']]);
    $medicalHistory = $stmt->fetch();
} catch (PDOException $e) {
    $medicalHistory = null;
}

if (!$medicalHistory) {
    redirect(BASE_URL . '/patient/medical_history.php', 'Medical history not found', 'error');
}

// Handle file upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['document'])) {
    $file = $_FILES['document'];
    
    // Validate file
    $allowedTypes = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png', 'txt'];
    $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    if (!in_array($fileExt, $allowedTypes)) {
        $message = 'Invalid file type. Allowed types: PDF, DOC, DOCX, JPG, JPEG, PNG, TXT';
        $messageType = 'error';
    } elseif ($file['size'] > 5 * 1024 * 1024) { // 5MB limit
        $message = 'File size too large. Maximum size is 5MB';
        $messageType = 'error';
    } else {
        // Create upload directory if it doesn't exist
        $uploadDir = DOCUMENT_UPLOAD_PATH . date('Y/m/');
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        // Generate unique filename
        $fileName = uniqid() . '_' . time() . '.' . $fileExt;
        $filePath = $uploadDir . $fileName;
        
        // Move uploaded file
        if (move_uploaded_file($file['tmp_name'], $filePath)) {
            try {
                $stmt = $pdo->prepare("INSERT INTO medical_attachments (medical_history_id, file_name, file_path, file_type) VALUES (?, ?, ?, ?)");
                $stmt->execute([
                    $medicalHistoryId,
                    $fileName,
                    date('Y/m/') . $fileName,
                    $fileExt
                ]);
                
                redirect(BASE_URL . '/patient/medical_history.php', 'Document uploaded successfully', 'success');
            } catch (PDOException $e) {
                $message = 'Failed to save document record: ' . $e->getMessage();
                $messageType = 'error';
            }
        } else {
            $message = 'Failed to upload file';
            $messageType = 'error';
        }
    }
}
?>

<nav class="navbar">
    <div class="container">
        <a href="<?php echo BASE_URL; ?>/patient/index.php" class="logo">Prescripto</a>
        <ul class="nav-links">
            <li><a href="<?php echo BASE_URL; ?>/patient/index.php">Home</a></li>
            <li><a href="<?php echo BASE_URL; ?>/patient/doctors.php">All Doctors</a></li>
            <li><a href="<?php echo BASE_URL; ?>/patient/about.php">About</a></li>
            <li><a href="<?php echo BASE_URL; ?>/patient/contact.php">Contact</a></li>
        </ul>
        <div class="nav-buttons">
            <div class="user-dropdown">
                <img src="<?php echo BASE_URL; ?>/uploads/patients/<?php echo $_SESSION['user_image'] ?? 'default-patient.png'; ?>" alt="Profile" class="user-avatar">
                <img src="<?php echo BASE_URL; ?>/assets/images/dropdown_icon.svg" alt="Dropdown" class="dropdown-icon">
                <div class="dropdown-menu">
                    <a href="<?php echo BASE_URL; ?>/patient/my_profile.php">My profile</a>
                    <a href="<?php echo BASE_URL; ?>/patient/my_appointments.php">My Appointments</a>
                    <a href="<?php echo BASE_URL; ?>/patient/medical_history.php">My Medical History</a>
                    <a href="<?php echo BASE_URL; ?>/patient/logout.php">Logout</a>
                </div>
            </div>
        </div>
    </div>
</nav>

<div class="container" style="padding: 4rem 0;">
    <div class="form-container">
        <h2 class="text-center mb-20">Upload Document</h2>
        
        <?php if ($message): ?>
            <div class="message <?php echo $messageType; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="" enctype="multipart/form-data">
            <div class="form-group">
                <label for="document">Select Document</label>
                <input type="file" id="document" name="document" required accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.txt">
                <small>Allowed file types: PDF, DOC, DOCX, JPG, JPEG, PNG, TXT (Max 5MB)</small>
            </div>
            
            <button type="submit" class="btn btn-primary">Upload Document</button>
            <a href="<?php echo BASE_URL; ?>/patient/medical_history.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
