<?php
// Medical Records API
header('Content-Type: application/json');

require_once '../config/database.php';
require_once '../includes/functions.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch ($action) {
    case 'add':
        requireDoctorAuth();
        
        $doctorId = $_SESSION['doctor_id'];
        $userId = intval($_POST['user_id'] ?? 0);
        $appointmentId = intval($_POST['appointment_id'] ?? 0);
        $diagnosis = sanitize($_POST['diagnosis'] ?? '');
        $symptoms = sanitize($_POST['symptoms'] ?? '');
        $prescription = sanitize($_POST['prescription'] ?? '');
        $notes = sanitize($_POST['notes'] ?? '');
        $followUpDate = sanitize($_POST['follow_up_date'] ?? '');
        
        try {
            $stmt = $pdo->prepare("
                INSERT INTO medical_history (user_id, doctor_id, appointment_id, diagnosis, symptoms, prescription, notes, follow_up_date)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([$userId, $doctorId, $appointmentId, $diagnosis, $symptoms, $prescription, $notes, $followUpDate]);
            
            sendJsonResponse(['success' => true, 'message' => 'Medical record added successfully']);
        } catch (PDOException $e) {
            sendJsonResponse(['success' => false, 'message' => 'Add failed: ' . $e->getMessage()], 500);
        }
        
    case 'get_user_history':
        requireUserAuth();
        
        $userId = $_SESSION['user_id'];
        
        try {
            $stmt = $pdo->prepare("
                SELECT mh.*, d.name as doctor_name, d.speciality, a.slot_date, a.slot_time
                FROM medical_history mh
                JOIN doctors d ON mh.doctor_id = d.id
                JOIN appointments a ON mh.appointment_id = a.id
                WHERE mh.user_id = ?
                ORDER BY mh.created_at DESC
            ");
            $stmt->execute([$userId]);
            $records = $stmt->fetchAll();
            
            sendJsonResponse(['success' => true, 'records' => $records]);
        } catch (PDOException $e) {
            sendJsonResponse(['success' => false, 'message' => 'Fetch failed: ' . $e->getMessage()], 500);
        }
        
    case 'get_patient_history':
        requireDoctorAuth();
        
        $userId = intval($_GET['user_id'] ?? 0);
        
        try {
            $stmt = $pdo->prepare("
                SELECT mh.*, d.name as doctor_name, d.speciality, a.slot_date, a.slot_time
                FROM medical_history mh
                JOIN doctors d ON mh.doctor_id = d.id
                JOIN appointments a ON mh.appointment_id = a.id
                WHERE mh.user_id = ?
                ORDER BY mh.created_at DESC
            ");
            $stmt->execute([$userId]);
            $records = $stmt->fetchAll();
            
            sendJsonResponse(['success' => true, 'records' => $records]);
        } catch (PDOException $e) {
            sendJsonResponse(['success' => false, 'message' => 'Fetch failed: ' . $e->getMessage()], 500);
        }
        
    case 'get_by_appointment':
        $appointmentId = intval($_GET['appointment_id'] ?? 0);
        
        try {
            $stmt = $pdo->prepare("SELECT * FROM medical_history WHERE appointment_id = ?");
            $stmt->execute([$appointmentId]);
            $record = $stmt->fetch();
            
            if ($record) {
                sendJsonResponse(['success' => true, 'record' => $record]);
            } else {
                sendJsonResponse(['success' => false, 'message' => 'Record not found'], 404);
            }
        } catch (PDOException $e) {
            sendJsonResponse(['success' => false, 'message' => 'Fetch failed: ' . $e->getMessage()], 500);
        }
        
    case 'upload_attachment':
        requireDoctorAuth();
        
        $medicalHistoryId = intval($_POST['medical_history_id'] ?? 0);
        
        if (!isset($_FILES['file'])) {
            sendJsonResponse(['success' => false, 'message' => 'No file uploaded'], 400);
        }
        
        $result = uploadFile($_FILES['file'], DOCUMENT_UPLOAD_PATH, ALLOWED_DOC_TYPES);
        
        if ($result['success']) {
            try {
                $stmt = $pdo->prepare("
                    INSERT INTO medical_attachments (medical_history_id, file_name, file_path, file_type)
                    VALUES (?, ?, ?, ?)
                ");
                $stmt->execute([
                    $medicalHistoryId,
                    $result['filename'],
                    $result['filepath'],
                    $_FILES['file']['type']
                ]);
                
                sendJsonResponse(['success' => true, 'message' => 'Attachment uploaded successfully']);
            } catch (PDOException $e) {
                sendJsonResponse(['success' => false, 'message' => 'Database error: ' . $e->getMessage()], 500);
            }
        } else {
            sendJsonResponse($result, 400);
        }
        
    default:
        sendJsonResponse(['success' => false, 'message' => 'Invalid action'], 400);
}
