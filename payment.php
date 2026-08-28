<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireUserAuth();

$appointmentId = isset($_GET['appointment_id']) ? (int)$_GET['appointment_id'] : 0;
$message = '';
$messageType = '';

// Get appointment details
try {
    $stmt = $pdo->prepare("
        SELECT a.*, d.name as doctor_name, d.speciality 
        FROM appointments a 
        JOIN doctors d ON a.doctor_id = d.id 
        WHERE a.id = ? AND a.user_id = ? AND a.cancelled = 0
    ");
    $stmt->execute([$appointmentId, $_SESSION['user_id']]);
    $appointment = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Payment page error: " . $e->getMessage());
    $appointment = null;
}

if (!$appointment) {
    redirect(BASE_URL . '/patient/my_appointments.php', 'Appointment not found or access denied', 'error');
}

// Handle payment processing
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $paymentMethod = sanitize($_POST['payment_method']);
    
    if ($appointment['payment']) {
        $message = 'This appointment is already paid';
        $messageType = 'error';
    } else {
        try {
            // Simulate payment processing
            $paymentSuccess = true;
            $paymentId = 'PAY' . time() . rand(1000, 9999);
            
            if ($paymentSuccess) {
                $stmt = $pdo->prepare("UPDATE appointments SET payment = 1, payment_id = ? WHERE id = ?");
                $stmt->execute([$paymentId, $appointmentId]);
                
                redirect(BASE_URL . '/patient/my_appointments.php', 'Payment successful', 'success');
            } else {
                $message = 'Payment failed. Please try again.';
                $messageType = 'error';
            }
        } catch (PDOException $e) {
            $message = 'Failed to process payment: ' . $e->getMessage();
            $messageType = 'error';
        }
    }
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
    <div class="form-container">
        <h2 class="text-center mb-10">Payment for Appointment</h2>
        
        <?php if ($message): ?>
            <div class="message <?php echo $messageType; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <div class="card" style="margin-bottom: 20px;">
            <h3>Appointment Details</h3>
            <p><strong>Doctor:</strong> <?php echo $appointment['doctor_name']; ?></p>
            <p><strong>Specialty:</strong> <?php echo $appointment['speciality']; ?></p>
            <p><strong>Date:</strong> <?php echo formatDate($appointment['slot_date']); ?></p>
            <p><strong>Time:</strong> <?php echo $appointment['slot_time']; ?></p>
            <p style="font-size: 1.5rem; font-weight: bold; color: var(--primary-color); margin-top: 10px;">
                Total Amount: PKR <?php echo number_format($appointment['amount'], 2); ?>
            </p>
        </div>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="payment_method">Select Payment Method</label>
                <select id="payment_method" name="payment_method" required>
                    <option value="">Choose payment method</option>
                    <option value="credit_card">Credit Card</option>
                    <option value="debit_card">Debit Card</option>
                    <option value="upi">UPI</option>
                    <option value="net_banking">Net Banking</option>
                    <option value="wallet">Digital Wallet</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="card_number">Card Number (for Credit/Debit Card)</label>
                <input type="text" id="card_number" name="card_number" placeholder="1234 5678 9012 3456" maxlength="19">
            </div>
            
            <div class="grid grid-2">
                <div class="form-group">
                    <label for="expiry">Expiry Date</label>
                    <input type="text" id="expiry" name="expiry" placeholder="MM/YY" maxlength="5">
                </div>
                <div class="form-group">
                    <label for="cvv">CVV</label>
                    <input type="text" id="cvv" name="cvv" placeholder="123" maxlength="3">
                </div>
            </div>
            
            <div class="form-group">
                <label for="upi_id">UPI ID (for UPI payment)</label>
                <input type="text" id="upi_id" name="upi_id" placeholder="yourname@upi">
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%;">Pay PKR <?php echo number_format($appointment['amount'], 2); ?></button>
            <a href="<?php echo BASE_URL; ?>/patient/my_appointments.php" class="btn btn-secondary" style="width: 100%; margin-top: 10px;">Cancel</a>
        </form>
        
        <div class="card" style="background-color: #f9f9f9; margin-top: 20px;">
            <p style="font-size: 0.875rem; color: #666;">
                <strong>Security Note:</strong> Your payment information is secure. We use industry-standard encryption to protect your data.
            </p>
        </div>
    </div>
</div>

<script>
// Format card number with spaces
document.getElementById('card_number').addEventListener('input', function(e) {
    let value = e.target.value.replace(/\s/g, '').replace(/\D/g, '');
    let formatted = value.match(/.{1,4}/g)?.join(' ') || value;
    e.target.value = formatted;
});

// Format expiry date
document.getElementById('expiry').addEventListener('input', function(e) {
    let value = e.target.value.replace(/\D/g, '');
    if (value.length >= 2) {
        value = value.substring(0, 2) + '/' + value.substring(2, 4);
    }
    e.target.value = value;
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
