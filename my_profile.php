<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireUserAuth();

$message = '';
$messageType = '';

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $phone = sanitize($_POST['phone']);
    $addressLine1 = sanitize($_POST['address_line1']);
    $addressLine2 = sanitize($_POST['address_line2']);
    $gender = sanitize($_POST['gender']);
    $dob = sanitize($_POST['dob']);
    
    $data = [
        'name' => $name,
        'phone' => $phone,
        'address_line1' => $addressLine1,
        'address_line2' => $addressLine2,
        'gender' => $gender,
        'dob' => $dob
    ];
    
    // Handle image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadResult = uploadFile($_FILES['image'], PATIENT_UPLOAD_PATH, ALLOWED_IMAGE_TYPES);
        if ($uploadResult['success']) {
            $data['image'] = $uploadResult['filename'];
        } else {
            $message = $uploadResult['message'];
            $messageType = 'error';
        }
    }
    
    if (empty($message)) {
        $result = updateUserProfile($_SESSION['user_id'], $data, $pdo);
        
        if ($result['success']) {
            $message = $result['message'];
            $messageType = 'success';
            $_SESSION['user_name'] = $name;
        } else {
            $message = $result['message'];
            $messageType = 'error';
        }
    }
}

// Get user profile
$user = null;
$userId = $_SESSION['user_id'] ?? null;

if (!$userId) {
    redirect(BASE_URL . '/patient/login.php', 'Please login first', 'error');
}

try {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$user) {
        // User not found in database - this might be a session issue
        error_log("User ID $userId not found in database");
        $message = 'User not found in database. Please register again.';
        $messageType = 'error';
        
        // Clear session and redirect
        session_unset();
        session_destroy();
        redirect(BASE_URL . '/patient/login.php', 'Session expired. Please login again.', 'error');
    }
} catch (PDOException $e) {
    error_log("Database error in my_profile.php: " . $e->getMessage());
    $message = 'Database error: ' . $e->getMessage();
    $messageType = 'error';
    $user = null;
}

// Ensure user is an array even if there was an error
if (!is_array($user)) {
    $user = [
        'name' => $_SESSION['user_name'] ?? 'User',
        'email' => $_SESSION['user_email'] ?? '',
        'phone' => '',
        'address_line1' => '',
        'address_line2' => '',
        'gender' => 'other',
        'dob' => '',
        'image' => 'default_patient.png'
    ];
}
?>

<nav class="navbar">
    <div class="container">
        <a href="<?php echo BASE_URL; ?>/patient/index.php" class="logo">
            <img src="<?php echo BASE_URL; ?>/assets/images/logo.svg" alt="Prescripto" onerror="this.style.display='none'; this.parentNode.textContent='Prescripto';">
        </a>
        <ul class="nav-links">
            <li><a href="<?php echo BASE_URL; ?>/patient/index.php">Home</a></li>
            <li><a href="<?php echo BASE_URL; ?>/patient/doctors.php">Doctors</a></li>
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

<div class="container" style="padding: 3rem 20px;">
    <div class="text-center mb-12">
        <h1 style="font-size: 2.5rem; font-weight: 700; color: var(--text-dark); margin-bottom: 0.5rem;">My Profile</h1>
        <p style="color: var(--text-light); font-size: 1.1rem;">Manage your personal information</p>
    </div>
    
    <?php if ($message): ?>
        <div class="message <?php echo $messageType; ?>" style="max-width: 600px; margin: 0 auto 2rem;">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>
    
    <div class="grid grid-2" style="gap: 2rem;">
        <div class="card text-center" style="background: linear-gradient(135deg, #EFF6FF 0%, #DBEAFE 100%); border: 1px solid #BFDBFE;">
            <div style="position: relative; display: inline-block; margin-bottom: 1.5rem; width: 180px; height: 180px;">
                <img src="<?php echo BASE_URL; ?>/uploads/patients/<?php echo $user['image']; ?>" alt="Profile" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%; border: 4px solid white; box-shadow: 0 8px 24px rgba(95, 111, 255, 0.2); display: block; background: #f0f0f0;" onerror="this.src='<?php echo BASE_URL; ?>/assets/images/default-patient.png'">
                <div style="position: absolute; bottom: 0; right: 0; background: var(--primary-color); color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; border: 3px solid white;">👤</div>
            </div>
            <h3 style="font-size: 1.5rem; color: var(--text-dark); margin-bottom: 0.5rem;"><?php echo $user['name']; ?></h3>
            <p style="color: var(--text-light); margin-bottom: 1rem;"><?php echo $user['email']; ?></p>
            <div style="display: flex; justify-content: center; gap: 1rem; flex-wrap: wrap;">
                <a href="<?php echo BASE_URL; ?>/patient/my_appointments.php" class="btn btn-secondary" style="font-size: 0.875rem;">My Appointments</a>
                <a href="<?php echo BASE_URL; ?>/patient/medical_history.php" class="btn btn-secondary" style="font-size: 0.875rem;">Medical History</a>
            </div>
        </div>
        
        <div class="form-container" style="margin: 0; max-width: 100%; background: white;">
            <h2 style="color: var(--primary-color); margin-bottom: 1.5rem; font-size: 1.75rem; text-align: center;">Edit Profile</h2>
            <form method="POST" action="" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" value="<?php echo $user['name']; ?>" required placeholder="John Doe">
                </div>
                
                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" value="<?php echo $user['phone']; ?>" placeholder="+1 234 567 890">
                </div>
                
                <div class="grid grid-2" style="gap: 1rem;">
                    <div class="form-group">
                        <label for="address_line1">Address Line 1</label>
                        <input type="text" id="address_line1" name="address_line1" value="<?php echo $user['address_line1']; ?>" placeholder="Street Address">
                    </div>
                    
                    <div class="form-group">
                        <label for="address_line2">Address Line 2</label>
                        <input type="text" id="address_line2" name="address_line2" value="<?php echo $user['address_line2']; ?>" placeholder="Apt, Suite, etc.">
                    </div>
                </div>
                
                <div class="grid grid-2" style="gap: 1rem;">
                    <div class="form-group">
                        <label for="gender">Gender</label>
                        <select id="gender" name="gender">
                            <option value="male" <?php echo $user['gender'] === 'male' ? 'selected' : ''; ?>>Male</option>
                            <option value="female" <?php echo $user['gender'] === 'female' ? 'selected' : ''; ?>>Female</option>
                            <option value="other" <?php echo $user['gender'] === 'other' ? 'selected' : ''; ?>>Other</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="dob">Date of Birth</label>
                        <input type="date" id="dob" name="dob" value="<?php echo $user['dob']; ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="image">Profile Image</label>
                    <div style="position: relative;">
                        <input type="file" id="image" name="image" accept="image/*" style="padding-left: 120px;">
                        <div style="position: absolute; left: 0; top: 50%; transform: translateY(-50%); background: linear-gradient(135deg, var(--primary-color) 0%, #4a5fd9 100%); color: white; padding: 0.5rem 1rem; border-radius: 0.5rem; font-size: 0.875rem; cursor: pointer;">📷 Choose File</div>
                    </div>
                    <small style="color: var(--text-light);">Leave empty to keep current image</small>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%;">Update Profile</button>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
