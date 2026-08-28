<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

// Handle contact form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $subject = sanitize($_POST['subject'] ?? '');
    $messageBody = sanitize($_POST['message'] ?? '');

    if (empty($name) || empty($email) || empty($messageBody)) {
        redirect(BASE_URL . '/patient/contact.php', 'Please fill all required fields', 'error');
    }

    try {
        // create messages table if not exists
        $pdo->exec("CREATE TABLE IF NOT EXISTS messages (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            email VARCHAR(255) NOT NULL,
            subject VARCHAR(255) DEFAULT '',
            message TEXT NOT NULL,
            is_read TINYINT(1) DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        $stmt = $pdo->prepare("INSERT INTO messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $email, $subject, $messageBody]);

        redirect(BASE_URL . '/patient/contact.php', 'Your message has been sent. We will get back to you soon.', 'success');
    } catch (PDOException $e) {
        error_log('Contact form error: ' . $e->getMessage());
        redirect(BASE_URL . '/patient/contact.php', 'Failed to send message. Please try again later.', 'error');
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
            <li><a href="<?php echo BASE_URL; ?>/patient/doctors.php">Doctors</a></li>
            <li><a href="<?php echo BASE_URL; ?>/patient/about.php">About</a></li>
            <li><a href="<?php echo BASE_URL; ?>/patient/contact.php" class="active">Contact</a></li>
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

<div class="container" style="padding: 3rem 20px;">
    <div class="text-center mb-12">
        <h1 style="font-size: 2.5rem; font-weight: 700; color: var(--text-dark); margin-bottom: 1rem;">Contact Us</h1>
        <p style="color: var(--text-light); font-size: 1.1rem;">We're here to help you</p>
    </div>
    <?php $flash = getSessionMessage(); if ($flash): ?>
        <div class="container" style="max-width:800px; margin-bottom:20px;">
            <div class="message <?php echo $flash['type']; ?>"><?php echo $flash['message']; ?></div>
        </div>
    <?php endif; ?>
    
    <div class="grid grid-2" style="gap: 2rem;">
        <div class="card" style="background: linear-gradient(135deg, #EFF6FF 0%, #DBEAFE 100%); border: 1px solid #BFDBFE;">
            <h2 style="color: var(--primary-color); margin-bottom: 1.5rem; font-size: 1.75rem;">Get in Touch</h2>
            <p style="margin-bottom: 2rem; color: var(--text-light); line-height: 1.6;">Have questions or need assistance? We're here to help!</p>
            
            <div style="margin-bottom: 1.5rem; display: flex; align-items: flex-start; gap: 1rem;">
                <div style="font-size: 1.5rem; background: white; padding: 0.75rem; border-radius: 50%; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">📧</div>
                <div>
                    <h3 style="color: var(--text-dark); margin-bottom: 0.25rem;">Email</h3>
                    <a href="mailto:info@prescripto.com" style="color: var(--primary-color); text-decoration: none; font-weight: 500;">info@prescripto.com</a>
                </div>
            </div>
            
            <div style="margin-bottom: 1.5rem; display: flex; align-items: flex-start; gap: 1rem;">
                <div style="font-size: 1.5rem; background: white; padding: 0.75rem; border-radius: 50%; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">📞</div>
                <div>
                    <h3 style="color: var(--text-dark); margin-bottom: 0.25rem;">Phone</h3>
                    <a href="tel:+1234567890" style="color: var(--primary-color); text-decoration: none; font-weight: 500;">+1 234 567 890</a>
                </div>
            </div>
            
            <div style="margin-bottom: 1.5rem; display: flex; align-items: flex-start; gap: 1rem;">
                <div style="font-size: 1.5rem; background: white; padding: 0.75rem; border-radius: 50%; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">📍</div>
                <div>
                    <h3 style="color: var(--text-dark); margin-bottom: 0.25rem;">Address</h3>
                    <p style="color: var(--text-light); line-height: 1.6;">123 Healthcare Street<br>Medical City, MC 12345</p>
                </div>
            </div>
            
            <div style="display: flex; align-items: flex-start; gap: 1rem;">
                <div style="font-size: 1.5rem; background: white; padding: 0.75rem; border-radius: 50%; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">🕐</div>
                <div>
                    <h3 style="color: var(--text-dark); margin-bottom: 0.25rem;">Business Hours</h3>
                    <p style="color: var(--text-light); line-height: 1.6;">Monday - Friday: 9:00 AM - 6:00 PM</p>
                    <p style="color: var(--text-light); line-height: 1.6;">Saturday: 9:00 AM - 2:00 PM</p>
                    <p style="color: var(--text-light); line-height: 1.6;">Sunday: Closed</p>
                </div>
            </div>
        </div>
        
        <div class="form-container" style="margin: 0; background: white;">
            <h2 style="color: var(--primary-color); margin-bottom: 1.5rem; font-size: 1.75rem; text-align: center;">Send us a Message</h2>
            <form method="POST" action="">
                <div class="form-group">
                    <label for="name">Your Name</label>
                    <input type="text" id="name" name="name" required placeholder="John Doe">
                </div>
                
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" required placeholder="john@example.com">
                </div>
                
                <div class="form-group">
                    <label for="subject">Subject</label>
                    <input type="text" id="subject" name="subject" required placeholder="How can we help?">
                </div>
                
                <div class="form-group">
                    <label for="message">Message</label>
                    <textarea id="message" name="message" rows="5" required placeholder="Tell us more..."></textarea>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%;">Send Message</button>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
