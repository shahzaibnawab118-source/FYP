<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireDoctorAuth();

$message = '';
$messageType = '';

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $experience = sanitize($_POST['experience']);
    $about = sanitize($_POST['about']);
    $fees = (float)$_POST['fees'];
    $addressLine1 = sanitize($_POST['address_line1']);
    $addressLine2 = sanitize($_POST['address_line2']);
    
    $data = [
        'name' => $name,
        'experience' => $experience,
        'about' => $about,
        'fees' => $fees,
        'address_line1' => $addressLine1,
        'address_line2' => $addressLine2
    ];
    
    // Handle image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadResult = uploadFile($_FILES['image'], DOCTOR_UPLOAD_PATH, ALLOWED_IMAGE_TYPES);
        if ($uploadResult['success']) {
            $data['image'] = $uploadResult['filename'];
        } else {
            $message = $uploadResult['message'];
            $messageType = 'error';
        }
    }
    
    if (empty($message)) {
        $result = updateDoctorProfile($_SESSION['doctor_id'], $data, $pdo);
        
        if ($result['success']) {
            $message = $result['message'];
            $messageType = 'success';
            $_SESSION['doctor_name'] = $name;
        } else {
            $message = $result['message'];
            $messageType = 'error';
        }
    }
}

// Get doctor profile
$doctor = getDoctorProfile($_SESSION['doctor_id'], $pdo);
?>

<style>
.doctor-layout {
    display: flex;
    min-height: 100vh;
}

.doctor-sidebar {
    width: 250px;
    background: #2c3e50;
    color: white;
    padding: 20px;
}

.doctor-sidebar h2 {
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 1px solid #34495e;
}

.doctor-sidebar ul {
    list-style: none;
}

.doctor-sidebar li {
    margin-bottom: 10px;
}

.doctor-sidebar a {
    color: #ecf0f1;
    text-decoration: none;
    padding: 10px 15px;
    display: block;
    border-radius: 5px;
    transition: background 0.3s;
}

.doctor-sidebar a:hover,
.doctor-sidebar a.active {
    background: #34495e;
}

.doctor-content {
    flex: 1;
    padding: 30px;
    background: #ecf0f1;
}

.doctor-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
}

.doctor-header h1 {
    color: #2c3e50;
}

.profile-container {
    display: grid;
    grid-template-columns: 1fr 2fr;
    gap: 30px;
}

.profile-card {
    background: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    text-align: center;
}

.profile-card img {
    width: 150px;
    height: 150px;
    object-fit: cover;
    border-radius: 50%;
    margin-bottom: 20px;
    display: block;
    background: #f0f0f0;
}

.profile-card h2 {
    color: #2c3e50;
    margin-bottom: 10px;
}

.profile-card p {
    color: #7f8c8d;
    margin-bottom: 5px;
}

.profile-form {
    background: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.profile-form .form-group {
    margin-bottom: 20px;
}

.profile-form label {
    display: block;
    margin-bottom: 8px;
    color: #2c3e50;
    font-weight: 500;
}

.profile-form input,
.profile-form textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 16px;
}

.profile-form textarea {
    resize: vertical;
    min-height: 100px;
}

.profile-form .btn {
    padding: 12px 30px;
    background: #2c3e50;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
}

.profile-form .btn:hover {
    background: #34495e;
}
</style>

<div class="doctor-layout">
    <aside class="doctor-sidebar">
        <h2>Doctor Panel</h2>
        <ul>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="appointments.php">My Appointments</a></li>
            <li><a href="profile.php" class="active">My Profile</a></li>
            <li><a href="medical_history.php">Medical Records</a></li>
            <li><a href="referrals.php">Referrals</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </aside>
    
    <main class="doctor-content">
        <div class="doctor-header">
            <h1>My Profile</h1>
        </div>
        
        <?php if ($message): ?>
            <div class="message <?php echo $messageType; ?>" style="margin-bottom: 20px;">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <div class="profile-container">
            <div class="profile-card">
                <img src="<?php echo BASE_URL; ?>/uploads/doctors/<?php echo $doctor['image']; ?>" alt="Profile" onerror="this.src='<?php echo BASE_URL; ?>/assets/images/default-doctor.png'">
                <h2><?php echo $doctor['name']; ?></h2>
                <p><?php echo $doctor['speciality']; ?></p>
                <p><?php echo $doctor['degree']; ?></p>
                <p><strong>Email:</strong> <?php echo $doctor['email']; ?></p>
                <p><strong>Experience:</strong> <?php echo $doctor['experience']; ?></p>
                <p><strong>Fees:</strong> PKR <?php echo number_format($doctor['fees'], 2); ?></p>
                <p><strong>Availability:</strong> <?php echo $doctor['available'] ? 'Available' : 'Unavailable'; ?></p>
            </div>
            
            <div class="profile-form">
                <form method="POST" action="" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" id="name" name="name" value="<?php echo $doctor['name']; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="experience">Experience</label>
                        <input type="text" id="experience" name="experience" value="<?php echo $doctor['experience']; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="about">About</label>
                        <textarea id="about" name="about" required><?php echo $doctor['about']; ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="fees">Consultation Fees (PKR)</label>
                        <input type="number" id="fees" name="fees" value="<?php echo $doctor['fees']; ?>" required min="0" step="0.01">
                    </div>
                    
                    <div class="form-group">
                        <label for="address_line1">Address Line 1</label>
                        <input type="text" id="address_line1" name="address_line1" value="<?php echo $doctor['address_line1']; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="address_line2">Address Line 2</label>
                        <input type="text" id="address_line2" name="address_line2" value="<?php echo $doctor['address_line2']; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="image">Profile Image</label>
                        <input type="file" id="image" name="image" accept="image/*">
                        <small>Leave empty to keep current image</small>
                    </div>
                    
                    <button type="submit" class="btn">Update Profile</button>
                </form>
            </div>
        </div>
    </main>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
