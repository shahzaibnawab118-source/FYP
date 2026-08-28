<?php
require_once __DIR__ . '/../includes/header.php';
?>

<nav class="navbar">
    <div class="container">
        <a href="<?php echo BASE_URL; ?>/patient/index.php" class="logo">
            <img src="<?php echo BASE_URL; ?>/assets/images/logo.svg" alt="Prescripto" onerror="this.style.display='none'; this.parentNode.textContent='Prescripto';">
        </a>
        <ul class="nav-links">
            <li><a href="<?php echo BASE_URL; ?>/patient/index.php">Home</a></li>
            <li><a href="<?php echo BASE_URL; ?>/patient/doctors.php">Doctors</a></li>
            <li><a href="<?php echo BASE_URL; ?>/patient/about.php" class="active">About</a></li>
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

<div class="container" style="padding: 3rem 20px;">
    <div class="text-center mb-12">
        <h1 style="font-size: 2.5rem; font-weight: 700; color: var(--text-dark); margin-bottom: 1rem;">About Prescripto</h1>
        <p style="color: var(--text-light); font-size: 1.1rem;">Your trusted healthcare partner</p>
    </div>
    
    <div class="card" style="max-width: 800px; margin: 0 auto;">
        <div style="text-align: center; margin-bottom: 2rem;">
            <h2 style="font-size: 1.75rem; color: var(--primary-color); margin-bottom: 1rem;">Our Mission</h2>
            <p style="line-height: 1.8; color: var(--text-light);">Prescripto is dedicated to making healthcare accessible, convenient, and patient-centered. We connect patients with qualified healthcare professionals and provide tools for managing appointments, medical records, and referrals.</p>
        </div>
        
        <div style="margin: 2.5rem 0;">
            <h2 style="font-size: 1.75rem; color: var(--primary-color); margin-bottom: 1.5rem; text-align: center;">What We Offer</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem;">
                <div style="background: linear-gradient(135deg, #EFF6FF 0%, #DBEAFE 100%); padding: 1.5rem; border-radius: 1rem; transition: all 0.3s ease; border: 1px solid #BFDBFE;">
                    <div style="font-size: 2rem; margin-bottom: 0.5rem;">📅</div>
                    <h3 style="color: var(--text-dark); margin-bottom: 0.5rem; font-size: 1.1rem;">Easy Appointment Booking</h3>
                    <p style="color: var(--text-light); font-size: 0.9rem;">Book appointments with doctors online in just a few clicks</p>
                </div>
                <div style="background: linear-gradient(135deg, #F0FDF4 0%, #DCFCE7 100%); padding: 1.5rem; border-radius: 1rem; transition: all 0.3s ease; border: 1px solid #BBF7D0;">
                    <div style="font-size: 2rem; margin-bottom: 0.5rem;">👨‍⚕️</div>
                    <h3 style="color: var(--text-dark); margin-bottom: 0.5rem; font-size: 1.1rem;">Qualified Doctors</h3>
                    <p style="color: var(--text-light); font-size: 0.9rem;">Access to verified and experienced healthcare professionals</p>
                </div>
                <div style="background: linear-gradient(135deg, #FEF3C7 0%, #FDE68A 100%); padding: 1.5rem; border-radius: 1rem; transition: all 0.3s ease; border: 1px solid #FCD34D;">
                    <div style="font-size: 2rem; margin-bottom: 0.5rem;">📋</div>
                    <h3 style="color: var(--text-dark); margin-bottom: 0.5rem; font-size: 1.1rem;">Medical Records</h3>
                    <p style="color: var(--text-light); font-size: 0.9rem;">Secure storage and easy access to your medical history</p>
                </div>
                <div style="background: linear-gradient(135deg, #FAE8FF 0%, #F5D0FE 100%); padding: 1.5rem; border-radius: 1rem; transition: all 0.3s ease; border: 1px solid #E9D5FF;">
                    <div style="font-size: 2rem; margin-bottom: 0.5rem;">🔄</div>
                    <h3 style="color: var(--text-dark); margin-bottom: 0.5rem; font-size: 1.1rem;">Doctor Referrals</h3>
                    <p style="color: var(--text-light); font-size: 0.9rem;">Seamless referral system for specialized care</p>
                </div>
                <div style="background: linear-gradient(135deg, #DBEAFE 0%, #BFDBFE 100%); padding: 1.5rem; border-radius: 1rem; transition: all 0.3s ease; border: 1px solid #93C5FD;">
                    <div style="font-size: 2rem; margin-bottom: 0.5rem;">🔒</div>
                    <h3 style="color: var(--text-dark); margin-bottom: 0.5rem; font-size: 1.1rem;">Secure Platform</h3>
                    <p style="color: var(--text-light); font-size: 0.9rem;">Your health data is protected with advanced security measures</p>
                </div>
            </div>
        </div>
        
        <div style="margin: 2.5rem 0; text-align: center;">
            <h2 style="font-size: 1.75rem; color: var(--primary-color); margin-bottom: 1rem;">Our Team</h2>
            <p style="line-height: 1.8; color: var(--text-light); max-width: 600px; margin: 0 auto;">Our team consists of healthcare professionals, technology experts, and customer service representatives dedicated to providing you with the best healthcare experience.</p>
        </div>
        
        <div style="margin: 2.5rem 0; background: linear-gradient(135deg, var(--primary-color) 0%, #4a5fd9 100%); padding: 2rem; border-radius: 1rem; text-align: center; color: white;">
            <h2 style="font-size: 1.75rem; margin-bottom: 1rem;">Contact Us</h2>
            <p style="margin-bottom: 1.5rem; opacity: 0.9;">If you have any questions or need assistance, please don't hesitate to reach out to us.</p>
            <div style="display: flex; justify-content: center; gap: 2rem; flex-wrap: wrap;">
                <a href="mailto:info@prescripto.com" style="color: white; text-decoration: none; display: flex; align-items: center; gap: 0.5rem; background: rgba(255,255,255,0.2); padding: 0.75rem 1.5rem; border-radius: 9999px; transition: all 0.3s ease;">
                    <span>📧</span> info@prescripto.com
                </a>
                <a href="tel:+1234567890" style="color: white; text-decoration: none; display: flex; align-items: center; gap: 0.5rem; background: rgba(255,255,255,0.2); padding: 0.75rem 1.5rem; border-radius: 9999px; transition: all 0.3s ease;">
                    <span>📞</span> +1 234 567 890
                </a>
            </div>
        </div>
        
        <div style="text-align: center; margin-top: 2rem;">
            <a href="<?php echo BASE_URL; ?>/patient/doctors.php" class="btn btn-primary">Find a Doctor</a>
            <a href="<?php echo BASE_URL; ?>/patient/contact.php" class="btn btn-secondary" style="margin-left: 1rem;">Contact Us</a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
