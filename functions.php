<?php
// Helper Functions

// Sanitize input
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

// Validate email
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Hash password
function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

// Verify password
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

// Generate random string
function generateRandomString($length = 32) {
    return bin2hex(random_bytes($length / 2));
}

// Format date
function formatDate($date, $format = 'd M Y') {
    return date($format, strtotime($date));
}

// Format time
function formatTime($time, $format = 'h:i A') {
    return date($format, strtotime($time));
}

// Calculate age from DOB
function calculateAge($dob) {
    $birthDate = new DateTime($dob);
    $today = new DateTime();
    $age = $today->diff($birthDate)->y;
    return $age;
}

// Upload file
function uploadFile($file, $destination, $allowedTypes = []) {
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'File upload error'];
    }

    // Check file size
    if ($file['size'] > MAX_FILE_SIZE) {
        return ['success' => false, 'message' => 'File size exceeds limit'];
    }

    // Check file type
    if (!empty($allowedTypes) && !in_array($file['type'], $allowedTypes)) {
        return ['success' => false, 'message' => 'Invalid file type'];
    }

    // Generate unique filename
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '_' . time() . '.' . $extension;
    $filepath = $destination . $filename;

    // Move file
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        return ['success' => true, 'filename' => $filename, 'filepath' => $filepath];
    }

    return ['success' => false, 'message' => 'Failed to move file'];
}

// Delete file
function deleteFile($filepath) {
    if (file_exists($filepath)) {
        return unlink($filepath);
    }
    return false;
}

// Send JSON response
function sendJsonResponse($data, $statusCode = 200) {
    http_response_code($statusCode);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

// Redirect with message
function redirect($url, $message = '', $type = 'success') {
    if (!empty($message)) {
        $_SESSION['message'] = $message;
        $_SESSION['message_type'] = $type;
    }
    header("Location: $url");
    exit;
}

// Get session message
function getSessionMessage() {
    if (isset($_SESSION['message'])) {
        $message = $_SESSION['message'];
        $type = $_SESSION['message_type'] ?? 'info';
        unset($_SESSION['message']);
        unset($_SESSION['message_type']);
        return ['message' => $message, 'type' => $type];
    }
    return null;
}

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']) || isset($_SESSION['doctor_id']) || isset($_SESSION['admin_id']);
}

// Get current user role
function getCurrentUserRole() {
    if (isset($_SESSION['user_id'])) return 'user';
    if (isset($_SESSION['doctor_id'])) return 'doctor';
    if (isset($_SESSION['admin_id'])) return 'admin';
    return null;
}

// Get current user ID
function getCurrentUserId() {
    if (isset($_SESSION['user_id'])) return $_SESSION['user_id'];
    if (isset($_SESSION['doctor_id'])) return $_SESSION['doctor_id'];
    if (isset($_SESSION['admin_id'])) return $_SESSION['admin_id'];
    return null;
}

// Generate time slots
function generateTimeSlots() {
    $slots = [];
    for ($hour = 9; $hour <= 17; $hour++) {
        $slots[] = sprintf('%02d:00', $hour);
        $slots[] = sprintf('%02d:30', $hour);
    }
    return $slots;
}

// Check if slot is booked
function isSlotBooked($doctorId, $date, $time, $pdo) {
    try {
        $stmt = $pdo->prepare("SELECT id FROM appointments WHERE doctor_id = ? AND slot_date = ? AND slot_time = ? AND cancelled = 0");
        $stmt->execute([$doctorId, $date, $time]);
        return $stmt->fetch() !== false;
    } catch (PDOException $e) {
        return false;
    }
}

// Get available slots for a doctor on a specific date
function getAvailableSlots($doctorId, $date, $pdo) {
    $allSlots = generateTimeSlots();
    $availableSlots = [];
    
    foreach ($allSlots as $slot) {
        if (!isSlotBooked($doctorId, $date, $slot, $pdo)) {
            $availableSlots[] = $slot;
        }
    }
    
    return $availableSlots;
}

// Pagination
function paginate($query, $page, $perPage, $pdo) {
    $offset = ($page - 1) * $perPage;
    
    try {
        $stmt = $pdo->prepare("$query LIMIT :offset, :perPage");
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->bindValue(':perPage', $perPage, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

// Get total records
function getTotalRecords($table, $pdo, $where = '') {
    try {
        $sql = "SELECT COUNT(*) as total FROM $table";
        if (!empty($where)) {
            $sql .= " WHERE $where";
        }
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetch();
        return $result['total'];
    } catch (PDOException $e) {
        return 0;
    }
}
?>
