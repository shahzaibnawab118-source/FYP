<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireUserAuth();

// Get user's medical history with attachments
try {
    $stmt = $pdo->prepare("
        SELECT mh.*, d.name as doctor_name, d.speciality, a.slot_date as appointment_date 
        FROM medical_history mh 
        JOIN doctors d ON mh.doctor_id = d.id 
        JOIN appointments a ON mh.appointment_id = a.id 
        WHERE mh.user_id = ? 
        ORDER BY mh.created_at DESC
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $medicalHistory = $stmt->fetchAll();
    
    // Get attachments for each medical history record
    foreach ($medicalHistory as &$record) {
        $stmt = $pdo->prepare("SELECT * FROM medical_attachments WHERE medical_history_id = ? ORDER BY uploaded_at DESC");
        $stmt->execute([$record['id']]);
        $record['attachments'] = $stmt->fetchAll();
    }
} catch (PDOException $e) {
    $medicalHistory = [];
}
?>

<nav class="navbar">
    <div class="container">
        <a href="<?php echo BASE_URL; ?>/patient/index.php" class="logo">
            <img src="<?php echo BASE_URL; ?>/assets/images/logo.svg" alt="Prescripto" onerror="this.style.display='none'; this.parentNode.textContent='Prescripto';">
        </a>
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

<div class="max-w-4xl mx-auto py-8">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-semibold text-gray-800">My Medical History</h2>
        </div>

        <?php if (empty($medicalHistory)): ?>
            <div class="text-center py-8">
                <p class="text-gray-500">No medical records found</p>
                <p class="text-sm text-gray-400 mt-2">Your medical history will appear here after appointments.</p>
                <a href="<?php echo BASE_URL; ?>/patient/doctors.php" class="btn btn-primary mt-6 inline-block px-6 py-3 rounded-full" style="background-color: #4f46e5; color: #fff;">Browse Doctors to Book Appointment</a>
            </div>
        <?php else: ?>
            <div class="space-y-4">
                <?php foreach ($medicalHistory as $record): ?>
                    <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                        <div class="flex justify-between items-start mb-3">
                            <div>
                                <h3 class="font-semibold text-lg text-gray-800"><?php echo $record['diagnosis']; ?></h3>
                                <p class="text-sm text-gray-500"><?php echo formatDate($record['appointment_date']); ?></p>
                            </div>
                            <?php if ($record['is_referred']): ?>
                                <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-medium">
                                    Referred to Specialist
                                </span>
                            <?php endif; ?>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                            <div class="bg-gray-50 p-3 rounded">
                                <p class="text-gray-600 font-medium mb-1">Symptoms</p>
                                <p class="text-gray-800"><?php echo $record['symptoms']; ?></p>
                            </div>
                            <div class="bg-gray-50 p-3 rounded">
                                <p class="text-gray-600 font-medium mb-1">Prescription</p>
                                <p class="text-gray-800"><?php echo $record['prescription']; ?></p>
                            </div>
                            <?php if ($record['notes']): ?>
                                <div class="md:col-span-2 bg-gray-50 p-3 rounded">
                                    <p class="text-gray-600 font-medium mb-1">Doctor's Notes</p>
                                    <p class="text-gray-800"><?php echo $record['notes']; ?></p>
                                </div>
                            <?php endif; ?>
                            <?php if ($record['follow_up_date']): ?>
                                <div class="bg-blue-50 p-3 rounded">
                                    <p class="text-blue-600 font-medium mb-1">Follow-up Date</p>
                                    <p class="text-blue-800"><?php echo formatDate($record['follow_up_date']); ?></p>
                                </div>
                            <?php endif; ?>
                        </div>

                        <?php if (!empty($record['attachments'])): ?>
                            <div class="mt-4">
                                <p class="text-gray-600 font-medium mb-2">Attached Documents</p>
                                <div class="space-y-2">
                                    <?php foreach ($record['attachments'] as $attachment): ?>
                                        <div class="flex items-center justify-between bg-gray-50 p-3 rounded">
                                            <div class="flex items-center gap-2">
                                                <span class="text-2xl">📄</span>
                                                <div>
                                                    <p class="text-sm font-medium text-gray-800"><?php echo htmlspecialchars($attachment['file_name']); ?></p>
                                                    <p class="text-xs text-gray-500">
                                                        <?php echo strtoupper($attachment['file_type']); ?> • 
                                                        <?php echo date('M d, Y', strtotime($attachment['uploaded_at'])); ?>
                                                    </p>
                                                </div>
                                            </div>
                                            <a href="<?php echo BASE_URL; ?>/uploads/documents/<?php echo $attachment['file_path']; ?>" target="_blank" class="text-sm text-primary hover:underline">View</a>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="mt-4">
                            <form method="POST" action="<?php echo BASE_URL; ?>/patient/upload_document.php" enctype="multipart/form-data" style="display:inline-block;">
                                <input type="hidden" name="medical_history_id" value="<?php echo $record['id']; ?>">
                                <label for="document_<?php echo $record['id']; ?>" class="btn btn-secondary" style="text-decoration: none; display: inline-block; padding: 0.6rem 1rem; cursor: pointer;">
                                    Choose File
                                </label>
                                <input type="file" id="document_<?php echo $record['id']; ?>" name="document" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.txt" style="display:none;" required onchange="this.form.submit();">
                                <noscript>
                                    <button type="submit" class="btn btn-secondary">Upload</button>
                                </noscript>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
