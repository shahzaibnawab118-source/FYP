<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireDoctorAuth();

$selectedMedicalHistoryId = isset($_GET['medical_history_id']) ? (int)$_GET['medical_history_id'] : 0;

$message = '';
$messageType = '';

// Handle referral creation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_referral'])) {
    $toDoctorId = (int)($_POST['to_doctor_id'] ?? 0);
    $medicalHistoryId = (int)($_POST['medical_history_id'] ?? 0);
    $reason = sanitize($_POST['reason'] ?? '');
    $notes = sanitize($_POST['notes'] ?? '');

    try {
        if ($toDoctorId <= 0 || $medicalHistoryId <= 0 || empty($reason)) {
            throw new Exception('Please select a medical record, choose a doctor, and provide a reason.');
        }

        $recordStmt = $pdo->prepare("SELECT user_id, appointment_id, is_referred FROM medical_history WHERE id = ? AND doctor_id = ?");
        $recordStmt->execute([$medicalHistoryId, $_SESSION['doctor_id']]);
        $medicalRecord = $recordStmt->fetch();

        if (!$medicalRecord) {
            throw new Exception('Selected medical record was not found or is not assigned to you.');
        }

        if ($medicalRecord['is_referred']) {
            throw new Exception('This medical record has already been referred.');
        }

        $userId = (int)$medicalRecord['user_id'];
        $appointmentId = (int)$medicalRecord['appointment_id'];

        if ($userId <= 0 || $appointmentId <= 0) {
            throw new Exception('The selected medical record is missing appointment or patient information.');
        }

        $stmt = $pdo->prepare("
            INSERT INTO referrals (from_doctor_id, to_doctor_id, user_id, appointment_id, medical_history_id, reason, notes)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$_SESSION['doctor_id'], $toDoctorId, $userId, $appointmentId, $medicalHistoryId, $reason, $notes]);
        $referralId = $pdo->lastInsertId();

        $stmt = $pdo->prepare("UPDATE appointments SET is_referred = 1, referral_id = ? WHERE id = ?");
        $stmt->execute([$referralId, $appointmentId]);

        $stmt = $pdo->prepare("UPDATE medical_history SET is_referred = 1, referred_to = ? WHERE id = ?");
        $stmt->execute([$toDoctorId, $medicalHistoryId]);

        $message = 'Referral created successfully';
        $messageType = 'success';
    } catch (Exception $e) {
        $message = 'Failed to create referral: ' . $e->getMessage();
        $messageType = 'error';
    }
}

// Handle referral response (accept/reject)
if (isset($_GET['action']) && isset($_GET['referral_id']) && is_numeric($_GET['referral_id'])) {
    $referralId = (int)$_GET['referral_id'];
    $action = $_GET['action'];
    
    try {
        if ($action === 'accept') {
            $stmt = $pdo->prepare("UPDATE referrals SET status = 'accepted' WHERE id = ? AND to_doctor_id = ?");
            $stmt->execute([$referralId, $_SESSION['doctor_id']]);
            $message = 'Referral accepted';
        } elseif ($action === 'reject') {
            $stmt = $pdo->prepare("UPDATE referrals SET status = 'rejected' WHERE id = ? AND to_doctor_id = ?");
            $stmt->execute([$referralId, $_SESSION['doctor_id']]);
            $message = 'Referral rejected';
        } elseif ($action === 'complete') {
            $stmt = $pdo->prepare("UPDATE referrals SET status = 'completed' WHERE id = ? AND from_doctor_id = ?");
            $stmt->execute([$referralId, $_SESSION['doctor_id']]);
            $message = 'Referral marked as completed';
        }
        $messageType = 'success';
    } catch (PDOException $e) {
        $message = 'Failed to update referral';
        $messageType = 'error';
    }
}

