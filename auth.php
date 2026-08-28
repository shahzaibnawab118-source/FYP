<?php
// Authentication Functions

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/functions.php';

// User Registration
function registerUser($name, $email, $password, $pdo) {
    try {
        // Check if email already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            return ['success' => false, 'message' => 'Email already exists'];
        }

        // Validate email
        if (!validateEmail($email)) {
            return ['success' => false, 'message' => 'Invalid email format'];
        }

        // Validate password strength
        if (strlen($password) < 8) {
            return ['success' => false, 'message' => 'Password must be at least 8 characters'];
        }

        // Hash password
        $hashedPassword = hashPassword($password);

        // Insert user
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        $stmt->execute([$name, $email, $hashedPassword]);

        return ['success' => true, 'message' => 'Registration successful'];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Registration failed: ' . $e->getMessage()];
    }
}

// User Login
function loginUser($email, $password, $pdo) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && verifyPassword($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            return ['success' => true, 'message' => 'Login successful'];
        }

        return ['success' => false, 'message' => 'Invalid email or password'];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Login failed: ' . $e->getMessage()];
    }
}

// Doctor Login
function loginDoctor($email, $password, $pdo) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM doctors WHERE email = ?");
        $stmt->execute([$email]);
        $doctor = $stmt->fetch();

        if ($doctor && verifyPassword($password, $doctor['password'])) {
            $_SESSION['doctor_id'] = $doctor['id'];
            $_SESSION['doctor_name'] = $doctor['name'];
            $_SESSION['doctor_email'] = $doctor['email'];
            return ['success' => true, 'message' => 'Login successful'];
        }

        return ['success' => false, 'message' => 'Invalid email or password'];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Login failed: ' . $e->getMessage()];
    }
}

// Admin Login
function loginAdmin($email, $password, $pdo) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM admins WHERE email = ?");
        $stmt->execute([$email]);
        $admin = $stmt->fetch();

        if ($admin && verifyPassword($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['name'];
            $_SESSION['admin_email'] = $admin['email'];
            return ['success' => true, 'message' => 'Login successful'];
        }

        return ['success' => false, 'message' => 'Invalid email or password'];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Login failed: ' . $e->getMessage()];
    }
}

// Logout
function logout() {
    // Check if session is initialized before destroying
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_unset();
        session_destroy();
    }
    
    // Start fresh session for redirect message
    session_start();
    redirect(BASE_URL . '/patient/index.php', 'Logged out successfully', 'success');
}

// Check user authentication
function requireUserAuth() {
    if (!isset($_SESSION['user_id'])) {
        redirect(BASE_URL . '/patient/login.php', 'Please login first', 'error');
    }
}

// Check doctor authentication
function requireDoctorAuth() {
    if (!isset($_SESSION['doctor_id'])) {
        redirect(BASE_URL . '/doctor/index.php', 'Please login first', 'error');
    }
}

// Check admin authentication
function requireAdminAuth() {
    if (!isset($_SESSION['admin_id'])) {
        redirect(BASE_URL . '/admin/index.php', 'Please login first', 'error');
    }
}

// Get user profile
function getUserProfile($userId, $pdo) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        return null;
    }
}

// Update user profile
function updateUserProfile($userId, $data, $pdo) {
    try {
        $fields = [];
        $values = [];
        
        foreach ($data as $key => $value) {
            if ($value !== null && $value !== '') {
                $fields[] = "$key = ?";
                $values[] = $value;
            }
        }
        
        if (empty($fields)) {
            return ['success' => false, 'message' => 'No data to update'];
        }
        
        $values[] = $userId;
        $sql = "UPDATE users SET " . implode(', ', $fields) . " WHERE id = ?";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($values);
        
        return ['success' => true, 'message' => 'Profile updated successfully'];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Update failed: ' . $e->getMessage()];
    }
}

// Get doctor profile
function getDoctorProfile($doctorId, $pdo) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM doctors WHERE id = ?");
        $stmt->execute([$doctorId]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        return null;
    }
}

// Update doctor profile
function updateDoctorProfile($doctorId, $data, $pdo) {
    try {
        $fields = [];
        $values = [];
        
        foreach ($data as $key => $value) {
            if ($value !== null && $value !== '') {
                $fields[] = "$key = ?";
                $values[] = $value;
            }
        }
        
        if (empty($fields)) {
            return ['success' => false, 'message' => 'No data to update'];
        }
        
        $values[] = $doctorId;
        $sql = "UPDATE doctors SET " . implode(', ', $fields) . " WHERE id = ?";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($values);
        
        return ['success' => true, 'message' => 'Profile updated successfully'];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Update failed: ' . $e->getMessage()];
    }
}
?>
