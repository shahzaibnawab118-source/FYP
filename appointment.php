<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$doctorId = isset($_GET['doctor_id']) ? (int)$_GET['doctor_id'] : 0;
$message = '';
$messageType = '';

// Get doctor details
try {
    $stmt = $pdo->prepare("SELECT * FROM doctors WHERE id = ?");
    $stmt->execute([$doctorId]);
    $doctor = $stmt->fetch();
} catch (PDOException $e) {
    $doctor = null;
}

if (!$doctor) {
    redirect(BASE_URL . '/patient/doctors.php', 'Doctor not found', 'error');
}

// Handle appointment booking
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['user_id'])) {
        redirect(BASE_URL . '/patient/login.php', 'Login to book appointment', 'error');
    }
    
    // Verify user exists in database
    try {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch();
        
        if (!$user) {
            redirect(BASE_URL . '/patient/login.php', 'User not found. Please login again.', 'error');
        }
    } catch (PDOException $e) {
        redirect(BASE_URL . '/patient/login.php', 'Database error. Please login again.', 'error');
    }
    
    $slotDate = sanitize($_POST['slot_date']);
    $slotTime = sanitize($_POST['slot_time']);
    
    // Validate date (must be future date)
    if (strtotime($slotDate) < strtotime(date('Y-m-d'))) {
        $message = 'Please select a future date';
        $messageType = 'error';
    } elseif (isSlotBooked($doctorId, $slotDate, $slotTime, $pdo)) {
        $message = 'This slot is already booked';
        $messageType = 'error';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO appointments (user_id, doctor_id, slot_date, slot_time, amount) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$_SESSION['user_id'], $doctorId, $slotDate, $slotTime, $doctor['fees']]);
            
            $appointmentId = $pdo->lastInsertId();
            
            if ($appointmentId) {
                // Redirect to payment page
                header('Location: ' . BASE_URL . '/patient/payment.php?appointment_id=' . $appointmentId);
                exit;
            } else {
                $message = 'Failed to create appointment. Please try again.';
                $messageType = 'error';
            }
        } catch (PDOException $e) {
            error_log("Appointment booking error: " . $e->getMessage());
            $message = 'Failed to book appointment: ' . $e->getMessage();
            $messageType = 'error';
        }
    }
}

