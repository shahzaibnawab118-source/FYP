<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

// Get specialty filter
$specialty = isset($_GET['specialty']) ? sanitize($_GET['specialty']) : '';

// Build query
$sql = "SELECT * FROM doctors WHERE available = 1";
$params = [];

if (!empty($specialty)) {
    $sql .= " AND speciality = ?";
    $params[] = $specialty;
}

$sql .= " ORDER BY created_at DESC";

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $doctors = $stmt->fetchAll();
} catch (PDOException $e) {
    $doctors = [];
}
?>

<nav class="navbar">
    <div class="container">
        <a href="<?php echo BASE_URL; ?>/patient/index.php" class="logo">
            <img src="<?php echo BASE_URL; ?>/assets/images/logo.svg" alt="Prescripto" onerror="this.style.display='none'; this.parentNode.textContent='Prescripto';">
        </a>
        <ul class="nav-links">
            <li><a href="<?php echo BASE_URL; ?>/patient/index.php">Home</a></li>
            <li><a href="<?php echo BASE_URL; ?>/patient/doctors.php" class="active">All Doctors</a></li>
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
    <div class="text-center mb-8">
        <h1 style="font-size: 2.25rem; font-weight: 700; color: var(--text-dark); margin-bottom: 0.5rem;">Browse Doctors</h1>
        <p style="color: var(--text-light); font-size: 1.1rem;">Find the perfect healthcare professional for your needs</p>
    </div>
    
    <div class="flex flex-col sm:flex-row items-start gap-6 mt-6">
        <button class="btn btn-primary py-2 px-4 rounded text-sm sm:hidden" onclick="toggleFilter()" style="margin-bottom: 1rem;">🔍 Filters</button>
        <div class="flex-col gap-3 text-sm" id="filter-sidebar" style="display: none; width: 100%; sm-width: 200px; sm-display: flex; position: sticky; top: 100px;">
            <div style="background: linear-gradient(135deg, #EFF6FF 0%, #DBEAFE 100%); padding: 1.5rem; border-radius: 1rem; border: 1px solid #BFDBFE;">
                <h3 style="color: var(--primary-color); font-weight: 600; margin-bottom: 1rem; font-size: 1.1rem;">Filter by Specialty</h3>
                <button type="button" onclick="filterBySpecialty('')" class="w-full pl-3 py-2 pr-4 border border-gray-300 rounded-lg transition-all cursor-pointer <?php echo $specialty === '' ? 'bg-primary text-white border-primary' : 'bg-white hover:bg-indigo-50'; ?> text-left" style="font-weight: 500;">All Specialties</button>
                <button type="button" onclick="filterBySpecialty('General Physician')" class="w-full pl-3 py-2 pr-4 border border-gray-300 rounded-lg transition-all cursor-pointer <?php echo $specialty === 'General Physician' ? 'bg-primary text-white border-primary' : 'bg-white hover:bg-indigo-50'; ?> text-left" style="font-weight: 500;">General Physician</button>
                <button type="button" onclick="filterBySpecialty('Gynecologist')" class="w-full pl-3 py-2 pr-4 border border-gray-300 rounded-lg transition-all cursor-pointer <?php echo $specialty === 'Gynecologist' ? 'bg-primary text-white border-primary' : 'bg-white hover:bg-indigo-50'; ?> text-left" style="font-weight: 500;">Gynecologist</button>
                <button type="button" onclick="filterBySpecialty('Dermatologist')" class="w-full pl-3 py-2 pr-4 border border-gray-300 rounded-lg transition-all cursor-pointer <?php echo $specialty === 'Dermatologist' ? 'bg-primary text-white border-primary' : 'bg-white hover:bg-indigo-50'; ?> text-left" style="font-weight: 500;">Dermatologist</button>
                <button type="button" onclick="filterBySpecialty('Pediatrician')" class="w-full pl-3 py-2 pr-4 border border-gray-300 rounded-lg transition-all cursor-pointer <?php echo $specialty === 'Pediatrician' ? 'bg-primary text-white border-primary' : 'bg-white hover:bg-indigo-50'; ?> text-left" style="font-weight: 500;">Pediatrician</button>
                <button type="button" onclick="filterBySpecialty('Neurologist')" class="w-full pl-3 py-2 pr-4 border border-gray-300 rounded-lg transition-all cursor-pointer <?php echo $specialty === 'Neurologist' ? 'bg-primary text-white border-primary' : 'bg-white hover:bg-indigo-50'; ?> text-left" style="font-weight: 500;">Neurologist</button>
                <button type="button" onclick="filterBySpecialty('Gastroenterologist')" class="w-full pl-3 py-2 pr-4 border border-gray-300 rounded-lg transition-all cursor-pointer <?php echo $specialty === 'Gastroenterologist' ? 'bg-primary text-white border-primary' : 'bg-white hover:bg-indigo-50'; ?> text-left" style="font-weight: 500;">Gastroenterologist</button>
            </div>
        </div>
        <div class="w-full grid grid-cols-auto gap-6 gap-y-8" style="flex: 1;">
            <?php if (empty($doctors)): ?>
                <div class="card text-center" style="grid-column: 1 / -1; padding: 3rem;">
                    <div style="font-size: 4rem; margin-bottom: 1rem;">🔍</div>
                    <h3 style="color: var(--text-dark); margin-bottom: 0.5rem; font-size: 1.25rem;">No Doctors Found</h3>
                    <p style="color: var(--text-light);">No doctors found matching your criteria. Try a different filter.</p>
                    <a href="<?php echo BASE_URL; ?>/patient/doctors.php" class="btn btn-primary" style="margin-top: 1.5rem;">Clear Filters</a>
                </div>
            <?php else: ?>
                <?php foreach ($doctors as $doctor): ?>
                    <div class="doctor-card" onclick="window.location.href='<?php echo BASE_URL; ?>/patient/appointment.php?doctor_id=<?php echo $doctor['id']; ?>'" style="cursor: pointer;">
                        <img src="<?php echo BASE_URL; ?>/uploads/doctors/<?php echo $doctor['image']; ?>" alt="<?php echo $doctor['name']; ?>" onerror="this.src='<?php echo BASE_URL; ?>/assets/images/<?php echo $doctor['image']; ?>'">
                        <div class="doctor-info">
                            <div class="availability">
                                <span class="availability-dot"></span>
                                <p>Available</p>
                            </div>
                            <h3><?php echo $doctor['name']; ?></h3>
                            <p class="specialty"><?php echo $doctor['speciality']; ?></p>
                            <p class="fees">PKR <?php echo number_format($doctor['fees'], 2); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
function toggleFilter() {
    const sidebar = document.getElementById('filter-sidebar');
    if (sidebar.style.display === 'none' || sidebar.style.display === '') {
        sidebar.style.display = 'flex';
    } else {
        sidebar.style.display = 'none';
    }
}

function filterBySpecialty(specialty) {
    if (specialty === '') {
        window.location.href = '<?php echo BASE_URL; ?>/patient/doctors.php';
    } else {
        window.location.href = '<?php echo BASE_URL; ?>/patient/doctors.php?specialty=' + encodeURIComponent(specialty);
    }
}

// Show filter sidebar on desktop by default
if (window.innerWidth >= 640) {
    document.getElementById('filter-sidebar').style.display = 'flex';
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
