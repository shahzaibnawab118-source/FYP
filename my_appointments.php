<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireUserAuth();

$message = '';
$messageType = '';

// Handle appointment cancellation
if (isset($_POST['cancel_appointment']) && isset($_POST['appointment_id'])) {
    $appointmentId = (int)$_POST['appointment_id'];
    
    try {
        $stmt = $pdo->prepare("UPDATE appointments SET cancelled = 1 WHERE id = ? AND user_id = ? AND cancelled = 0 AND slot_date >= CURDATE()");
        $stmt->execute([$appointmentId, $_SESSION['user_id']]);
        
        if ($stmt->rowCount() > 0) {
            $message = 'Appointment cancelled successfully';
            $messageType = 'success';
        } else {
            $message = 'Cannot cancel this appointment';
            $messageType = 'error';
        }
    } catch (PDOException $e) {
        $message = 'Failed to cancel appointment';
        $messageType = 'error';
    }
}

// Get user appointments
try {
    $stmt = $pdo->prepare("
        SELECT a.*, d.name as doctor_name, d.speciality, d.image as doctor_image, d.address_line1, d.address_line2 
        FROM appointments a 
        JOIN doctors d ON a.doctor_id = d.id 
        WHERE a.user_id = ? 
        ORDER BY a.slot_date DESC, a.slot_time DESC
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $appointments = $stmt->fetchAll();
} catch (PDOException $e) {
    $appointments = [];
}

// Month names for date formatting
$months = ["", "Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];

function slotDataFormat($slotDate) {
    global $months;
    $dateArray = explode('-', $slotDate);
    if (count($dateArray) === 3) {
        return $dateArray[0] . " " . $months[(int)$dateArray[1]] . " " . $dateArray[2];
    }
    return $slotDate;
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

<div class="container" style="padding: 2rem 0;">
    <p class="pb-3 mt-8 font-medium text-zinc-700 border-b">My appointments</p>
    
    <?php if ($message): ?>
        <div class="message <?php echo $messageType; ?>" style="position: fixed; top: 20px; right: 20px; z-index: 1000;">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>
    
    <?php if (empty($appointments)): ?>
        <div class="card text-center">
            <p>No appointments found. <a href="<?php echo BASE_URL; ?>/patient/doctors.php">Book an appointment</a></p>
        </div>
    <?php else: ?>
        <div>
            <?php foreach ($appointments as $appointment): ?>
                <div class="grid grid-cols-[1fr_2fr] gap-4 sm:flex sm:gap-6 py-2 border-b">
                    <div>
                        <img class="w-32 bg-indigo-50" src="<?php echo BASE_URL; ?>/uploads/doctors/<?php echo $appointment['doctor_image']; ?>" alt="<?php echo $appointment['doctor_name']; ?>" onerror="this.src='<?php echo BASE_URL; ?>/assets/images/doc1.png'">
                    </div>
                    <div class="flex-1 text-sm text-zinc-600">
                        <p class="text-neutral-800 font-semibold"><?php echo $appointment['doctor_name']; ?></p>
                        <p><?php echo $appointment['speciality']; ?></p>
                        <p class="text-zinc-700 font-medium mt-1">Address:</p>
                        <p class="text-xs"><?php echo $appointment['address_line1']; ?></p>
                        <p class="text-xs"><?php echo $appointment['address_line2']; ?></p>
                        <p class="text-xs mt-1">
                            <span class="text-sm text-neutral-700 font-medium">Date & Time:</span> <?php echo slotDataFormat($appointment['slot_date']); ?> | <?php echo $appointment['slot_time']; ?>
                        </p>
                    </div>
                    <div></div>
                    <div class="flex flex-col gap-2 justify-end">
                        <?php if (!$appointment['cancelled']): ?>
                            <?php if (!$appointment['payment']): ?>
                                <a href="<?php echo BASE_URL; ?>/patient/payment.php?appointment_id=<?php echo $appointment['id']; ?>" class="text-sm text-stone-500 text-center sm:min-w-48 py-2 border rounded hover:bg-primary hover:text-white transition-all duration-300">Pay Online</a>
                            <?php else: ?>
                                <button class="sm:min-w-48 py-2 border border-green-500 rounded text-green-500" disabled>Paid</button>
                            <?php endif; ?>
                            <form method="POST" action="">
                                <input type="hidden" name="appointment_id" value="<?php echo $appointment['id']; ?>">
                                <button type="submit" name="cancel_appointment" class="text-sm text-stone-500 text-center sm:min-w-48 py-2 border rounded hover:bg-red-600 hover:text-white transition-all duration-300">Cancel appointment</button>
                            </form>
                        <?php endif; ?>
                        <?php if ($appointment['cancelled']): ?>
                            <button class="sm:min-w-48 py-2 border border-red-500 rounded text-red-500">Appointment Cancelled</button>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
