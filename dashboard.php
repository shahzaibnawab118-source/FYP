<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireDoctorAuth();

// Get dashboard statistics
try {
    // Today's appointments
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM appointments WHERE doctor_id = ? AND slot_date = CURDATE() AND cancelled = 0");
    $stmt->execute([$_SESSION['doctor_id']]);
    $todayAppointments = $stmt->fetch()['total'];
    
    // Total appointments
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM appointments WHERE doctor_id = ?");
    $stmt->execute([$_SESSION['doctor_id']]);
    $totalAppointments = $stmt->fetch()['total'];
    
    // Total patients
    $stmt = $pdo->prepare("SELECT COUNT(DISTINCT user_id) as total FROM appointments WHERE doctor_id = ?");
    $stmt->execute([$_SESSION['doctor_id']]);
    $totalPatients = $stmt->fetch()['total'];
    
    // Total earnings
    $stmt = $pdo->prepare("SELECT SUM(amount) as total FROM appointments WHERE doctor_id = ? AND payment = 1 AND cancelled = 0");
    $stmt->execute([$_SESSION['doctor_id']]);
    $totalEarnings = $stmt->fetch()['total'] ?? 0;
    
    // Today's appointments list
    $stmt = $pdo->prepare("
        SELECT a.*, u.name as user_name, u.phone as user_phone 
        FROM appointments a 
        JOIN users u ON a.user_id = u.id 
        WHERE a.doctor_id = ? AND a.slot_date = CURDATE() AND a.cancelled = 0 
        ORDER BY a.slot_time ASC
    ");
    $stmt->execute([$_SESSION['doctor_id']]);
    $todayAppointmentsList = $stmt->fetchAll();
} catch (PDOException $e) {
    $todayAppointments = 0;
    $totalAppointments = 0;
    $totalPatients = 0;
    $totalEarnings = 0;
    $todayAppointmentsList = [];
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

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.stat-card h3 {
    color: #7f8c8d;
    font-size: 14px;
    margin-bottom: 10px;
}

.stat-card .number {
    font-size: 32px;
    font-weight: bold;
    color: #2c3e50;
}

.today-appointments {
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.today-appointments h2 {
    margin-bottom: 20px;
    color: #2c3e50;
}

.today-appointments table {
    width: 100%;
}

.today-appointments th,
.today-appointments td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #ecf0f1;
}

.today-appointments th {
    background: #f8f9fa;
    color: #2c3e50;
}
</style>

<div class="doctor-layout">
    <aside class="doctor-sidebar">
        <h2>Doctor Panel</h2>
        <ul>
            <li><a href="dashboard.php" class="active">Dashboard</a></li>
            <li><a href="appointments.php">My Appointments</a></li>
            <li><a href="profile.php">My Profile</a></li>
            <li><a href="medical_history.php">Medical Records</a></li>
            <li><a href="referrals.php">Referrals</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </aside>
    
    <main class="doctor-content">
        <div class="doctor-header">
            <h1>Dashboard</h1>
            <p>Welcome, Dr. <?php echo $_SESSION['doctor_name']; ?></p>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <h3>Today's Appointments</h3>
                <div class="number"><?php echo $todayAppointments; ?></div>
            </div>
            <div class="stat-card">
                <h3>Total Appointments</h3>
                <div class="number"><?php echo $totalAppointments; ?></div>
            </div>
            <div class="stat-card">
                <h3>Total Patients</h3>
                <div class="number"><?php echo $totalPatients; ?></div>
            </div>
            <div class="stat-card">
                <h3>Total Earnings</h3>
                <div class="number">PKR <?php echo number_format($totalEarnings, 2); ?></div>
            </div>
        </div>
        
        <div class="today-appointments">
            <h2>Today's Appointments</h2>
            <?php if (empty($todayAppointmentsList)): ?>
                <p>No appointments scheduled for today.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Patient</th>
                            <th>Phone</th>
                            <th>Time</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($todayAppointmentsList as $appointment): ?>
                            <tr>
                                <td><?php echo $appointment['user_name']; ?></td>
                                <td><?php echo $appointment['user_phone']; ?></td>
                                <td><?php echo formatTime($appointment['slot_time']); ?></td>
                                <td>
                                    <span class="status <?php echo $appointment['is_completed'] ? 'completed' : 'confirmed'; ?>">
                                        <?php echo $appointment['is_completed'] ? 'Completed' : 'Pending'; ?>
                                    </span>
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
