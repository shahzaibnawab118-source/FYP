<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdminAuth();

$message = '';
$messageType = '';

// Retrieve any flash message set in session (e.g., after redirects)
$sessionMsg = getSessionMessage();
if ($sessionMsg) {
    $message = $sessionMsg['message'];
    $messageType = $sessionMsg['type'] ?? 'info';
}

// Handle availability toggle
if (isset($_GET['toggle']) && is_numeric($_GET['toggle'])) {
    $doctorId = (int)$_GET['toggle'];
    
    try {
        $stmt = $pdo->prepare("UPDATE doctors SET available = NOT available WHERE id = ?");
        $stmt->execute([$doctorId]);
        
        $message = 'Doctor availability updated';
        $messageType = 'success';
    } catch (PDOException $e) {
        $message = 'Failed to update availability';
        $messageType = 'error';
    }
}

// Get all doctors
try {
    $stmt = $pdo->query("SELECT * FROM doctors ORDER BY created_at DESC");
    $doctors = $stmt->fetchAll();
} catch (PDOException $e) {
    $doctors = [];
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

.doctors-table {
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.doctors-table table {
    width: 100%;
}

.doctors-table th,
.doctors-table td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #ecf0f1;
}

.doctors-table th {
    background: #f8f9fa;
    color: #2c3e50;
}

.doctors-table .doctor-info {
    display: flex;
    align-items: center;
    gap: 15px;
}

.doctors-table .doctor-info img {
    width: 50px;
    height: 50px;
    object-fit: cover;
    border-radius: 50%;
}

.doctors-table td,
.doctors-table th {
    vertical-align: middle;
}

.doctors-table .action-buttons {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    align-items: center;
}

.doctors-table .action-buttons .btn {
    padding: 0.5rem 0.8rem;
    font-size: 0.85rem;
    white-space: nowrap;
}

.status-badge {
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 500;
}

.status-badge.available {
    background: #d4edda;
    color: #155724;
}

.status-badge.unavailable {
    background: #f8d7da;
    color: #721c24;
}
</style>

<div class="admin-layout">
    <aside class="admin-sidebar">
        <h2>Admin Panel</h2>
        <ul>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="add_doctor.php">Add Doctor</a></li>
            <li><a href="doctors_list.php" class="active">Doctors List</a></li>
            <li><a href="messages.php">Messages</a></li>
            <li><a href="appointments.php">All Appointments</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </aside>
    
    <main class="admin-content">
        <div class="admin-header">
            <h1>Doctors List</h1>
            <a href="add_doctor.php" class="btn btn-primary">Add New Doctor</a>
        </div>
        
        <?php if ($message): ?>
            <div class="message <?php echo $messageType; ?>" style="margin-bottom: 20px;">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <div class="doctors-table">
            <?php if (empty($doctors)): ?>
                <p>No doctors found. <a href="add_doctor.php">Add a doctor</a></p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Doctor</th>
                            <th>Speciality</th>
                            <th>Degree</th>
                            <th>Experience</th>
                            <th>Fees</th>
                            <th>Availability</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($doctors as $doctor): ?>
                            <tr>
                                <td>
                                    <div class="doctor-info">
                                        <img src="<?php echo BASE_URL; ?>/uploads/doctors/<?php echo $doctor['image']; ?>" alt="<?php echo $doctor['name']; ?>" onerror="this.onerror=null; this.src='<?php echo BASE_URL; ?>/assets/images/<?php echo $doctor['image']; ?>'; setTimeout(()=>{ if(this.complete && this.naturalWidth===0){ this.src='<?php echo BASE_URL; ?>/assets/images/profile_pic.png'; } }, 30);">
                                        <div>
                                            <strong><?php echo $doctor['name']; ?></strong><br>
                                            <small><?php echo $doctor['email']; ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td><?php echo $doctor['speciality']; ?></td>
                                <td><?php echo $doctor['degree']; ?></td>
                                <td><?php echo $doctor['experience']; ?></td>
                                <td>PKR <?php echo number_format($doctor['fees'], 2); ?></td>
                                <td>
                                    <span class="status-badge <?php echo $doctor['available'] ? 'available' : 'unavailable'; ?>">
                                        <?php echo $doctor['available'] ? 'Available' : 'Unavailable'; ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="?toggle=<?php echo $doctor['id']; ?>" class="btn btn-secondary btn-sm">
                                            <?php echo $doctor['available'] ? 'Disable' : 'Enable'; ?>
                                        </a>
                                        <a href="upload_doctor_image.php?id=<?php echo $doctor['id']; ?>" class="btn btn-primary btn-sm">Upload Image</a>
                                        <a href="reset_doctor_password.php?id=<?php echo $doctor['id']; ?>" class="btn btn-secondary btn-sm">Reset Password</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </main>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
