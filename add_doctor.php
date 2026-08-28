<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdminAuth();

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    $speciality = sanitize($_POST['speciality']);
    $degree = sanitize($_POST['degree']);
    $experience = sanitize($_POST['experience']);
    $about = sanitize($_POST['about']);
    $fees = (float)$_POST['fees'];
    $addressLine1 = sanitize($_POST['address_line1']);
    $addressLine2 = sanitize($_POST['address_line2']);
    
    // Handle image upload
    $image = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadResult = uploadFile($_FILES['image'], DOCTOR_UPLOAD_PATH, ALLOWED_IMAGE_TYPES);
        if ($uploadResult['success']) {
            $image = $uploadResult['filename'];
        } else {
            $message = $uploadResult['message'];
            $messageType = 'error';
        }
    } else {
        $message = 'Please upload a doctor image';
        $messageType = 'error';
    }
    
    if (empty($message)) {
        try {
            $hashedPassword = hashPassword($password);
            $stmt = $pdo->prepare("
                INSERT INTO doctors (name, email, password, image, speciality, degree, experience, about, fees, address_line1, address_line2, available)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1)
            ");
            $stmt->execute([$name, $email, $hashedPassword, $image, $speciality, $degree, $experience, $about, $fees, $addressLine1, $addressLine2]);
            
            $message = 'Doctor added successfully';
            $messageType = 'success';
        } catch (PDOException $e) {
            $message = 'Failed to add doctor: ' . $e->getMessage();
            $messageType = 'error';
        }
    }
}
?>

<style>
.admin-layout {
    display: flex;
    min-height: 100vh;
}

.admin-sidebar {
    width: 250px;
    background: #2c3e50;
    color: white;
    padding: 20px;
}

.admin-sidebar h2 {
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 1px solid #34495e;
}

.admin-sidebar ul {
    list-style: none;
}

.admin-sidebar li {
    margin-bottom: 10px;
}

.admin-sidebar a {
    color: #ecf0f1;
    text-decoration: none;
    padding: 10px 15px;
    display: block;
    border-radius: 5px;
    transition: background 0.3s;
}

.admin-sidebar a:hover,
.admin-sidebar a.active {
    background: #34495e;
}

.admin-content {
    flex: 1;
    padding: 30px;
    background: #ecf0f1;
}

.admin-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
}

.admin-header h1 {
    color: #2c3e50;
}

.add-doctor-form {
    background: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.add-doctor-form .form-group {
    margin-bottom: 20px;
}

.add-doctor-form label {
    display: block;
    margin-bottom: 8px;
    color: #2c3e50;
    font-weight: 500;
}

.add-doctor-form input,
.add-doctor-form select,
.add-doctor-form textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 16px;
}

.add-doctor-form textarea {
    resize: vertical;
    min-height: 100px;
}

.add-doctor-form .btn {
    padding: 12px 30px;
    background: #2c3e50;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
}

.add-doctor-form .btn:hover {
    background: #34495e;
}
</style>

<div class="admin-layout">
    <aside class="admin-sidebar">
        <h2>Admin Panel</h2>
        <ul>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="add_doctor.php" class="active">Add Doctor</a></li>
            <li><a href="doctors_list.php">Doctors List</a></li>
            <li><a href="messages.php">Messages</a></li>
            <li><a href="appointments.php">All Appointments</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </aside>
    
    <main class="admin-content">
        <div class="admin-header">
            <h1>Add New Doctor</h1>
        </div>
        
        <?php if ($message): ?>
            <div class="message <?php echo $messageType; ?>" style="margin-bottom: 20px;">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <div class="add-doctor-form">
            <form method="POST" action="" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="name">Doctor Name</label>
                    <input type="text" id="name" name="name" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required minlength="8">
                </div>
                
                <div class="form-group">
                    <label for="speciality">Speciality</label>
                    <select id="speciality" name="speciality" required>
                        <option value="">Select Speciality</option>
                        <option value="General Physician">General Physician</option>
                        <option value="Cardiologist">Cardiologist</option>
                        <option value="Dermatologist">Dermatologist</option>
                        <option value="Pediatrician">Pediatrician</option>
                        <option value="Neurologist">Neurologist</option>
                        <option value="Gastroenterologist">Gastroenterologist</option>
                        <option value="Orthopedic">Orthopedic</option>
                        <option value="Gynecologist">Gynecologist</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="degree">Degree</label>
                    <input type="text" id="degree" name="degree" required>
                </div>
                
                <div class="form-group">
                    <label for="experience">Experience</label>
                    <input type="text" id="experience" name="experience" required placeholder="e.g., 5 years">
                </div>
                
                <div class="form-group">
                    <label for="about">About</label>
                    <textarea id="about" name="about" required></textarea>
                </div>
                
                <div class="form-group">
                    <label for="fees">Consultation Fees (PKR)</label>
                    <input type="number" id="fees" name="fees" required min="0" step="0.01">
                </div>
                
                <div class="form-group">
                    <label for="address_line1">Address Line 1</label>
                    <input type="text" id="address_line1" name="address_line1" required>
                </div>
                
                <div class="form-group">
                    <label for="address_line2">Address Line 2</label>
                    <input type="text" id="address_line2" name="address_line2" required>
                </div>
                
                <div class="form-group">
                    <label for="image">Doctor Image</label>
                    <input type="file" id="image" name="image" accept="image/*" required>
                </div>
                
                <button type="submit" class="btn">Add Doctor</button>
                <a href="dashboard.php" class="btn" style="background: #95a5a6; margin-left: 10px;">Cancel</a>
            </form>
        </div>
    </main>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