// Get referrals sent by this doctor
try {
    $stmt = $pdo->prepare("
        SELECT r.*, u.name as user_name, d.name as to_doctor_name, d.speciality as to_doctor_speciality 
        FROM referrals r 
        JOIN users u ON r.user_id = u.id 
        JOIN doctors d ON r.to_doctor_id = d.id 
        WHERE r.from_doctor_id = ? 
        ORDER BY r.created_at DESC
    ");
    $stmt->execute([$_SESSION['doctor_id']]);
    $sentReferrals = $stmt->fetchAll();
} catch (PDOException $e) {
    $sentReferrals = [];
}

// Get referrals received by this doctor
try {
    $stmt = $pdo->prepare("
        SELECT r.*, u.name as user_name, d.name as from_doctor_name, d.speciality as from_doctor_speciality 
        FROM referrals r 
        JOIN users u ON r.user_id = u.id 
        JOIN doctors d ON r.from_doctor_id = d.id 
        WHERE r.to_doctor_id = ? 
        ORDER BY r.created_at DESC
    ");
    $stmt->execute([$_SESSION['doctor_id']]);
    $receivedReferrals = $stmt->fetchAll();
} catch (PDOException $e) {
    $receivedReferrals = [];
}

// Get all doctors for referral dropdown
try {
    $stmt = $pdo->prepare("SELECT id, name, speciality FROM doctors WHERE id != ? AND available = 1 ORDER BY name ASC");
    $stmt->execute([$_SESSION['doctor_id']]);
    $otherDoctors = $stmt->fetchAll();
} catch (PDOException $e) {
    $otherDoctors = [];
}

// Get medical records for referral
try {
    $stmt = $pdo->prepare("
        SELECT mh.*, u.name as user_name, a.slot_date AS appointment_date, a.id AS appointment_id
        FROM medical_history mh 
        JOIN users u ON mh.user_id = u.id 
        LEFT JOIN appointments a ON mh.appointment_id = a.id 
        WHERE mh.doctor_id = ? AND mh.is_referred = 0 
        ORDER BY mh.created_at DESC
    ");
    $stmt->execute([$_SESSION['doctor_id']]);
    $medicalRecords = $stmt->fetchAll();
} catch (PDOException $e) {
    $medicalRecords = [];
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

.referrals-container {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 30px;
}

.referrals-section {
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.referrals-section h3 {
    margin-bottom: 20px;
    color: #2c3e50;
}

.referral-card {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 5px;
    margin-bottom: 15px;
}

.referral-card h4 {
    color: #2c3e50;
    margin-bottom: 10px;
}

.referral-card p {
    margin-bottom: 5px;
    color: #34495e;
}

.referral-card .label {
    font-weight: bold;
    color: #2c3e50;
}

.referral-card .actions {
    margin-top: 15px;
}

.referral-card .actions .btn {
    padding: 5px 10px;
    font-size: 12px;
    margin-right: 5px;
}

.status-badge {
    padding: 3px 8px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: 500;
}

.status-badge.pending {
    background: #fff3cd;
    color: #856404;
}

.status-badge.accepted {
    background: #d4edda;
    color: #155724;
}

.status-badge.rejected {
    background: #f8d7da;
    color: #721c24;
}

.status-badge.completed {
    background: #d1ecf1;
    color: #0c5460;
}

.create-referral-form {
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    margin-top: 30px;
}

.create-referral-form h3 {
    margin-bottom: 20px;
    color: #2c3e50;
}

.create-referral-form .form-group {
    margin-bottom: 15px;
}

.create-referral-form label {
    display: block;
    margin-bottom: 8px;
    color: #2c3e50;
    font-weight: 500;
}

.create-referral-form select,
.create-referral-form input,
.create-referral-form textarea {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 14px;
}

.create-referral-form textarea {
    resize: vertical;
    min-height: 80px;
}

.create-referral-form .btn {
    padding: 10px 20px;
    background: #2c3e50;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

.create-referral-form .btn:hover {
    background: #34495e;
}
</style>

<div class="doctor-layout">
    <aside class="doctor-sidebar">
        <h2>Doctor Panel</h2>
        <ul>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="appointments.php">My Appointments</a></li>
            <li><a href="profile.php">My Profile</a></li>
            <li><a href="medical_history.php">Medical Records</a></li>
            <li><a href="referrals.php" class="active">Referrals</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </aside>
    
    <main class="doctor-content">
        <div class="doctor-header">
            <h1>Referrals</h1>
        </div>
        
        <?php if ($message): ?>
            <div class="message <?php echo $messageType; ?>" style="margin-bottom: 20px;">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <div class="referrals-container">
            <div class="referrals-section">
                <h3>Sent Referrals</h3>
                <?php if (empty($sentReferrals)): ?>
                    <p>No referrals sent.</p>
                <?php else: ?>
                    <?php foreach ($sentReferrals as $referral): ?>
                        <div class="referral-card">
                            <h4><?php echo $referral['user_name']; ?> → Dr. <?php echo $referral['to_doctor_name']; ?> (<?php echo $referral['to_doctor_speciality']; ?>)</h4>
                            <p><span class="label">Reason:</span> <?php echo $referral['reason']; ?></p>
                            <?php if ($referral['notes']): ?>
                                <p><span class="label">Notes:</span> <?php echo $referral['notes']; ?></p>
                            <?php endif; ?>
                            <p><span class="label">Status:</span> <span class="status-badge <?php echo $referral['status']; ?>"><?php echo ucfirst($referral['status']); ?></span></p>
                            <?php if ($referral['status'] === 'accepted'): ?>
                                <div class="actions">
                                    <a href="?action=complete&referral_id=<?php echo $referral['id']; ?>" class="btn btn-success">Mark Complete</a>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            
            <div class="referrals-section">
                <h3>Received Referrals</h3>
                <?php if (empty($receivedReferrals)): ?>
                    <p>No referrals received.</p>
                <?php else: ?>
                    <?php foreach ($receivedReferrals as $referral): ?>
                        <div class="referral-card">
                            <h4><?php echo $referral['user_name']; ?> from Dr. <?php echo $referral['from_doctor_name']; ?> (<?php echo $referral['from_doctor_speciality']; ?>)</h4>
                            <p><span class="label">Reason:</span> <?php echo $referral['reason']; ?></p>
                            <?php if ($referral['notes']): ?>
                                <p><span class="label">Notes:</span> <?php echo $referral['notes']; ?></p>
                            <?php endif; ?>
                            <p><span class="label">Status:</span> <span class="status-badge <?php echo $referral['status']; ?>"><?php echo ucfirst($referral['status']); ?></span></p>
                            <?php if ($referral['status'] === 'pending'): ?>
                                <div class="actions">
                                    <a href="?action=accept&referral_id=<?php echo $referral['id']; ?>" class="btn btn-success">Accept</a>
                                    <a href="?action=reject&referral_id=<?php echo $referral['id']; ?>" class="btn btn-danger">Reject</a>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
        
        <?php if (!empty($medicalRecords) && !empty($otherDoctors)): ?>
            <div class="create-referral-form">
                <h3>Create New Referral</h3>
                <form method="POST" action="">
                    <input type="hidden" name="create_referral" value="1">
                    
                    <div class="form-group">
                        <label for="medical_history_id">Select Medical Record</label>
                        <select id="medical_history_id" name="medical_history_id" required onchange="loadRecordInfo()">
                            <option value="">Select a medical record</option>
                            <?php foreach ($medicalRecords as $record): ?>
                                <option value="<?php echo $record['id']; ?>"
                                        data-user-id="<?php echo $record['user_id']; ?>"
                                        data-appointment-id="<?php echo $record['appointment_id']; ?>"
                                        <?php echo $record['id'] === $selectedMedicalHistoryId ? 'selected' : ''; ?> >
                                    <?php echo htmlspecialchars($record['user_name']); ?> - <?php echo formatDate($record['appointment_date']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="user_id">Patient ID</label>
                        <input type="text" id="user_id" name="user_id" readonly>
                    </div>
                    
                    <div class="form-group">
                        <label for="appointment_id">Appointment ID</label>
                        <input type="text" id="appointment_id" name="appointment_id" readonly>
                    </div>
                    
                    <div class="form-group">
                        <label for="to_doctor_id">Refer To</label>
                        <select id="to_doctor_id" name="to_doctor_id" required>
                            <option value="">Select a doctor</option>
                            <?php foreach ($otherDoctors as $doc): ?>
                                <option value="<?php echo $doc['id']; ?>">
                                    <?php echo $doc['name']; ?> - <?php echo $doc['speciality']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="reason">Reason for Referral</label>
                        <textarea id="reason" name="reason" required></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="notes">Additional Notes (Optional)</label>
                        <textarea id="notes" name="notes"></textarea>
                    </div>
                    
                    <button type="submit" class="btn">Create Referral</button>
                </form>
            </div>
        <?php endif; ?>
    </main>
</div>

<script>
function loadRecordInfo() {
    const select = document.getElementById('medical_history_id');
    const selectedOption = select.options[select.selectedIndex];
    
    document.getElementById('user_id').value = selectedOption.getAttribute('data-user-id') || '';
    document.getElementById('appointment_id').value = selectedOption.getAttribute('data-appointment-id') || '';
}
window.addEventListener('DOMContentLoaded', function() {
    const selectedId = <?php echo $selectedMedicalHistoryId; ?>;
    if (selectedId) {
        const select = document.getElementById('medical_history_id');
        if (select) {
            select.value = selectedId;
            loadRecordInfo();
        }
    }
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
