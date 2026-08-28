<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireDoctorAuth();

$message = '';
$messageType = '';

// Handle appointment completion
if (isset($_GET['complete']) && is_numeric($_GET['complete'])) {
    $appointmentId = (int)$_GET['complete'];
    
    try {
        $stmt = $pdo->prepare("UPDATE appointments SET is_completed = 1 WHERE id = ? AND doctor_id = ?");
        $stmt->execute([$appointmentId, $_SESSION['doctor_id']]);
        
        $message = 'Appointment marked as completed';
        $messageType = 'success';
    } catch (PDOException $e) {
        $message = 'Failed to complete appointment';
        $messageType = 'error';
    }
}

// Handle appointment cancellation
if (isset($_GET['cancel']) && is_numeric($_GET['cancel'])) {
    $appointmentId = (int)$_GET['cancel'];
    
    try {
        $stmt = $pdo->prepare("UPDATE appointments SET cancelled = 1 WHERE id = ? AND doctor_id = ?");
        $stmt->execute([$appointmentId, $_SESSION['doctor_id']]);
        
        $message = 'Appointment cancelled successfully';
        $messageType = 'success';
    } catch (PDOException $e) {
        $message = 'Failed to cancel appointment';
        $messageType = 'error';
    }
}

// Get doctor appointments
try {
    $stmt = $pdo->prepare("
        SELECT a.*, u.name as user_name, u.phone as user_phone, u.email as user_email 
        FROM appointments a 
        JOIN users u ON a.user_id = u.id 
        WHERE a.doctor_id = ? 
        ORDER BY a.slot_date DESC, a.slot_time DESC
    ");
    $stmt->execute([$_SESSION['doctor_id']]);
    $appointments = $stmt->fetchAll();
} catch (PDOException $e) {
    $appointments = [];
}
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

.appointments-table {
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.appointments-table table {
    width: 100%;
}

.appointments-table th,
.appointments-table td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #ecf0f1;
}

.appointments-table th {
    background: #f8f9fa;
    color: #2c3e50;
}
</style>

<div class="doctor-layout">
    <aside class="doctor-sidebar">
        <h2>Doctor Panel</h2>
        <ul>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="appointments.php" class="active">My Appointments</a></li>
            <li><a href="profile.php">My Profile</a></li>
            <li><a href="medical_history.php">Medical Records</a></li>
            <li><a href="referrals.php">Referrals</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </aside>
    
    <main class="doctor-content">
        <div class="doctor-header">
            <h1>My Appointments</h1>
        </div>
        
        <?php if ($message): ?>
            <div class="message <?php echo $messageType; ?>" style="margin-bottom: 20px;">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <div class="appointments-table">
            <?php if (empty($appointments)): ?>
                <p>No appointments found.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Patient</th>
                            <th>Contact</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($appointments as $appointment): ?>
                            <tr>
                                <td>
                                    <strong><?php echo $appointment['user_name']; ?></strong><br>
                                    <small><?php echo $appointment['user_email']; ?></small>
                                </td>
                                <td><?php echo $appointment['user_phone']; ?></td>
                                <td><?php echo formatDate($appointment['slot_date']); ?></td>
                                <td><?php echo formatTime($appointment['slot_time']); ?></td>
                                <td>PKR <?php echo number_format($appointment['amount'], 2); ?></td>
                                <td>
                                    <span class="status <?php echo $appointment['cancelled'] ? 'cancelled' : ($appointment['is_completed'] ? 'completed' : 'confirmed'); ?>">
                                        <?php echo $appointment['cancelled'] ? 'Cancelled' : ($appointment['is_completed'] ? 'Completed' : 'Confirmed'); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if (!$appointment['cancelled'] && !$appointment['is_completed']): ?>
                                        <a href="?complete=<?php echo $appointment['id']; ?>" class="btn btn-success" style="padding: 5px 10px; font-size: 12px;">Complete</a>
                                        <a href="?cancel=<?php echo $appointment['id']; ?>" class="btn btn-danger" style="padding: 5px 10px; font-size: 12px;" onclick="return confirm('Are you sure you want to cancel this appointment?');">Cancel</a>
                                    <?php endif; ?>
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