// Get available slots for next 7 days
$availableDates = [];
$daysOfWeek = ['SUN', 'MON', 'TUE', 'WED', 'THU', 'FRI', 'SAT'];
for ($i = 0; $i < 7; $i++) {
    $date = date('Y-m-d', strtotime("+$i days"));
    $dayName = $daysOfWeek[date('w', strtotime("+$i days"))];
    $dayNum = date('j', strtotime("+$i days"));
    $availableDates[] = ['date' => $date, 'day' => $dayName, 'day_num' => $dayNum];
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
            <?php if (isset($_SESSION['user_id'])): ?>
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
            <?php else: ?>
                <a href="<?php echo BASE_URL; ?>/patient/login.php" class="btn btn-primary">Patient Login</a>
                <a href="<?php echo BASE_URL; ?>/doctor/index.php" class="btn btn-secondary">Doctor Login</a>
                <a href="<?php echo BASE_URL; ?>/admin/index.php" class="btn btn-secondary">Admin Login</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<div class="container" style="padding: 2rem 0;">
    <div class="flex flex-col sm:flex-row gap-6">
        <div style="flex-shrink: 0;">
            <img class="w-full sm:max-w-80 rounded-2xl object-cover" style="background: linear-gradient(135deg, var(--primary-color) 0%, #4a5fd9 100%); box-shadow: 0 8px 24px rgba(95, 111, 255, 0.3); height: 400px;" src="<?php echo BASE_URL; ?>/uploads/doctors/<?php echo $doctor['image']; ?>" alt="<?php echo $doctor['name']; ?>" onerror="this.src='<?php echo BASE_URL; ?>/assets/images/<?php echo $doctor['image']; ?>'">
        </div>

        <div class="flex-1 doctor-summary-card mx-2 sm:mx-0" style="margin-top: -40px;">
            <div class="flex items-center gap-3 mb-4">
                <p class="text-3xl font-bold text-gray-900">
                    <?php echo $doctor['name']; ?>
                </p>
                <span style="background: linear-gradient(135deg, #10B981 0%, #059669 100%); color: white; padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 600;">✓ Verified</span>
            </div>
            <div class="flex items-center gap-3 text-sm mt-2 text-gray-600">
                <p style="font-weight: 500;">
                    <?php echo $doctor['degree']; ?> - <?php echo $doctor['speciality']; ?>
                </p>
                <span style="background: linear-gradient(135deg, #EFF6FF 0%, #DBEAFE 100%); color: var(--primary-color); padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 600;">
                    <?php echo $doctor['experience']; ?> Experience
                </span>
            </div>

            <div style="margin-top: 1.5rem;">
                <p class="flex items-center gap-2 text-sm font-semibold text-gray-900">
                    ℹ️ About
                </p>
                <p class="text-sm text-gray-600 mt-2 leading-relaxed">
                    <?php echo $doctor['about']; ?>
                </p>
            </div>
            <div style="margin-top: 1.5rem; padding: 1rem; background: linear-gradient(135deg, #F0FDF4 0%, #DCFCE7 100%); border-radius: 1rem; border: 1px solid #BBF7D0;">
                <p class="text-gray-700 font-semibold">
                    💰 Appointment fee:
                    <span class="text-2xl font-bold text-green-600 ml-2">
                        PKR <?php echo number_format($doctor['fees'], 2); ?>
                    </span>
                </p>
            </div>
        </div>
    </div>

    <div class="sm:ml-80 sm:pl-4 mt-8">
        <div class="booking-panel">
            <h2 style="font-size: 1.5rem; font-weight: 700; color: var(--primary-color); margin-bottom: 1.5rem;">📅 Booking Slots</h2>
            <div class="flex gap-3 items-center w-full overflow-x-scroll mt-4 pb-2">
                <?php foreach ($availableDates as $index => $date): ?>
                    <button type="button" onclick="selectDate(<?php echo $index; ?>, '<?php echo $date['date']; ?>')" class="date-slot" data-index="<?php echo $index; ?>" data-date="<?php echo $date['date']; ?>">
                        <p style="font-weight: 600; font-size: 0.875rem;"><?php echo $date['day']; ?></p>
                        <p style="font-weight: 700; font-size: 1.5rem;"><?php echo $date['day_num']; ?></p>
                    </button>
                <?php endforeach; ?>
            </div>
            <div id="selected-slot-info" style="display: none; margin-top: 1.25rem; padding: 1rem; background: #FFFFFF; border: 1px solid #D1D5DB; border-radius: 1rem; box-shadow: 0 12px 28px rgba(15, 23, 42, 0.06);">
                <p style="margin: 0; font-weight: 600; color: #111827;">Selected appointment:</p>
                <p id="selected-date-time" style="margin: 0.5rem 0 0; color: #4B5563;"></p>
            </div>
            <div class="flex items-center gap-3 w-full overflow-x-scroll mt-6 pb-2" id="time-slots">
                <p class="text-gray-400">Select a date first</p>
            </div>
            <button type="button" onclick="bookAppointment()" class="btn btn-primary text-sm font-semibold px-16 py-4 rounded-full my-6 w-full sm:w-auto">🎯 Book Appointment</button>
        </div>
    </div>

    <!-- Related Doctors -->
    <div class="container" style="padding: 3rem 0;">
        <div class="flex flex-col items-center gap-4 my-8 text-gray-900">
            <h1 style="font-size: 2.25rem; font-weight: 700; color: var(--text-dark);">Related Doctors</h1>
            <p style="color: var(--text-light); font-size: 1.1rem;">Simply browse through our extensive list of trusted doctors.</p>
            <div class="w-full grid grid-cols-auto gap-6 pt-5 gap-y-8 px-3 sm:px-0">
                <?php
                try {
                    $stmt = $pdo->prepare("SELECT * FROM doctors WHERE speciality = ? AND id != ? AND available = 1 LIMIT 5");
                    $stmt->execute([$doctor['speciality'], $doctorId]);
                    $relatedDoctors = $stmt->fetchAll();
                } catch (PDOException $e) {
                    $relatedDoctors = [];
                }
                ?>
                <?php foreach ($relatedDoctors as $relatedDoctor): ?>
                    <div class="doctor-card" onclick="window.location.href='<?php echo BASE_URL; ?>/patient/appointment.php?doctor_id=<?php echo $relatedDoctor['id']; ?>'">
                        <img src="<?php echo BASE_URL; ?>/uploads/doctors/<?php echo $relatedDoctor['image']; ?>" alt="<?php echo $relatedDoctor['name']; ?>" onerror="this.src='<?php echo BASE_URL; ?>/assets/images/<?php echo $relatedDoctor['image']; ?>'">
                        <div class="doctor-info">
                            <div class="availability">
                                <span class="availability-dot"></span>
                                <p>Available</p>
                            </div>
                            <h3><?php echo $relatedDoctor['name']; ?></h3>
                            <p class="specialty"><?php echo $relatedDoctor['speciality']; ?></p>
                            <p class="fees">PKR <?php echo number_format($relatedDoctor['fees'], 2); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?php if ($message): ?>
    <div class="message <?php echo $messageType; ?>" style="position: fixed; top: 20px; right: 20px; z-index: 1000;">
        <?php echo $message; ?>
    </div>
<?php endif; ?>

<script>
let selectedDate = '';
let selectedTime = '';

function selectDate(index, date) {
    selectedDate = date;
    selectedTime = '';
    
    // Update UI
    document.querySelectorAll('.date-slot').forEach(slot => {
        slot.classList.remove('selected');
    });
    
    const selectedSlot = document.querySelector(`.date-slot[data-index="${index}"]`);
    if (selectedSlot) {
        selectedSlot.classList.add('selected');
    }
    
    // Load time slots
    loadTimeSlots(date);
}

function loadTimeSlots(date) {
    const timeSlotsContainer = document.getElementById('time-slots');
    const allSlots = [
        '09:00', '09:30', '10:00', '10:30', '11:00', '11:30',
        '12:00', '12:30', '13:00', '13:30', '14:00', '14:30',
        '15:00', '15:30', '16:00', '16:30', '17:00', '17:30', '18:00', '18:30', '19:00', '19:30', '20:00', '20:30'
    ];
    
    timeSlotsContainer.innerHTML = '';
    
    allSlots.forEach(slot => {
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'time-slot';
        button.textContent = slot.toLowerCase();
        button.onclick = () => selectTime(slot, button);
        timeSlotsContainer.appendChild(button);
    });
    
    const selectedInfo = document.getElementById('selected-slot-info');
    selectedInfo.style.display = 'block';
    selectedInfo.querySelector('#selected-date-time').textContent = selectedDate ? `${selectedDate} • Select a time slot` : 'Select a time slot';
    
    const firstSlot = timeSlotsContainer.querySelector('button');
    if (firstSlot) {
        firstSlot.click();
    }
}

function selectTime(time, element) {
    selectedTime = time;
    
    // Update UI
    document.querySelectorAll('#time-slots button').forEach(btn => {
        btn.classList.remove('selected');
    });
    
    if (element) {
        element.classList.add('selected');
    }

    const selectedDateTime = document.getElementById('selected-date-time');
    if (selectedDateTime) {
        selectedDateTime.textContent = selectedDate ? `${selectedDate} • ${selectedTime}` : `${selectedTime}`;
    }
}

function bookAppointment() {
    if (!selectedDate) {
        alert('Please select a date');
        return;
    }
    
    if (!selectedTime) {
        alert('Please select a time');
        return;
    }
    
    // Create form and submit
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '';
    
    const dateInput = document.createElement('input');
    dateInput.type = 'hidden';
    dateInput.name = 'slot_date';
    dateInput.value = selectedDate;
    
    const timeInput = document.createElement('input');
    timeInput.type = 'hidden';
    timeInput.name = 'slot_time';
    timeInput.value = selectedTime;
    
    form.appendChild(dateInput);
    form.appendChild(timeInput);
    document.body.appendChild(form);
    form.submit();
}

// Select first date by default
document.addEventListener('DOMContentLoaded', function() {
    if (document.querySelector('.date-slot')) {
        selectDate(0, document.querySelector('.date-slot').dataset.date);
    }
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
